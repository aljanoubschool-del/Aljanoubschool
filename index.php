<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المفكرة الإلكترونية - معهد الجنوب</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap');
        :root {
            --cam-body: #18181b; --cam-gold: #d97706; --cam-gold-light: #fbbf24;
            --cam-red: #ef4444; --paper-bg: #fffdf7; --primary: #1e3a8a;
            --primary-light: #2563eb; --admin-color: #7c3aed; --secondary: #10b981;
            --whatsapp: #25D366; --text: #1e293b; --text-light: #64748b;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Cairo', sans-serif; }
        body { background-color: #e2e8f0; background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 20px 20px; color: var(--text); line-height: 1.6; }
        .camera-wrapper { max-width: 960px; margin: 1.5rem auto 1rem; padding: 0 1rem; }
        .camera-top-buttons { display: flex; justify-content: space-between; align-items: flex-end; padding: 0 2.2rem; }
        .shutter-btn { width: 58px; height: 14px; background: linear-gradient(180deg, #f59e0b, #b45309); border-radius: 6px 6px 0 0; border: 2px solid #78350f; border-bottom: none; }
        .viewfinder-bump { width: 150px; height: 22px; background: linear-gradient(180deg, #3f3f46, #18181b); border-radius: 12px 12px 0 0; display: flex; align-items: center; justify-content: center; border-top: 2px solid #52525b; }
        .flash-glass { width: 34px; height: 11px; background: linear-gradient(90deg, #e0f2fe, #bae6fd, #ffffff); border-radius: 3px; }
        .mode-dial { width: 44px; height: 14px; background: repeating-linear-gradient(90deg, #52525b, #52525b 3px, #27272a 3px, #27272a 6px); border-radius: 4px 4px 0 0; }
        .camera-body { background: linear-gradient(145deg, #1f1f23 0%, #111113 100%); border-radius: 22px; padding: 1.5rem; color: white; box-shadow: 0 18px 35px rgba(0,0,0,0.35); border: 3px solid #3f3f46; }
        .camera-layout { display: flex; align-items: center; justify-content: space-between; gap: 1.5rem; flex-wrap: wrap; }
        .camera-lens-outer { width: 155px; height: 155px; border-radius: 50%; background: conic-gradient(from 45deg, #27272a, #52525b, #18181b, #3f3f46, #27272a); padding: 10px; display: flex; align-items: center; justify-content: center; margin: 0 auto; }
        .camera-lens-ring { width: 100%; height: 100%; border-radius: 50%; border: 3px solid var(--cam-gold); background: radial-gradient(circle at 30% 30%, #1e3a8a 0%, #0f172a 60%, #020617 100%); display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 0.6rem; }
        .lens-badge { font-size: 0.62rem; color: var(--cam-gold-light); font-weight: 700; }
        .lens-title { font-size: 1.05rem; font-weight: 800; color: #fff; line-height: 1.25; margin: 2px 0; }
        .lens-sub { font-size: 0.65rem; color: #93c5fd; font-weight: 600; }
        .camera-screen { flex: 1; min-width: 260px; background: #090d16; border: 3px solid #3f3f46; border-radius: 14px; padding: 1.2rem 1.4rem; }
        .rec-indicator { display: flex; justify-content: space-between; align-items: center; font-size: 0.78rem; color: #94a3b8; margin-bottom: 0.5rem; border-bottom: 1px solid #1e293b; padding-bottom: 0.35rem; }
        .rec-dot { color: #f87171; font-weight: 700; }
        .camera-screen h1 { font-size: 1.4rem; color: var(--cam-gold-light); margin-bottom: 0.25rem; }
        .camera-screen p { font-size: 0.9rem; color: #cbd5e1; }
        .user-status-bar { margin-top: 0.85rem; padding-top: 0.65rem; border-top: 1px solid #1e293b; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; }
        .role-pill-header { background: rgba(251,191,36,0.15); border: 1px solid var(--cam-gold); color: var(--cam-gold-light); padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.82rem; font-weight: 700; }
        .container { max-width: 960px; margin: 0 auto 3rem; padding: 0 1rem; }
        .notebook-card { background-color: var(--paper-bg); border-radius: 14px; padding: 1.6rem; box-shadow: 0 6px 20px rgba(0,0,0,0.08); margin-bottom: 1.6rem; border: 1px solid #cbd5e1; border-right: 10px solid var(--cam-body); }
        .notebook-watermark { display: flex; justify-content: space-between; font-size: 0.78rem; color: #94a3b8; font-weight: 700; margin-bottom: 0.6rem; padding-bottom: 0.3rem; border-bottom: 1px dashed #cbd5e1; }
        .notebook-card.admin-card { border-right-color: var(--admin-color); }
        .notebook-card.student-card { border-right-color: var(--secondary); }
        .notebook-card h2 { color: var(--primary); margin-bottom: 1rem; font-size: 1.2rem; border-bottom: 2px solid var(--cam-gold); padding-bottom: 0.5rem; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1rem; margin-bottom: 1rem; }
        .form-group { display: flex; flex-direction: column; }
        label { font-weight: 700; margin-bottom: 0.3rem; font-size: 0.9rem; color: #1e293b; }
        input, select, textarea { padding: 0.7rem; border: 1px solid #94a3b8; border-radius: 8px; font-size: 0.95rem; outline: none; background: #fff; width: 100%; }
        .input-with-add { display: flex; gap: 0.4rem; align-items: center; }
        .btn-plus { background: var(--cam-body); color: var(--cam-gold-light); border: 1px solid var(--cam-gold); border-radius: 8px; padding: 0.65rem 0.85rem; font-size: 0.92rem; font-weight: 700; cursor: pointer; white-space: nowrap; }
        .btn-submit { background: var(--secondary); color: white; border: none; padding: 0.85rem 1.5rem; font-size: 1rem; font-weight: 700; border-radius: 8px; cursor: pointer; width: 100%; }
        .btn-admin { background: var(--admin-color); color: white; }
        .btn-logout { background: #fee2e2; color: var(--cam-red); border: none; padding: 0.4rem 0.9rem; border-radius: 6px; font-size: 0.85rem; font-weight: 700; cursor: pointer; }
        .auth-tabs { display: flex; gap: 0.5rem; margin-bottom: 1.2rem; }
        .auth-tab { flex: 1; padding: 0.7rem; background: #e2e8f0; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; color: var(--text); }
        .auth-tab.active { background: var(--cam-body); color: var(--cam-gold-light); }
        .quick-student-box { background: #fff; border: 2px solid #cbd5e1; border-right: 6px solid var(--secondary); border-radius: 10px; padding: 1.1rem; margin-bottom: 1.3rem; }
        .generated-credentials-box { background: #ecfdf5; border: 1px solid #6ee7b7; border-radius: 8px; padding: 0.9rem; margin-top: 0.8rem; }
        .cred-item { display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 0.6rem 0.8rem; border-radius: 6px; border: 1px solid #a7f3d0; margin-bottom: 0.45rem; flex-wrap: wrap; gap: 0.5rem; }
        .cred-code { font-family: monospace; font-size: 0.95rem; background: #f1f5f9; padding: 0.2rem 0.5rem; border-radius: 4px; color: #0f172a; font-weight: 700; }
        .btn-copy-wa { background: var(--whatsapp); color: white; border: none; padding: 0.35rem 0.7rem; border-radius: 6px; font-size: 0.8rem; font-weight: 700; text-decoration: none; cursor: pointer; }
        .teacher-row { display: flex; justify-content: space-between; align-items: center; padding: 0.85rem; border: 1px solid #cbd5e1; border-radius: 8px; margin-bottom: 0.55rem; flex-wrap: wrap; gap: 0.8rem; background: #fff; }
        .teacher-row.pending { border-right: 4px solid var(--cam-gold); background: #fffbeb; }
        .teacher-row.approved { border-right: 4px solid var(--secondary); }
        .status-pill { padding: 0.2rem 0.6rem; border-radius: 20px; font-size: 0.75rem; font-weight: 700; }
        .pill-pending { background: #fef3c7; color: #b45309; }
        .pill-role { background: #e0e7ff; color: #1e40af; }
        .pill-class { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
        .admin-actions { display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap; }
        .inline-class-select { padding: 0.3rem 0.5rem; font-size: 0.8rem; border-radius: 6px; border: 1px solid #94a3b8; width: auto; }
        .btn-sm { border: none; padding: 0.4rem 0.8rem; border-radius: 6px; font-size: 0.82rem; font-weight: 700; cursor: pointer; }
        .btn-approve { background: var(--secondary); color: white; }
        .btn-reject { background: #fee2e2; color: var(--cam-red); }
        .filter-tags-wrap { display: flex; flex-wrap: wrap; gap: 0.4rem; margin-top: 0.6rem; }
        .filter-chip { background: #e2e8f0; color: var(--text); padding: 0.25rem 0.7rem; border-radius: 20px; font-size: 0.82rem; display: inline-flex; align-items: center; gap: 0.4rem; font-weight: 600; }
        .filter-chip button { background: none; border: none; color: var(--cam-red); font-weight: 700; cursor: pointer; }
        .filters { display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); gap: 0.8rem; margin-bottom: 1.5rem; }
        .student-class-banner { background: #ecfdf5; border: 2px solid #6ee7b7; border-radius: 10px; padding: 1rem 1.2rem; margin-bottom: 1.2rem; }
        .student-choose-class-box { background: #fffbeb; border: 2px solid var(--cam-gold); border-radius: 12px; padding: 1.5rem; text-align: center; margin-bottom: 1.2rem; }
        .task-list { display: flex; flex-direction: column; gap: 1.1rem; }
        .task-item { background: #fff; border: 1px solid #cbd5e1; border-right: 6px solid var(--primary-light); border-radius: 10px; padding: 1.1rem 1.2rem; display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; flex-wrap: wrap; }
        .task-content { flex: 1; min-width: 240px; }
        .task-item.type-exam { border-right-color: var(--cam-red); }
        .task-item.type-note { border-right-color: var(--cam-gold); }
        .task-item.completed { opacity: 0.6; background: #f8fafc; }
        .task-item.completed .task-title { text-decoration: line-through; }
        .polaroid-stamp { display: inline-block; font-size: 0.72rem; font-weight: 800; color: var(--cam-gold); background: var(--cam-body); padding: 0.15rem 0.6rem; border-radius: 4px; margin-bottom: 0.45rem; }
        .task-header { display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 0.4rem; }
        .badge { padding: 0.2rem 0.65rem; border-radius: 20px; font-size: 0.75rem; font-weight: 700; color: white; }
        .badge-type { background: var(--primary-light); }
        .badge-exam { background: var(--cam-red); }
        .badge-note { background: var(--cam-gold); }
        .badge-grade { background: #334155; }
        .task-title { font-weight: 800; font-size: 1.12rem; color: var(--primary); }
        .task-desc { color: var(--text); font-size: 0.95rem; margin-bottom: 0.7rem; white-space: pre-line; background: #fffdf7; padding: 0.6rem 0.8rem; border-radius: 6px; border-right: 3px solid #cbd5e1; }
        .attachments-box { display: flex; gap: 0.6rem; flex-wrap: wrap; margin-bottom: 0.7rem; }
        .polaroid-frame { background: #fff; border: 2px solid #e2e8f0; border-bottom-width: 18px; border-radius: 6px; padding: 6px; max-width: 220px; text-align: center; }
        .polaroid-frame img { width: 100%; height: 120px; object-fit: cover; border-radius: 4px; display: block; }
        .polaroid-caption { font-size: 0.72rem; font-weight: 800; color: var(--cam-body); margin-top: 4px; }
        .attachment-link { display: inline-flex; align-items: center; gap: 0.35rem; background: #eff6ff; color: var(--primary-light); border: 1px solid #bfdbfe; padding: 0.4rem 0.8rem; border-radius: 6px; text-decoration: none; font-size: 0.85rem; font-weight: 700; }
        .attachment-file { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .task-meta { font-size: 0.85rem; color: var(--text-light); display: flex; gap: 1.2rem; flex-wrap: wrap; }
        .task-actions { display: flex; flex-direction: column; gap: 0.5rem; min-width: 125px; }
        .btn-action { border: none; padding: 0.5rem 0.8rem; border-radius: 6px; cursor: pointer; font-weight: 700; font-size: 0.82rem; text-align: center; text-decoration: none; display: block; }
        .btn-check { background: #e2e8f0; color: var(--text); }
        .btn-check.done { background: var(--secondary); color: white; }
        .btn-wa { background: var(--whatsapp); color: white; }
        .btn-delete { background: #fee2e2; color: var(--cam-red); }
        .hidden { display: none !important; }
        .status-msg { text-align: center; padding: 2rem; color: var(--text-light); }
        .hint { font-size: 0.78rem; color: var(--text-light); margin-top: 0.25rem; }
        .alert-info { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; padding: 0.8rem; border-radius: 8px; font-size: 0.88rem; margin-bottom: 1rem; }
    </style>
</head>
<body>

<div class="camera-wrapper">
    <div class="camera-top-buttons">
        <div class="shutter-btn"></div>
        <div class="viewfinder-bump"><div class="flash-glass"></div></div>
        <div class="mode-dial"></div>
    </div>
    <div class="camera-body">
        <div class="camera-layout">
            <div class="camera-lens-outer">
                <div class="camera-lens-ring">
                    <span class="lens-badge">📷 NOTEBOOK CAM</span>
                    <div class="lens-title">معهد الجنوب</div>
                    <span class="lens-sub">المفكرة الإلكترونية</span>
                </div>
            </div>
            <div class="camera-screen">
                <div class="rec-indicator">
                    <span class="rec-dot" id="headerStatusDot">LOCKED • بوابة الدخول</span>
                    <span>معهد الجنوب</span>
                </div>
                <h1 id="headerMainTitle">📷 مفكرة معهد الجنوب</h1>
                <p id="headerSubTitle">يرجى تسجيل الدخول للانتقال إلى صفحتك (تلميذ / أستاذ / إدارة)</p>
                <div id="loggedUserBar" class="user-status-bar hidden">
                    <span class="role-pill-header" id="headerRoleBadge"></span>
                    <button class="btn-logout" id="btnGlobalLogout">🚪 تسجيل خروج</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div id="authBox" class="notebook-card">
        <div class="notebook-watermark"><span>🔐 بوابة معهد الجنوب</span><span>تسجيل الدخول الموحد</span></div>
        <h2>🔑 تسجيل الدخول إلى مفكرة معهد الجنوب</h2>
        <div class="auth-tabs">
            <button class="auth-tab active" id="tabLogin">تسجيل الدخول (Log In)</button>
            <button class="auth-tab" id="tabRegister">طلب حساب أستاذ جديد</button>
        </div>
        <form id="loginForm">
            <div class="alert-info">💡 أدخل اسم المستخدم وكلمة المرور؛ وسيقوم النظام بتوجيهك تلقائياً حسب حسابك.</div>
            <div class="form-grid">
                <div class="form-group"><label>اسم المستخدم</label><input type="text" name="username" required></div>
                <div class="form-group"><label>كلمة المرور</label><input type="password" name="password" required></div>
            </div>
            <button type="submit" class="btn-submit">تسجيل الدخول</button>
        </form>
        <form id="registerForm" class="hidden">
            <div class="form-grid">
                <div class="form-group"><label>الاسم الكامل للأستاذ</label><input type="text" name="full_name" required></div>
                <div class="form-group"><label>اسم المستخدم</label><input type="text" name="username" required></div>
                <div class="form-group"><label>كلمة المرور</label><input type="password" name="password" required></div>
            </div>
            <button type="submit" class="btn-submit">إرسال طلب حساب أستاذ للمدير</button>
        </form>
    </div>

    <div id="adminPanel" class="notebook-card admin-card hidden">
        <div class="notebook-watermark"><span>👑 الإدارة العامة</span><span>معهد الجنوب</span></div>
        <h2>👑 لوحة إشراف المدير (<strong id="adminDisplayName"></strong>)</h2>
        <div class="quick-student-box">
            <h3>🎓 إضافة اسم طالب وتوليد يوزر تلقائياً</h3>
            <form id="quickStudentFormAdmin">
                <div class="form-group" style="margin-bottom:0.7rem;">
                    <label>الصف الدراسي (اختياري)</label>
                    <select name="class_level" id="adminQuickStudentClass"><option value="none">— بدون تحديد فئة —</option></select>
                </div>
                <div class="form-group" style="margin-bottom:0.7rem;">
                    <label>اسم الطالب (أو عدة أسماء كل اسم بسطر)</label>
                    <textarea name="student_names" rows="2" required></textarea>
                </div>
                <button type="submit" class="btn-submit">⚡ إنشاء وتوليد يوزر الطالب تلقائياً</button>
            </form>
            <div id="generatedStudentsResultAdmin" class="generated-credentials-box hidden"></div>
        </div>
        <h3 style="font-size:1.05rem; margin-bottom:0.8rem; color:var(--admin-color);">👥 قائمة الحسابات</h3>
        <div id="usersManagementList" style="margin-bottom:1.2rem;"></div>
        <details style="background:#fff; padding:1rem; border-radius:8px; border:1px solid #cbd5e1; margin-bottom:0.8rem;">
            <summary style="cursor:pointer; font-weight:700; color:var(--primary);">🏷️ إدارة الفلاتر المخصصة</summary>
            <div style="margin-top:0.8rem;">
                <p style="font-size:0.85rem; font-weight:700;">الصفوف:</p><div id="adminClassChips" class="filter-tags-wrap"></div>
                <p style="font-size:0.85rem; font-weight:700; margin-top:0.8rem;">التصنيفات:</p><div id="adminTypeChips" class="filter-tags-wrap"></div>
            </div>
        </details>
        <details style="background:#fff; padding:1rem; border-radius:8px; border:1px solid #cbd5e1;">
            <summary style="cursor:pointer; font-weight:700; color:var(--primary);">⚙️ تغيير بيانات المدير</summary>
            <form id="adminSettingsForm" style="margin-top:1rem;">
                <div class="form-grid">
                    <div class="form-group"><label>الاسم الظاهر</label><input type="text" name="full_name" id="adminNewName" required></div>
                    <div class="form-group"><label>اسم المستخدم</label><input type="text" name="username" id="adminNewUser" required></div>
                    <div class="form-group"><label>كلمة مرور جديدة</label><input type="password" name="password"></div>
                </div>
                <button type="submit" class="btn-submit btn-admin">حفظ إعدادات المدير</button>
            </form>
        </details>
    </div>

    <div id="teacherStudentsPanel" class="notebook-card hidden">
        <div class="notebook-watermark"><span>🎓 تسجيل التلاميذ</span><span>توليد يوزر تلقائي</span></div>
        <h2>🎓 إضافة أسماء طلاب</h2>
        <div class="quick-student-box">
            <form id="quickStudentFormTeacher">
                <div class="form-group" style="margin-bottom:0.7rem;">
                    <label>الصف الدراسي (اختياري)</label>
                    <select name="class_level" id="teacherQuickStudentClass"><option value="none">— بدون تحديد فئة —</option></select>
                </div>
                <div class="form-group" style="margin-bottom:0.7rem;">
                    <label>اسم الطالب</label>
                    <textarea name="student_names" rows="2" required></textarea>
                </div>
                <button type="submit" class="btn-submit">⚡ إنشاء وتوليد يوزر الطالب</button>
            </form>
            <div id="generatedStudentsResultTeacher" class="generated-credentials-box hidden"></div>
        </div>
        <details style="background:#fff; padding:0.9rem; border-radius:8px; border:1px solid #cbd5e1;">
            <summary style="cursor:pointer; font-weight:700; color:var(--primary);">📋 قائمة التلاميذ</summary>
            <div id="teacherStudentsList" style="margin-top:0.8rem;"></div>
        </details>
    </div>

    <div id="staffPublishPanel" class="notebook-card hidden">
        <div class="notebook-watermark"><span>📷 مفكرة معهد الجنوب</span><span>إضافة واجب جديد</span></div>
        <h2>📸 نشر درس أو واجب جديد (<strong id="staffDisplayName"></strong>)</h2>
        <form id="taskForm" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group">
                    <label>الصف / المستوى</label>
                    <div class="input-with-add">
                        <select name="class_level" id="teacherClassSelect" required></select>
                        <button type="button" class="btn-plus" onclick="addCustomFilter('class_level')">+ صف</button>
                    </div>
                </div>
                <div class="form-group"><label>اسم المادة</label><input type="text" name="subject_name" required></div>
                <div class="form-group">
                    <label>نوع المهمة</label>
                    <div class="input-with-add">
                        <select name="task_type" id="teacherTypeSelect" required></select>
                        <button type="button" class="btn-plus" onclick="addCustomFilter('task_type')">+ نوع</button>
                    </div>
                </div>
                <div class="form-group"><label>تاريخ التسليم</label><input type="date" name="due_date" required></div>
            </div>
            <div class="form-grid">
                <div class="form-group"><label>📸 رفع صورة أو ملف</label><input type="file" name="task_file"></div>
                <div class="form-group"><label>🔗 رابط خارجي (اختياري)</label><input type="url" name="attachment_url"></div>
            </div>
            <div class="form-group" style="margin-bottom:1rem;"><label>تفاصيل الواجب</label><textarea name="description" rows="3" required></textarea></div>
            <button type="submit" class="btn-submit" id="btnPublish">📸 حفظ ونشر</button>
        </form>
    </div>

    <div id="agendaCard" class="notebook-card hidden">
        <div class="notebook-watermark"><span>📷 مفكرة معهد الجنوب</span><span>سجل الدروس</span></div>
        <h2 id="listHeading">📋 صفحات المفكرة</h2>
        <div id="studentLockedClassBanner" class="student-class-banner hidden">
            <strong>🎓 صفك المسجّل: <span id="studentClassBadgeText" style="background:#065f46; color:white; padding:0.15rem 0.65rem; border-radius:20px;"></span></strong>
        </div>
        <div id="studentChooseClassBox" class="student-choose-class-box hidden">
            <h3 style="color:#92400e; margin-bottom:0.5rem;">🎓 اختر صفك الدراسي:</h3>
            <div style="max-width:340px; margin:0 auto; display:flex; gap:0.5rem;">
                <select id="studentFirstClassSelect"></select>
                <button type="button" class="btn-submit" style="width:auto;" onclick="confirmStudentOwnClass()">✔️ تثبيت</button>
            </div>
        </div>
        <div class="filters" id="filtersRow">
            <select id="filterClass"><option value="all">جميع الصفوف</option></select>
            <select id="filterType"><option value="all">جميع التصنيفات</option></select>
            <input type="text" id="filterSubject" placeholder="🔍 ابحث باسم المادة...">
            <input type="date" id="filterDate">
        </div>
        <div id="taskList" class="task-list"></div>
    </div>
</div>

<script>
    let currentUser = null;
    let tasksData = [];
    let filtersData = { classes: [], types: [] };
    let completedIds = JSON.parse(localStorage.getItem('instituteCompletedTasks')) || [];

    const authBox = document.getElementById('authBox');
    const adminPanel = document.getElementById('adminPanel');
    const teacherStudentsPanel = document.getElementById('teacherStudentsPanel');
    const staffPublishPanel = document.getElementById('staffPublishPanel');
    const agendaCard = document.getElementById('agendaCard');
    const loggedUserBar = document.getElementById('loggedUserBar');

    async function loadDynamicFilters(selectAfterAdd = null) {
        try {
            const res = await fetch('api.php?action=get_filters', { credentials: 'same-origin' });
            const data = await res.json();
            if (data.status === 'success') {
                filtersData = data;
                populateFilterSelects(selectAfterAdd);
            }
        } catch (e) {}
    }

    function populateFilterSelects(selectAfterAdd = null) {
        const classOptionsHtml = filtersData.classes.map(c => `<option value="${c.filter_value}">${c.filter_value}</option>`).join('');
        const tClassSel = document.getElementById('teacherClassSelect');
        tClassSel.innerHTML = classOptionsHtml;
        if (selectAfterAdd && selectAfterAdd.category === 'class_level') tClassSel.value = selectAfterAdd.value;

        const optionalClassHtml = '<option value="none">— بدون تحديد فئة الآن —</option>' + classOptionsHtml;
        document.getElementById('adminQuickStudentClass').innerHTML = optionalClassHtml;
        document.getElementById('teacherQuickStudentClass').innerHTML = optionalClassHtml;
        document.getElementById('studentFirstClassSelect').innerHTML = classOptionsHtml;

        const tTypeSel = document.getElementById('teacherTypeSelect');
        tTypeSel.innerHTML = filtersData.types.map(t => `<option value="${t.filter_value}">${t.filter_value}</option>`).join('');
        if (selectAfterAdd && selectAfterAdd.category === 'task_type') tTypeSel.value = selectAfterAdd.value;

        document.getElementById('filterClass').innerHTML = '<option value="all">جميع الصفوف</option>' + classOptionsHtml;
        document.getElementById('filterType').innerHTML = '<option value="all">جميع التصنيفات</option>' + filtersData.types.map(t => `<option value="${t.filter_value}">${t.filter_value}</option>`).join('');

        document.getElementById('adminClassChips').innerHTML = filtersData.classes.map(c => `<span class="filter-chip">${c.filter_value} <button type="button" onclick="deleteFilter(${c.id}, '${c.filter_value}')">×</button></span>`).join('');
        document.getElementById('adminTypeChips').innerHTML = filtersData.types.map(t => `<span class="filter-chip">${t.filter_value} <button type="button" onclick="deleteFilter(${t.id}, '${t.filter_value}')">×</button></span>`).join('');
    }

    window.addCustomFilter = async function(category) {
        const val = prompt(category === 'class_level' ? "اسم الصف الجديد:" : "اسم التصنيف الجديد:");
        if (!val || !val.trim()) return;
        const fd = new FormData(); fd.append('action', 'add_filter'); fd.append('filter_category', category); fd.append('filter_value', val.trim());
        const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json();
        alert(data.message);
        if (data.status === 'success') await loadDynamicFilters({ category, value: data.value });
    };

    window.deleteFilter = async function(id, name) {
        if (!confirm(`حذف (${name})؟`)) return;
        const fd = new FormData(); fd.append('action', 'delete_filter'); fd.append('filter_id', id);
        const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json();
        if (data.status === 'success') loadDynamicFilters();
    };

    async function checkSession() {
        await loadDynamicFilters();
        try {
            const res = await fetch('api.php?action=check_session', { credentials: 'same-origin' });
            const data = await res.json();
            currentUser = (data.status === 'logged_in') ? data.user : null;
        } catch (e) { currentUser = null; }
        routeUserByRole();
    }

    function routeUserByRole() {
        const banner = document.getElementById('studentLockedClassBanner');
        const chooseBox = document.getElementById('studentChooseClassBox');
        const filterClassEl = document.getElementById('filterClass');

        if (!currentUser) {
            authBox.classList.remove('hidden'); adminPanel.classList.add('hidden');
            teacherStudentsPanel.classList.add('hidden'); staffPublishPanel.classList.add('hidden');
            agendaCard.classList.add('hidden'); loggedUserBar.classList.add('hidden');
            banner.classList.add('hidden'); chooseBox.classList.add('hidden');
            document.getElementById('headerStatusDot').textContent = "LOCKED • بوابة الدخول";
            document.getElementById('headerMainTitle').textContent = "📷 مفكرة معهد الجنوب";
            document.getElementById('headerSubTitle').textContent = "يرجى تسجيل الدخول للانتقال إلى صفحتك";
            return;
        }

        authBox.classList.add('hidden'); loggedUserBar.classList.remove('hidden'); agendaCard.classList.remove('hidden');

        if (currentUser.role === 'admin') {
            adminPanel.classList.remove('hidden'); teacherStudentsPanel.classList.add('hidden');
            staffPublishPanel.classList.remove('hidden'); agendaCard.classList.remove('student-card');
            banner.classList.add('hidden'); chooseBox.classList.add('hidden'); filterClassEl.classList.remove('hidden');
            document.getElementById('headerStatusDot').textContent = "ADMIN MODE";
            document.getElementById('headerMainTitle').textContent = "👑 لوحة إدارة معهد الجنوب";
            document.getElementById('headerRoleBadge').textContent = `👑 ${currentUser.full_name}`;
            document.getElementById('adminDisplayName').textContent = currentUser.full_name;
            document.getElementById('staffDisplayName').textContent = currentUser.full_name;
            document.getElementById('adminNewName').value = currentUser.full_name;
            document.getElementById('adminNewUser').value = currentUser.username;
            loadUsersList(); loadTasks();
        } else if (currentUser.role === 'teacher') {
            adminPanel.classList.add('hidden'); teacherStudentsPanel.classList.remove('hidden');
            staffPublishPanel.classList.remove('hidden'); agendaCard.classList.remove('student-card');
            banner.classList.add('hidden'); chooseBox.classList.add('hidden'); filterClassEl.classList.remove('hidden');
            document.getElementById('headerStatusDot').textContent = "TEACHER MODE";
            document.getElementById('headerMainTitle').textContent = "👨‍🏫 بوابة الأساتذة";
            document.getElementById('headerRoleBadge').textContent = `👨‍🏫 ${currentUser.full_name}`;
            document.getElementById('staffDisplayName').textContent = currentUser.full_name;
            loadUsersList(); loadTasks();
        } else {
            adminPanel.classList.add('hidden'); teacherStudentsPanel.classList.add('hidden');
            staffPublishPanel.classList.add('hidden'); agendaCard.classList.add('student-card');
            filterClassEl.classList.add('hidden');
            document.getElementById('headerMainTitle').textContent = "🎓 مفكرة التلميذ";
            if (currentUser.class_level) {
                chooseBox.classList.add('hidden'); banner.classList.remove('hidden');
                document.getElementById('studentClassBadgeText').textContent = currentUser.class_level;
                document.getElementById('headerRoleBadge').textContent = `🎓 ${currentUser.full_name} (${currentUser.class_level})`;
                document.getElementById('filtersRow').classList.remove('hidden');
                loadTasks();
            } else {
                banner.classList.add('hidden'); chooseBox.classList.remove('hidden');
                document.getElementById('filtersRow').classList.add('hidden');
                document.getElementById('headerRoleBadge').textContent = `🎓 ${currentUser.full_name}`;
            }
        }
    }

    window.confirmStudentOwnClass = async function() {
        const cls = document.getElementById('studentFirstClassSelect').value;
        const fd = new FormData(); fd.append('action', 'set_student_class'); fd.append('class_level', cls);
        const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json();
        if (data.status === 'success') { currentUser.class_level = data.class_level; routeUserByRole(); }
    };

    window.updateStudentClassByStaff = async function(userId, newClass) {
        const fd = new FormData(); fd.append('action', 'set_student_class'); fd.append('user_id', userId); fd.append('class_level', newClass);
        const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json();
        if (data.status === 'success') loadUsersList();
    };

    async function handleQuickStudentAdd(formEl, resultBoxId) {
        const fd = new FormData(formEl); fd.append('action', 'quick_add_students');
        const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json();
        if (data.status === 'success') {
            formEl.reset();
            const resBox = document.getElementById(resultBoxId);
            resBox.classList.remove('hidden');
            const siteUrl = window.location.origin + window.location.pathname;
            resBox.innerHTML = `<div style="font-weight:800; color:#065f46; margin-bottom:0.5rem;">✅ ${data.message}</div>` +
                data.created.map(st => {
                    const wa = encodeURIComponent(`🎓 *مفكرة معهد الجنوب*\nمرحباً *${st.full_name}*\n🔗 ${siteUrl}\n👤 اليوزر: ${st.username}\n🔑 الباسورد: ${st.password}`);
                    return `<div class="cred-item"><div><strong>🎓 ${st.full_name}</strong><br>اليوزر: <span class="cred-code">${st.username}</span> | الباسورد: <span class="cred-code">${st.password}</span></div><a href="https://wa.me/?text=${wa}" target="_blank" class="btn-copy-wa">📲 واتساب</a></div>`;
                }).join('');
            loadUsersList();
        } else alert(data.message);
    }

    document.getElementById('quickStudentFormAdmin').addEventListener('submit', e => { e.preventDefault(); handleQuickStudentAdd(e.target, 'generatedStudentsResultAdmin'); });
    document.getElementById('quickStudentFormTeacher').addEventListener('submit', e => { e.preventDefault(); handleQuickStudentAdd(e.target, 'generatedStudentsResultTeacher'); });

    document.getElementById('tabLogin').addEventListener('click', () => {
        document.getElementById('tabLogin').classList.add('active'); document.getElementById('tabRegister').classList.remove('active');
        document.getElementById('loginForm').classList.remove('hidden'); document.getElementById('registerForm').classList.add('hidden');
    });
    document.getElementById('tabRegister').addEventListener('click', () => {
        document.getElementById('tabRegister').classList.add('active'); document.getElementById('tabLogin').classList.remove('active');
        document.getElementById('registerForm').classList.remove('hidden'); document.getElementById('loginForm').classList.add('hidden');
    });

    document.getElementById('loginForm').addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target); fd.append('action', 'login');
        const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json();
        if (data.status === 'success') { currentUser = data.user; e.target.reset(); routeUserByRole(); }
        else alert(data.message);
    });

    document.getElementById('registerForm').addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target); fd.append('action', 'register_teacher');
        const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json();
        alert(data.message);
        if (data.status === 'pending_approval') { e.target.reset(); document.getElementById('tabLogin').click(); }
    });

    document.getElementById('btnGlobalLogout').addEventListener('click', async () => {
        await fetch('api.php?action=logout', { credentials: 'same-origin' });
        currentUser = null; tasksData = []; routeUserByRole();
    });

    async function loadUsersList() {
        const res = await fetch('api.php?action=get_users', { credentials: 'same-origin' });
        const data = await res.json();
        const siteUrl = window.location.origin + window.location.pathname;
        const renderRow = u => {
            const wa = u.plain_pass ? encodeURIComponent(`🎓 *مفكرة معهد الجنوب*\nمرحباً *${u.full_name}*\n🔗 ${siteUrl}\n👤 اليوزر: ${u.username}\n🔑 الباسورد: ${u.plain_pass}`) : '';
            const clsSel = u.role === 'student' ? `<select class="inline-class-select" onchange="updateStudentClassByStaff(${u.id}, this.value)"><option value="none">بدون صف</option>${filtersData.classes.map(c => `<option value="${c.filter_value}" ${u.class_level === c.filter_value ? 'selected' : ''}>${c.filter_value}</option>`).join('')}</select>` : '';
            return `<div class="teacher-row ${u.status}"><div><strong>${u.full_name}</strong><div style="margin-top:0.25rem; display:flex; gap:0.4rem; flex-wrap:wrap;"><span class="status-pill pill-role">${u.role === 'teacher' ? '👨‍🏫 أستاذ' : '🎓 تلميذ'}</span><span style="font-size:0.85rem;">اليوزر: <span class="cred-code">${u.username}</span>${u.plain_pass ? ` | الباسورد: <span class="cred-code">${u.plain_pass}</span>` : ''}</span></div></div><div class="admin-actions">${clsSel}${wa ? `<a href="https://wa.me/?text=${wa}" target="_blank" class="btn-copy-wa">📲 واتساب</a>` : ''}${u.status === 'pending' && currentUser.role === 'admin' ? `<button class="btn-sm btn-approve" onclick="approveUser(${u.id})">✔️ موافقة</button>` : ''}<button class="btn-sm btn-reject" onclick="deleteUser(${u.id}, '${u.full_name}')">🗑️ حذف</button></div></div>`;
        };
        const targetId = currentUser.role === 'admin' ? 'usersManagementList' : 'teacherStudentsList';
        document.getElementById(targetId).innerHTML = (data.status === 'success' && data.users.length) ? data.users.map(renderRow).join('') : '<div class="status-msg">لا يوجد حسابات بعد.</div>';
    }

    window.approveUser = async id => { const fd = new FormData(); fd.append('action', 'approve_user'); fd.append('user_id', id); const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' }); alert((await res.json()).message); loadUsersList(); };
    window.deleteUser = async (id, name) => { if (!confirm(`حذف (${name})؟`)) return; const fd = new FormData(); fd.append('action', 'delete_user'); fd.append('user_id', id); const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' }); alert((await res.json()).message); loadUsersList(); loadTasks(); };

    document.getElementById('adminSettingsForm').addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target); fd.append('action', 'update_admin_credentials');
        const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json(); alert(data.message);
        if (data.status === 'success') checkSession();
    });

    document.getElementById('taskForm').addEventListener('submit', async e => {
        e.preventDefault();
        const btn = document.getElementById('btnPublish'); btn.disabled = true; btn.textContent = "⏳ جاري النشر...";
        const fd = new FormData(e.target); fd.append('action', 'add_task');
        try {
            const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
            const data = await res.json(); alert(data.message);
            if (data.status === 'success') { e.target.reset(); await loadDynamicFilters(); loadTasks(); }
        } catch (err) { alert("حدث خطأ."); }
        finally { btn.disabled = false; btn.textContent = "📸 حفظ ونشر"; }
    });

    async function loadTasks() {
        const list = document.getElementById('taskList');
        list.innerHTML = '<div class="status-msg">جاري التحميل...</div>';
        try {
            const res = await fetch('api.php?action=get_tasks', { credentials: 'same-origin' });
            const data = await res.json();
            if (data.status === 'success') { tasksData = data.tasks; renderTasks(); }
            else list.innerHTML = '';
        } catch (err) { list.innerHTML = '<div class="status-msg">خطأ في الاتصال.</div>'; }
    }

    ['filterClass', 'filterType', 'filterDate'].forEach(id => document.getElementById(id).addEventListener('change', renderTasks));
    document.getElementById('filterSubject').addEventListener('input', renderTasks);

    window.toggleComplete = id => {
        const s = String(id);
        completedIds = completedIds.includes(s) ? completedIds.filter(x => x !== s) : [...completedIds, s];
        localStorage.setItem('instituteCompletedTasks', JSON.stringify(completedIds));
        renderTasks();
    };

    window.deleteTask = async id => {
        if (!confirm("حذف هذا الواجب؟")) return;
        const fd = new FormData(); fd.append('action', 'delete_task'); fd.append('task_id', id);
        const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        if ((await res.json()).status === 'success') loadTasks();
    };

    function renderTasks() {
        if (!currentUser) return;
        const list = document.getElementById('taskList');
        const isStudent = currentUser.role === 'student';
        const fClass = isStudent ? currentUser.class_level : document.getElementById('filterClass').value;
        const fType = document.getElementById('filterType').value;
        const fSub = document.getElementById('filterSubject').value.trim().toLowerCase();
        const fDate = document.getElementById('filterDate').value;

        const filtered = tasksData.filter(t => (fClass === 'all' || t.class_level === fClass) && (fType === 'all' || t.task_type === fType) && (!fSub || t.subject_name.toLowerCase().includes(fSub)) && (!fDate || t.due_date === fDate));
        if (!filtered.length) { list.innerHTML = '<div class="status-msg">لا توجد واجبات حالياً 📭</div>'; return; }

        const isStaff = currentUser.role === 'admin' || currentUser.role === 'teacher';
        const siteBaseUrl = window.location.origin + window.location.pathname.replace('index.php', '');

        list.innerHTML = filtered.map(task => {
            const isDone = completedIds.includes(String(task.id));
            const fullFileUrl = task.file_path ? (siteBaseUrl + task.file_path) : '';
            const hasImg = task.file_path && /\.(jpg|jpeg|png|webp|gif)$/i.test(task.file_path);
            const waText = encodeURIComponent(`📷 *مفكرة معهد الجنوب - ${task.task_type}*\n🎓 الصف: ${task.class_level}\n📚 المادة: ${task.subject_name}\n📅 الموعد: ${task.due_date}\n📝 ${task.description}`);
            return `<div class="task-item ${isDone && !isStaff ? 'completed' : ''}"><div class="task-content"><div class="polaroid-stamp">📷 مفكرة معهد الجنوب</div><div class="task-header"><span class="badge badge-type">${task.task_type}</span><span class="badge badge-grade">${task.class_level}</span><span class="task-title">${task.subject_name}</span></div><p class="task-desc">${task.description}</p><div class="attachments-box">${task.file_path ? (hasImg ? `<a href="${task.file_path}" target="_blank" class="polaroid-frame"><img src="${task.file_path}"><div class="polaroid-caption">📷 اضغط للتكبير</div></a>` : `<a href="${task.file_path}" target="_blank" class="attachment-link attachment-file">📄 ${task.file_name || 'مرفق'}</a>`) : ''}${task.attachment_url ? `<a href="${task.attachment_url}" target="_blank" class="attachment-link">🔗 رابط خارجي</a>` : ''}</div><div class="task-meta"><span>📅 ${task.due_date}</span><span>👨‍🏫 ${task.teacher_name}</span></div></div><div class="task-actions">${!isStaff ? `<button class="btn-action btn-check ${isDone ? 'done' : ''}" onclick="toggleComplete(${task.id})">${isDone ? '✔️ تم' : '⬜ منجز'}</button>` : ''}<a href="https://wa.me/?text=${waText}" target="_blank" class="btn-action btn-wa">📲 واتساب</a>${isStaff ? `<button class="btn-action btn-delete" onclick="deleteTask(${task.id})">🗑️ حذف</button>` : ''}</div></div>`;
        }).join('');
    }

    checkSession();
</script>
</body>
</html>
