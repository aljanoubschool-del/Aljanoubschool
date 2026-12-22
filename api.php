<?php
$sessDir = '/tmp/php_sessions';
if (!is_dir($sessDir)) {
    @mkdir($sessDir, 0777, true);
}
session_save_path($sessDir);
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.cookie_secure', '0');
session_start();

header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

if (empty($_POST)) {
    $rawInput = file_get_contents('php://input');
    $jsonInput = json_decode($rawInput, true);
    if (is_array($jsonInput)) {
        $_POST = $jsonInput;
    }
}

$pdo->exec("
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    plain_pass VARCHAR(100) DEFAULT NULL,
    role ENUM('admin', 'teacher', 'student') NOT NULL DEFAULT 'student',
    class_level VARCHAR(100) DEFAULT NULL,
    status ENUM('pending', 'approved') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS custom_filters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filter_category ENUM('class_level', 'task_type') NOT NULL,
    filter_value VARCHAR(100) NOT NULL,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_filter (filter_category, filter_value)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    class_level VARCHAR(100) NOT NULL,
    subject_name VARCHAR(100) NOT NULL,
    task_type VARCHAR(100) NOT NULL DEFAULT 'واجب',
    due_date DATE NOT NULL,
    description TEXT NOT NULL,
    attachment_url VARCHAR(500) DEFAULT NULL,
    file_path VARCHAR(500) DEFAULT NULL,
    file_name VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS task_views (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    student_id INT NOT NULL,
    seen_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_task_student_view (task_id, student_id),
    CONSTRAINT fk_task_views_task FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    CONSTRAINT fk_task_views_student FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS class_subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_level VARCHAR(100) NOT NULL,
    subject_name VARCHAR(100) NOT NULL,
    teacher_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_class_subject (class_level, subject_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

try {
    $pdo->exec("ALTER TABLE users ADD COLUMN plain_pass VARCHAR(100) DEFAULT NULL");
} catch (PDOException $e) {}

$stmtCheckFilters = $pdo->query("SELECT COUNT(*) FROM custom_filters");
if ($stmtCheckFilters->fetchColumn() == 0) {
    $defaultClasses = ['BP', 'BT1', 'BT2', 'BT3', 'TS1', 'TS2'];
    $insFilter = $pdo->prepare("INSERT IGNORE INTO custom_filters (filter_category, filter_value) VALUES ('class_level', ?)");
    foreach ($defaultClasses as $cls) {
        $insFilter->execute([$cls]);
    }

    $defaultTypes = ['واجب', 'امتحان', 'إعلان', 'ملخص / درس'];
    $insType = $pdo->prepare("INSERT IGNORE INTO custom_filters (filter_category, filter_value) VALUES ('task_type', ?)");
    foreach ($defaultTypes as $tp) {
        $insType->execute([$tp]);
    }
}

$stmtAdmin = $pdo->prepare("SELECT id FROM users WHERE role = 'admin' LIMIT 1");
$stmtAdmin->execute();
if (!$stmtAdmin->fetch()) {
    $defaultAdminUser = getenv('ADMIN_USER') ?: 'admin';
    $defaultAdminPass = getenv('ADMIN_PASS') ?: 'admin123';
    $hash = password_hash($defaultAdminPass, PASSWORD_DEFAULT);
    $ins = $pdo->prepare("INSERT INTO users (full_name, username, password_hash, role, status) VALUES (?, ?, ?, 'admin', 'approved')");
    $ins->execute(['مدير معهد الجنوب', $defaultAdminUser, $hash]);
}

function generateUniqueStudentUsername($pdo, $fullName) {
    $arMap = [
        'أ'=>'a','إ'=>'e','آ'=>'a','ا'=>'a','ب'=>'b','ت'=>'t','ث'=>'th',
        'ج'=>'j','ح'=>'h','خ'=>'kh','د'=>'d','ذ'=>'z','ر'=>'r','ز'=>'z',
        'س'=>'s','ش'=>'sh','ص'=>'s','ض'=>'d','ط'=>'t','ظ'=>'z','ع'=>'a',
        'غ'=>'gh','ف'=>'f','ق'=>'k','ك'=>'k','ل'=>'l','م'=>'m','ن'=>'n',
        'ه'=>'h','ة'=>'a','و'=>'w','ؤ'=>'o','ي'=>'y','ى'=>'a','ئ'=>'e','ء'=>'a'
    ];
    $clean = mb_strtolower(trim($fullName), 'UTF-8');
    $latin = '';
    $chars = preg_split('//u', $clean, -1, PREG_SPLIT_NO_EMPTY);
    foreach ($chars as $ch) {
        if (isset($arMap[$ch])) {
            $latin .= $arMap[$ch];
        } elseif (preg_match('/[a-z0-9]/', $ch)) {
            $latin .= $ch;
        } elseif ($ch === ' ' || $ch === '-' || $ch === '_') {
            $latin .= '_';
        }
    }
    $latin = preg_replace('/_+/', '_', trim($latin, '_'));
    if (strlen($latin) < 3) {
        $latin = 'std';
    }
    $latin = substr($latin, 0, 14);

    $stmtCheck = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    for ($i = 0; $i < 20; $i++) {
        $randNum = rand(100, 999);
        $candidate = $latin . $randNum;
        $stmtCheck->execute([$candidate]);
        if (!$stmtCheck->fetch()) {
            return $candidate;
        }
    }
    return 'std_' . uniqid();
}

function saveClassSubjectsMysql(PDO $pdo, array $classLevels, array $subjects, ?int $teacherId = null): void {
    if (empty($classLevels) || empty($subjects)) {
        return;
    }

    $stmt = $pdo->prepare("
        INSERT IGNORE INTO class_subjects (class_level, subject_name, teacher_id)
        VALUES (?, ?, ?)
    ");

    foreach ($classLevels as $cls) {
        $cleanCls = trim((string)$cls);
        if ($cleanCls === '' || $cleanCls === 'none') continue;

        foreach ($subjects as $sub) {
            $cleanSub = trim((string)$sub);
            if ($cleanSub === '') continue;

            $stmt->execute([$cleanCls, $cleanSub, $teacherId]);
        }
    }
}

function getAllClassSubjectsMysql(PDO $pdo): array {
    $stmtSub = $pdo->query("SELECT class_level, subject_name FROM class_subjects ORDER BY id ASC");
    return $stmtSub ? $stmtSub->fetchAll() : [];
}

function extractTextFromUploadedDoc(string $tmpPath, string $originalName): string {
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $text = '';

    if (in_array($ext, ['txt', 'csv'], true)) {
        $raw = file_get_contents($tmpPath);
        $text = $raw !== false ? $raw : '';
    } elseif ($ext === 'docx' && class_exists('ZipArchive')) {
        $zip = new ZipArchive();
        if ($zip->open($tmpPath) === true) {
            $xml = $zip->getFromName('word/document.xml');
            $zip->close();
            if ($xml !== false) {
                $xml = preg_replace('/<\/w:p>/', "\n", $xml);
                $xml = preg_replace('/<\/w:tr>/', "\n", $xml);
                $text = html_entity_decode(strip_tags($xml), ENT_QUOTES | ENT_XML1, 'UTF-8');
            }
        }
    } elseif ($ext === 'pdf') {
        $out = [];
        $code = 1;
        @exec('which pdftotext', $out, $code);
        if ($code === 0) {
            $cmd = 'pdftotext -enc UTF-8 ' . escapeshellarg($tmpPath) . ' -';
            $text = (string) @shell_exec($cmd);
        }
    }

    $text = str_replace(["\r\n", "\r"], "\n", $text);
    $text = preg_replace("/[ \t]+/", ' ', $text);
    return trim($text);
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'extract_names_from_doc') {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
        echo json_encode(['status' => 'error', 'message' => 'هذه الصلاحية للمدير فقط.']);
        exit;
    }

    if (empty($_FILES['doc_file']['tmp_name']) || ($_FILES['doc_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        echo json_encode(['status' => 'error', 'message' => 'لم يتم استلام الملف بشكل صحيح.']);
        exit;
    }

    $tmp = $_FILES['doc_file']['tmp_name'];
    $orig = $_FILES['doc_file']['name'] ?? 'file';
    $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
    $allowed = ['pdf', 'docx', 'txt', 'csv'];

    if (!in_array($ext, $allowed, true)) {
        echo json_encode(['status' => 'error', 'message' => 'صيغة الملف غير مدعومة. استخدم PDF أو DOCX أو TXT أو CSV.']);
        exit;
    }

    if (($_FILES['doc_file']['size'] ?? 0) > 15 * 1024 * 1024) {
        echo json_encode(['status' => 'error', 'message' => 'حجم الملف يتجاوز 15MB.']);
        exit;
    }

    $text = extractTextFromUploadedDoc($tmp, $orig);
    if ($text === '') {
        echo json_encode(['status' => 'fallback', 'text' => '', 'message' => 'تعذر استخراج النص تلقائياً.']);
        exit;
    }

    echo json_encode(['status' => 'success', 'text' => $text]);
    exit;
}

if ($action === 'check_session') {
    if (isset($_SESSION['user_id'])) {
        $stmtU = $pdo->prepare("SELECT class_level FROM users WHERE id = ?");
        $stmtU->execute([$_SESSION['user_id']]);
        $freshU = $stmtU->fetch();
        if ($freshU) {
            $_SESSION['user_class'] = $freshU['class_level'];
        }

        echo json_encode([
            'status' => 'logged_in',
            'user' => [
                'id' => $_SESSION['user_id'],
                'full_name' => $_SESSION['user_name'],
                'username' => $_SESSION['user_username'],
                'role' => $_SESSION['user_role'],
                'class_level' => $_SESSION['user_class'] ?? null
            ]
        ]);
    } else {
        echo json_encode(['status' => 'logged_out']);
    }
    exit;
}

if ($action === 'get_filters') {
    $stmt = $pdo->query("SELECT id, filter_category, filter_value FROM custom_filters ORDER BY id ASC");
    $all = $stmt->fetchAll();

    $classes = [];
    $types = [];
    foreach ($all as $row) {
        if ($row['filter_category'] === 'class_level') {
            $classes[] = $row;
        } elseif ($row['filter_category'] === 'task_type') {
            $types[] = $row;
        }
    }

    echo json_encode([
        'status' => 'success',
        'classes' => $classes,
        'types' => $types,
        'class_subjects' => getAllClassSubjectsMysql($pdo)
    ]);
    exit;
}

if ($action === 'add_filter') {
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'teacher'])) {
        echo json_encode(['status' => 'error', 'message' => 'غير مصرح لك.']);
        exit;
    }

    $category = $_POST['filter_category'] ?? '';
    $value = trim($_POST['filter_value'] ?? '');

    if (!in_array($category, ['class_level', 'task_type']) || empty($value)) {
        echo json_encode(['status' => 'error', 'message' => 'يرجى كتابة اسم الفلتر بشكل صحيح.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT IGNORE INTO custom_filters (filter_category, filter_value, created_by) VALUES (?, ?, ?)");
    $stmt->execute([$category, $value, $_SESSION['user_id']]);

    echo json_encode([
        'status' => 'success',
        'message' => "تمت إضافة ($value) إلى القائمة بنجاح!",
        'value' => $value
    ]);
    exit;
}

if ($action === 'delete_filter') {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
        echo json_encode(['status' => 'error', 'message' => 'حذف الفلاتر متاح للمدير فقط.']);
        exit;
    }

    $fid = intval($_POST['filter_id'] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM custom_filters WHERE id = ?");
    $stmt->execute([$fid]);
    echo json_encode(['status' => 'success', 'message' => 'تم حذف الفلتر.']);
    exit;
}

if ($action === 'register_teacher') {
    $full_name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($full_name) || empty($username) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'يرجى تعبئة جميع الحقول.']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        echo json_encode(['status' => 'error', 'message' => 'اسم المستخدم مسجل مسبقاً، اختر اسماً آخر.']);
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (full_name, username, password_hash, role, status) VALUES (?, ?, ?, 'teacher', 'pending')");
    $stmt->execute([$full_name, $username, $hash]);
    $newTeacherId = intval($pdo->lastInsertId());

    $rawSubjects = $_POST['taught_subjects'] ?? $_POST['subjects'] ?? '[]';
    $decodedSubjects = json_decode($rawSubjects, true);
    if (!is_array($decodedSubjects)) {
        $decodedSubjects = preg_split('/[,،\r\n]+/u', (string)$rawSubjects);
    }
    $cleanSubjects = array_values(array_unique(array_filter(array_map('trim', $decodedSubjects))));

    $rawClasses = $_POST['requested_classes'] ?? $_POST['assigned_classes'] ?? '[]';
    $decodedClasses = json_decode($rawClasses, true);
    if (!is_array($decodedClasses) || empty($decodedClasses)) {
        $decodedClasses = !empty($_POST['class_level']) ? [$_POST['class_level']] : [];
    }

    saveClassSubjectsMysql($pdo, $decodedClasses, $cleanSubjects, $newTeacherId ?: null);

    echo json_encode([
        'status' => 'pending_approval',
        'message' => 'تم إرسال طلب حساب الأستاذ وحفظ المواد بنجاح! يرجى انتظار موافقة مدير معهد الجنوب لتفعيله.'
    ]);
    exit;
}

if ($action === 'quick_add_students') {
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'teacher'])) {
        echo json_encode(['status' => 'error', 'message' => 'هذه الصلاحية للإدارة والأساتذة فقط.']);
        exit;
    }

    $rawNames = trim($_POST['student_names'] ?? '');
    $classLevel = trim($_POST['class_level'] ?? '');
    $customUsername = preg_replace('/[^a-zA-Z0-9_-]/', '', trim($_POST['custom_username'] ?? ''));
    $customPassword = trim($_POST['custom_password'] ?? '');
    $requestedRole = $_POST['role'] ?? 'student';
    $targetRole = ($_SESSION['user_role'] === 'admin' && $requestedRole === 'teacher') ? 'teacher' : 'student';
    $targetStatus = ($targetRole === 'teacher') ? 'pending' : 'approved';

    if ($classLevel === '' || $classLevel === 'none' || $targetRole === 'teacher') {
        $classLevel = null;
    }

    if (empty($rawNames)) {
        echo json_encode(['status' => 'error', 'message' => 'يرجى كتابة اسم الطالب.']);
        exit;
    }

    $lines = preg_split('/\r\n|\r|\n/', $rawNames);
    $createdStudents = [];

    $insStmt = $pdo->prepare("
        INSERT INTO users (full_name, username, password_hash, plain_pass, role, class_level, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $chkUserStmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");

    foreach ($lines as $idx => $line) {
        $name = trim($line);
        if (empty($name)) continue;

        $chosenUsername = '';
        if (!empty($customUsername)) {
            $candidate = (count($lines) === 1) ? $customUsername : ($customUsername . '_' . ($idx + 1));
            $chkUserStmt->execute([$candidate]);
            if (!$chkUserStmt->fetch()) {
                $chosenUsername = $candidate;
            }
        }
        if (empty($chosenUsername)) {
            $prefix = ($targetRole === 'teacher') ? 'tr' : '';
            $chosenUsername = ($prefix ? $prefix . '_' : '') . generateUniqueStudentUsername($pdo, $name);
            $chosenUsername = substr($chosenUsername, 0, 45);
        }

        $finalPassword = (strlen($customPassword) >= 3) ? $customPassword : strval(rand(100000, 999999));
        $hash = password_hash($finalPassword, PASSWORD_DEFAULT);

        $insStmt->execute([$name, $chosenUsername, $hash, $finalPassword, $targetRole, $classLevel, $targetStatus]);

        $createdStudents[] = [
            'id' => $pdo->lastInsertId(),
            'full_name' => $name,
            'username' => $chosenUsername,
            'password' => $finalPassword,
            'role' => $targetRole,
            'status' => $targetStatus,
            'class_level' => $classLevel
        ];
    }

    if (count($createdStudents) === 0) {
        echo json_encode(['status' => 'error', 'message' => 'لم يتم إدخال أي اسم صالح.']);
        exit;
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'تم إنشاء ' . count($createdStudents) . ' حساب وتوليد اليوزر تلقائياً!',
        'created' => $createdStudents
    ]);
    exit;
}

if ($action === 'set_student_class') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'يجب تسجيل الدخول أولاً.']);
        exit;
    }

    $newClass = trim($_POST['class_level'] ?? '');
    if ($newClass === '' || $newClass === 'none') {
        $newClass = null;
    }

    if ($_SESSION['user_role'] === 'student') {
        if (empty($newClass)) {
            echo json_encode(['status' => 'error', 'message' => 'يرجى اختيار صفك الدراسي.']);
            exit;
        }
        $stmt = $pdo->prepare("UPDATE users SET class_level = ? WHERE id = ? AND role = 'student'");
        $stmt->execute([$newClass, $_SESSION['user_id']]);
        $_SESSION['user_class'] = $newClass;
        echo json_encode(['status' => 'success', 'message' => "تم تثبيت صفك ($newClass) بنجاح!", 'class_level' => $newClass]);
        exit;
    } elseif (in_array($_SESSION['user_role'], ['admin', 'teacher'])) {
        $targetId = intval($_POST['user_id'] ?? 0);
        $stmt = $pdo->prepare("UPDATE users SET class_level = ? WHERE id = ? AND role = 'student'");
        $stmt->execute([$newClass, $targetId]);
        echo json_encode(['status' => 'success', 'message' => 'تم تحديث صف التلميذ بنجاح!']);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'غير مصرح لك.']);
    exit;
}

if ($action === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        if ($user['role'] !== 'admin' && $user['status'] !== 'approved') {
            echo json_encode([
                'status' => 'error',
                'message' => 'حسابك قيد المراجعة حالياً. يجب أن يوافق عليه مدير معهد الجنوب أولاً.'
            ]);
            exit;
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_username'] = $user['username'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_class'] = $user['class_level'];

        echo json_encode([
            'status' => 'success',
            'user' => [
                'id' => $user['id'],
                'full_name' => $user['full_name'],
                'username' => $user['username'],
                'role' => $user['role'],
                'class_level' => $user['class_level']
            ]
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'اسم المستخدم أو كلمة المرور غير صحيحة.']);
    }
    exit;
}

if ($action === 'logout') {
    session_destroy();
    echo json_encode(['status' => 'success']);
    exit;
}

if ($action === 'get_users') {
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'teacher'])) {
        echo json_encode(['status' => 'error', 'message' => 'غير مصرح لك.']);
        exit;
    }

    if ($_SESSION['user_role'] === 'admin') {
        $stmt = $pdo->query("SELECT id, full_name, username, plain_pass, role, class_level, status, created_at FROM users WHERE role != 'admin' ORDER BY FIELD(role, 'student', 'teacher'), id DESC");
    } else {
        $stmt = $pdo->query("SELECT id, full_name, username, plain_pass, role, class_level, status, created_at FROM users WHERE role = 'student' ORDER BY id DESC");
    }
    echo json_encode(['status' => 'success', 'users' => $stmt->fetchAll()]);
    exit;
}

if ($action === 'change_user_password') {
    $allowTeachers = false;
    $actorRole = $_SESSION['user_role'] ?? '';

    if (!isset($_SESSION['user_id']) || $actorRole === 'student') {
        echo json_encode(['status' => 'error', 'message' => 'تغيير كلمة المرور غير مسموح للتلاميذ.']);
        exit;
    }

    $canChange = ($actorRole === 'admin') || ($allowTeachers && $actorRole === 'teacher');
    if (!$canChange) {
        echo json_encode(['status' => 'error', 'message' => 'تغيير كلمة المرور متاح للمدير فقط.']);
        exit;
    }

    $targetId = intval($_POST['user_id'] ?? 0);
    $newPass = trim($_POST['new_password'] ?? '');

    if ($targetId <= 0 || strlen($newPass) < 3) {
        echo json_encode(['status' => 'error', 'message' => 'يرجى إدخال كلمة مرور صالحة (3 أحرف أو أرقام على الأقل).']);
        exit;
    }

    $chk = $pdo->prepare("SELECT id, full_name, role FROM users WHERE id = ? AND role != 'admin'");
    $chk->execute([$targetId]);
    $targetUser = $chk->fetch();

    if (!$targetUser) {
        echo json_encode(['status' => 'error', 'message' => 'الحساب غير موجود أو لا يمكن تغييره.']);
        exit;
    }

    $hash = password_hash($newPass, PASSWORD_DEFAULT);
    $upd = $pdo->prepare("UPDATE users SET password_hash = ?, plain_pass = ? WHERE id = ?");
    $upd->execute([$hash, $newPass, $targetId]);

    echo json_encode([
        'status' => 'success',
        'message' => "تم تغيير كلمة مرور ({$targetUser['full_name']}) بنجاح! الباسورد الجديد: {$newPass}",
        'user_id' => $targetId,
        'new_password' => $newPass
    ]);
    exit;
}

if ($action === 'approve_user') {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
        echo json_encode(['status' => 'error', 'message' => 'غير مصرح لك.']);
        exit;
    }

    $uid = intval($_POST['user_id'] ?? 0);
    $stmt = $pdo->prepare("UPDATE users SET status = 'approved' WHERE id = ? AND role != 'admin'");
    $stmt->execute([$uid]);
    echo json_encode(['status' => 'success', 'message' => 'تم تفعيل الحساب بنجاح!']);
    exit;
}

if ($action === 'delete_user') {
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'teacher'])) {
        echo json_encode(['status' => 'error', 'message' => 'غير مصرح لك.']);
        exit;
    }

    $uid = intval($_POST['user_id'] ?? 0);

    if ($_SESSION['user_role'] === 'teacher') {
        $chk = $pdo->prepare("SELECT role FROM users WHERE id = ?");
        $chk->execute([$uid]);
        $target = $chk->fetch();
        if (!$target || $target['role'] !== 'student') {
            echo json_encode(['status' => 'error', 'message' => 'يمكنك حذف حسابات التلاميذ فقط.']);
            exit;
        }
    }

    $filesStmt = $pdo->prepare("SELECT file_path FROM tasks WHERE teacher_id = ?");
    $filesStmt->execute([$uid]);
    foreach ($filesStmt->fetchAll() as $row) {
        if (!empty($row['file_path']) && file_exists(__DIR__ . '/' . $row['file_path'])) {
            unlink(__DIR__ . '/' . $row['file_path']);
        }
    }

    $pdo->prepare("DELETE FROM tasks WHERE teacher_id = ?")->execute([$uid]);
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
    $stmt->execute([$uid]);
    echo json_encode(['status' => 'success', 'message' => 'تم حذف الحساب بنجاح.']);
    exit;
}

if ($action === 'update_admin_credentials') {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
        echo json_encode(['status' => 'error', 'message' => 'غير مصرح لك.']);
        exit;
    }

    $new_name = trim($_POST['full_name'] ?? '');
    $new_user = trim($_POST['username'] ?? '');
    $new_pass = $_POST['password'] ?? '';

    if (empty($new_name) || empty($new_user)) {
        echo json_encode(['status' => 'error', 'message' => 'الاسم واسم المستخدم مطلوبان.']);
        exit;
    }

    if (!empty($new_pass)) {
        $hash = password_hash($new_pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, username = ?, password_hash = ? WHERE id = ?");
        $stmt->execute([$new_name, $new_user, $hash, $_SESSION['user_id']]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, username = ? WHERE id = ?");
        $stmt->execute([$new_name, $new_user, $_SESSION['user_id']]);
    }

    $_SESSION['user_name'] = $new_name;
    $_SESSION['user_username'] = $new_user;

    echo json_encode(['status' => 'success', 'message' => 'تم تحديث بيانات المدير بنجاح!']);
    exit;
}

if ($action === 'mark_task_seen') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'ignored']);
        exit;
    }

    $taskId = intval($_POST['task_id'] ?? 0);
    $viewerUserId = intval($_SESSION['user_id']);

    if ($taskId <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'رقم المنشور غير صالح.']);
        exit;
    }

    $chkTask = $pdo->prepare("SELECT id FROM tasks WHERE id = ?");
    $chkTask->execute([$taskId]);
    if (!$chkTask->fetch()) {
        echo json_encode(['status' => 'error', 'message' => 'المنشور غير موجود.']);
        exit;
    }

    $insView = $pdo->prepare("
        INSERT INTO task_views (task_id, student_id, seen_at)
        VALUES (?, ?, CURRENT_TIMESTAMP)
        ON DUPLICATE KEY UPDATE seen_at = CURRENT_TIMESTAMP
    ");
    $insView->execute([$taskId, $viewerUserId]);

    echo json_encode(['status' => 'success']);
    exit;
}

function attachViewersToTasks(PDO $pdo, array $tasks): array {
    if (empty($tasks)) {
        return [];
    }

    $taskIds = array_map(fn($t) => intval($t['id']), $tasks);
    $placeholders = implode(',', array_fill(0, count($taskIds), '?'));

    $sql = "
        SELECT 
            tv.task_id,
            tv.student_id,
            tv.seen_at,
            u.full_name,
            u.username,
            u.class_level
        FROM task_views tv
        JOIN users u ON tv.student_id = u.id
        WHERE tv.task_id IN ($placeholders)
          AND u.role = 'student'
        ORDER BY tv.seen_at DESC
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($taskIds);
    $rows = $stmt->fetchAll();

    $byTask = [];
    foreach ($rows as $r) {
        $tid = intval($r['task_id']);
        if (!isset($byTask[$tid])) {
            $byTask[$tid] = [];
        }
        $byTask[$tid][] = [
            'student_id' => intval($r['student_id']),
            'full_name' => $r['full_name'],
            'username' => $r['username'],
            'class_level' => $r['class_level'],
            'seen_at' => $r['seen_at']
        ];
    }

    foreach ($tasks as &$task) {
        $tid = intval($task['id']);
        $list = $byTask[$tid] ?? [];
        $task['seen_by'] = $list;
        $task['views_count'] = count($list);
    }
    unset($task);

    return $tasks;
}

if ($action === 'get_tasks') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'يجب تسجيل الدخول أولاً.']);
        exit;
    }

    $role = $_SESSION['user_role'];
    $currentUserId = intval($_SESSION['user_id']);
    $classSubjectsRows = getAllClassSubjectsMysql($pdo);

    if ($role === 'student') {
        $stmtU = $pdo->prepare("SELECT class_level FROM users WHERE id = ?");
        $stmtU->execute([$currentUserId]);
        $uRow = $stmtU->fetch();
        $studentClass = $uRow ? trim($uRow['class_level'] ?? '') : '';

        if (empty($studentClass)) {
            echo json_encode([
                'status' => 'need_class',
                'tasks' => [],
                'class_subjects' => $classSubjectsRows
            ]);
            exit;
        }

        $stmt = $pdo->prepare("
            SELECT 
                tasks.*, 
                users.full_name AS teacher_name,
                CASE WHEN tv.id IS NULL THEN 1 ELSE 0 END AS is_unread
            FROM tasks 
            JOIN users ON tasks.teacher_id = users.id 
            LEFT JOIN task_views tv 
                ON tv.task_id = tasks.id 
               AND tv.student_id = ?
            WHERE tasks.class_level = ?
            ORDER BY tasks.due_date ASC, tasks.created_at DESC
        ");
        $stmt->execute([$currentUserId, $studentClass]);
        echo json_encode([
            'status' => 'success',
            'tasks' => $stmt->fetchAll(),
            'student_class' => $studentClass,
            'class_subjects' => $classSubjectsRows
        ]);
        exit;
    } elseif ($role === 'teacher') {
        $stmt = $pdo->prepare("
            SELECT 
                tasks.*, 
                users.full_name AS teacher_name,
                CASE WHEN tv.id IS NULL THEN 1 ELSE 0 END AS is_unread
            FROM tasks 
            JOIN users ON tasks.teacher_id = users.id 
            LEFT JOIN task_views tv 
                ON tv.task_id = tasks.id 
               AND tv.student_id = ?
            WHERE tasks.teacher_id = ?
            ORDER BY tasks.due_date ASC, tasks.created_at DESC
        ");
        $stmt->execute([$currentUserId, $currentUserId]);
        $tasks = attachViewersToTasks($pdo, $stmt->fetchAll());
        echo json_encode([
            'status' => 'success',
            'tasks' => $tasks,
            'class_subjects' => $classSubjectsRows
        ]);
        exit;
    } else {
        $stmt = $pdo->prepare("
            SELECT 
                tasks.*, 
                users.full_name AS teacher_name,
                CASE WHEN tv.id IS NULL THEN 1 ELSE 0 END AS is_unread
            FROM tasks 
            JOIN users ON tasks.teacher_id = users.id 
            LEFT JOIN task_views tv 
                ON tv.task_id = tasks.id 
               AND tv.student_id = ?
            ORDER BY tasks.due_date ASC, tasks.created_at DESC
        ");
        $stmt->execute([$currentUserId]);
        $tasks = attachViewersToTasks($pdo, $stmt->fetchAll());
        echo json_encode([
            'status' => 'success',
            'tasks' => $tasks,
            'class_subjects' => $classSubjectsRows
        ]);
        exit;
    }
}

if ($action === 'add_task') {
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'teacher'])) {
        echo json_encode(['status' => 'error', 'message' => 'هذه الصلاحية للأساتذة والإدارة فقط.']);
        exit;
    }

    $class_level = trim($_POST['class_level'] ?? '');
    $subject_name = trim($_POST['subject_name'] ?? '');
    $task_type = trim($_POST['task_type'] ?? 'واجب');
    $due_date = $_POST['due_date'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $attachment_url = trim($_POST['attachment_url'] ?? '');

    if (empty($class_level) || empty($subject_name) || empty($due_date) || empty($description)) {
        echo json_encode(['status' => 'error', 'message' => 'يرجى ملء جميع الحقول المطلوبة.']);
        exit;
    }

    $pdo->prepare("INSERT IGNORE INTO custom_filters (filter_category, filter_value, created_by) VALUES ('class_level', ?, ?)")->execute([$class_level, $_SESSION['user_id']]);
    $pdo->prepare("INSERT IGNORE INTO custom_filters (filter_category, filter_value, created_by) VALUES ('task_type', ?, ?)")->execute([$task_type, $_SESSION['user_id']]);

    $file_path = null;
    $file_name = null;

    if (isset($_FILES['task_file']) && $_FILES['task_file']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . '/uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0775, true);
        }

        $original_name = basename($_FILES['task_file']['name']);
        $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
        $allowed_exts = ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'txt', 'zip'];

        if (!in_array($ext, $allowed_exts)) {
            echo json_encode(['status' => 'error', 'message' => 'صيغة الملف غير مدعومة.']);
            exit;
        }

        if ($_FILES['task_file']['size'] > 15 * 1024 * 1024) {
            echo json_encode(['status' => 'error', 'message' => 'الحد الأقصى لحجم الملف 15MB.']);
            exit;
        }

        $safe_filename = uniqid('file_', true) . '.' . $ext;
        if (move_uploaded_file($_FILES['task_file']['tmp_name'], $upload_dir . $safe_filename)) {
            $file_path = 'uploads/' . $safe_filename;
            $file_name = $original_name;
        }
    }

    $stmt = $pdo->prepare("
        INSERT INTO tasks (teacher_id, class_level, subject_name, task_type, due_date, description, attachment_url, file_path, file_name) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $_SESSION['user_id'],
        $class_level,
        $subject_name,
        $task_type,
        $due_date,
        $description,
        $attachment_url ?: null,
        $file_path,
        $file_name
    ]);

    saveClassSubjectsMysql($pdo, [$class_level], [$subject_name], intval($_SESSION['user_id']));

    echo json_encode(['status' => 'success', 'message' => "تم النشر لصف ($class_level) في مفكرة معهد الجنوب بنجاح!"]);
    exit;
}

if ($action === 'delete_task') {
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'teacher'])) {
        echo json_encode(['status' => 'error', 'message' => 'غير مصرح لك.']);
        exit;
    }

    $task_id = intval($_POST['task_id'] ?? 0);
    $is_admin = ($_SESSION['user_role'] === 'admin');

    if ($is_admin) {
        $stmt = $pdo->prepare("SELECT file_path FROM tasks WHERE id = ?");
        $stmt->execute([$task_id]);
    } else {
        $stmt = $pdo->prepare("SELECT file_path FROM tasks WHERE id = ? AND teacher_id = ?");
        $stmt->execute([$task_id, $_SESSION['user_id']]);
    }

    $task = $stmt->fetch();
    if ($task) {
        if (!empty($task['file_path']) && file_exists(__DIR__ . '/' . $task['file_path'])) {
            unlink(__DIR__ . '/' . $task['file_path']);
        }
        $del = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $del->execute([$task_id]);
        echo json_encode(['status' => 'success', 'message' => 'تم الحذف بنجاح.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'لا تملك صلاحية حذف هذه المهمة.']);
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'طلب غير صالح.']);
?>
