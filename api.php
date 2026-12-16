<?php
ob_start();
ini_set('display_errors', '0');
error_reporting(E_ALL);

$sessDir = '/tmp/php_sessions';
if (!is_dir($sessDir)) {
    @mkdir($sessDir, 0777, true);
}
session_save_path($sessDir);

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

session_set_cookie_params([
    'lifetime' => 86400 * 7,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
require_once 'db.php';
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

// دعم استقبال البيانات سواء كانت FormData أو JSON
if (empty($_POST)) {$rawInput = file_get_contents('php://input');
    $jsonInput = json_decode($rawInput, true);
    if (is_array($jsonInput)) {
        $_POST =$jsonInput;
    }
}

// إنشاء الجداول تلقائياً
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
");

try {
    $pdo->exec("ALTER TABLE users ADD COLUMN plain_pass VARCHAR(100) DEFAULT NULL");
} catch (PDOException $e) {}

// إضافة الفلاتر الافتراضية
$stmtCheckFilters =$pdo->query("SELECT COUNT(*) FROM custom_filters");
if ($stmtCheckFilters->fetchColumn() == 0) {$defaultClasses = ['BP', 'BT1', 'BT2', 'BT3', 'TS1', 'TS2'];
    $insFilter =$pdo->prepare("INSERT IGNORE INTO custom_filters (filter_category, filter_value) VALUES ('class_level', ?)");
    foreach ($defaultClasses as$cls) {
        $insFilter->execute([$cls]);
    }

    $defaultTypes = ['واجب', 'امتحان', 'إعلان', 'ملخص / درس'];
    $insType =$pdo->prepare("INSERT IGNORE INTO custom_filters (filter_category, filter_value) VALUES ('task_type', ?)");
    foreach ($defaultTypes as$tp) {
        $insType->execute([$tp]);
    }
}

// إنشاء حساب المدير الافتراضي
$stmtAdmin =$pdo->prepare("SELECT id FROM users WHERE role = 'admin' LIMIT 1");
$stmtAdmin->execute();
if (!$stmtAdmin->fetch()) {
    $defaultAdminUser = getenv('ADMIN_USER') ?: 'admin';$defaultAdminPass = getenv('ADMIN_PASS') ?: 'admin123';
    $hash = password_hash($defaultAdminPass, PASSWORD_DEFAULT);
    $ins =$pdo->prepare("INSERT INTO users (full_name, username, password_hash, role, status) VALUES (?, ?, ?, 'admin', 'approved')");
    $ins->execute(['مدير معهد الجنوب', $defaultAdminUser,$hash]);
}

// توليد يوزر تلقائي من اسم التلميذ
function generateUniqueStudentUsername($pdo, $fullName) {$arMap = [
        'أ'=>'a','إ'=>'e','آ'=>'a','ا'=>'a','ب'=>'b','ت'=>'t','ث'=>'th',
        'ج'=>'j','ح'=>'h','خ'=>'kh','د'=>'d','ذ'=>'z','ر'=>'r','ز'=>'z',
        'س'=>'s','ش'=>'sh','ص'=>'s','ض'=>'d','ط'=>'t','ظ'=>'z','ع'=>'a',
        'غ'=>'gh','ف'=>'f','ق'=>'k','ك'=>'k','ل'=>'l','م'=>'m','ن'=>'n',
        'ه'=>'h','ة'=>'a','و'=>'w','ؤ'=>'o','ي'=>'y','ى'=>'a','ئ'=>'e','ء'=>'a'
    ];
    $clean = mb_strtolower(trim($fullName), 'UTF-8');$latin = '';
    $chars = preg_split('//u',$clean, -1, PREG_SPLIT_NO_EMPTY);
    foreach ($chars as$ch) {
        if (isset($arMap[$ch])) {$latin .= $arMap[$ch];
        } elseif (preg_match('/[a-z0-9]/', $ch)) {
            $latin .=$ch;
        } elseif ($ch === ' ' \vert{}\vert{}$ch === '-' || $ch === '_') {$latin .= '_';
        }
    }
    $latin = preg_replace('/_+/', '_', trim($latin, '_'));
    if (strlen($latin) < 3) {$latin = 'std';
    }
    $latin = substr($latin, 0, 14);

    $stmtCheck =$pdo->prepare("SELECT id FROM users WHERE username = ?");
    for ($i = 0; $i < 20; $i++) {
        $randNum = rand(100, 999);$candidate = $latin .$randNum;
        $stmtCheck->execute([$candidate]);
        if (!$stmtCheck->fetch()) {
            return $candidate;
        }
    }
    return 'std_' . uniqid();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// 1. فحص الجلسة
if ($action === 'check_session') {
    if (isset($_SESSION['user_id'])) {
        $stmtU =$pdo->prepare("SELECT class_level FROM users WHERE id = ?");
        $stmtU->execute([$_SESSION['user_id']]);
        $freshU =$stmtU->fetch();
        if ($freshU) {
            $_SESSION['user_class'] =$freshU['class_level'];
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

// 2. جلب الفلاتر
if ($action === 'get_filters') {
    $stmt =$pdo->query("SELECT id, filter_category, filter_value FROM custom_filters ORDER BY id ASC");
    $all =$stmt->fetchAll();

    $classes = [];$types = [];
    foreach ($all as$row) {
        if ($row['filter_category'] === 'class_level') {
            $classes[] =$row;
        } elseif ($row['filter_category'] === 'task_type') {
            $types[] =$row;
        }
    }

    echo json_encode(['status' => 'success', 'classes' => $classes, 'types' =>$types]);
    exit;
}

// 3. إضافة فلتر جديد
if ($action === 'add_filter') {
    if (!isset($_SESSION['user_id']) \vert{}\vert{} !in_array($_SESSION['user_role'], ['admin', 'teacher'])) {
        echo json_encode(['status' => 'error', 'message' => 'غير مصرح لك.']);
        exit;
    }

    $category =$_POST['filter_category'] ?? '';
    $value = trim($_POST['filter_value'] ?? '');

    if (!in_array($category, ['class_level', 'task_type']) \vert{}\vert{} empty($value)) {
        echo json_encode(['status' => 'error', 'message' => 'يرجى كتابة اسم الفلتر بشكل صحيح.']);
        exit;
    }

    $stmt =$pdo->prepare("INSERT IGNORE INTO custom_filters (filter_category, filter_value, created_by) VALUES (?, ?, ?)");
    $stmt->execute([$category, $value,$_SESSION['user_id']]);

    echo json_encode([
        'status' => 'success',
        'message' => "تمت إضافة ($value) إلى القائمة بنجاح!",
        'value' => $value
    ]);
    exit;
}

// 4. حذف فلتر
if ($action === 'delete_filter') {
    if (!isset($_SESSION['user_id']) \vert{}\vert{}$_SESSION['user_role'] !== 'admin') {
        echo json_encode(['status' => 'error', 'message' => 'حذف الفلاتر متاح للمدير فقط.']);
        exit;
    }

    $fid = intval($_POST['filter_id'] ?? 0);
    $stmt =$pdo->prepare("DELETE FROM custom_filters WHERE id = ?");
    $stmt->execute([$fid]);
    echo json_encode(['status' => 'success', 'message' => 'تم حذف الفلتر.']);
    exit;
}

// 5. إنشاء حساب أستاذ جديد
if ($action === 'register_teacher') {
    $full_name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password =$_POST['password'] ?? '';

    if (empty($full_name) \vert{}\vert{} empty($username)
