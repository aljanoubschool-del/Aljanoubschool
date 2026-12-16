<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المفكرة الإلكترونية - معهد الجنوب</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap');

        :root {
            --cam-body: #18181b;
            --cam-gold: #d97706;
            --cam-gold-light: #fbbf24;
            --cam-red: #ef4444;
            --paper-bg: #fffdf7;
            --primary: #1e3a8a;
            --primary-light: #2563eb;
            --admin-color: #7c3aed;
            --secondary: #10b981;
            --whatsapp: #25D366;
            --text: #1e293b;
            --text-light: #64748b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Cairo', sans-serif;
        }

        body {
            background-color: #e2e8f0;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 20px 20px;
            color: var(--text);
            line-height: 1.6;
        }

        .camera-wrapper {
            max-width: 960px;
            margin: 1.5rem auto 1rem;
            padding: 0 1rem;
        }

        .camera-top-buttons {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding: 0 2.2rem;
        }

        .shutter-btn {
            width: 58px;
            height: 14px;
            background: linear-gradient(180deg, #f59e0b, #b45309);
            border-radius: 6px 6px 0 0;
            border: 2px solid #78350f;
            border-bottom: none;
            box-shadow: 0 -2px 6px rgba(245, 158, 11, 0.4);
        }

        .viewfinder-bump {
            width: 150px;
            height: 22px;
            background: linear-gradient(180deg, #3f3f46, #18181b);
            border-radius: 12px 12px 0 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-top: 2px solid #52525b;
        }

        .flash-glass {
            width: 34px;
            height: 11px;
            background: linear-gradient(90deg, #e0f2fe, #bae6fd, #ffffff);
            border-radius: 3px;
            box-shadow: 0 0 8px rgba(186, 230, 253, 0.8);
        }

        .mode-dial {
            width: 44px;
            height: 14px;
            background: repeating-linear-gradient(90deg, #52525b, #52525b 3px, #27272a 3px, #27272a 6px);
            border-radius: 4px 4px 0 0;
        }

        .camera-body {
            background: linear-gradient(145deg, #1f1f23 0%, #111113 100%);
            border-radius: 22px;
            padding: 1.5rem;
            color: white;
            box-shadow: 0 18px 35px rgba(0, 0, 0, 0.35), inset 0 2px 3px rgba(255, 255, 255, 0.15);
            border: 3px solid #3f3f46;
            position: relative;
            overflow: hidden;
        }

        .camera-body::before {
            content: "";
            position: absolute;
            inset: 10px;
            border: 1px dashed rgba(251, 191, 36, 0.25);
            border-radius: 15px;
            pointer-events: none;
        }

        .camera-layout {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
            flex-wrap: wrap;
            position: relative;
            z-index: 2;
        }

        .camera-lens-outer {
            width: 170px;
            height: 170px;
            border-radius: 50%;
            background: conic-gradient(from 45deg, #27272a, #52525b, #18181b, #3f3f46, #27272a);
            padding: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.7), inset 0 0 8px rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            flex-shrink: 0;
        }

        .camera-lens-ring {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 3px solid var(--cam-gold);
            background: radial-gradient(circle at 30% 30%, #1e3a8a 0%, #0f172a 60%, #020617 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0.6rem;
            position: relative;
            box-shadow: inset 0 0 20px rgba(37, 99, 235, 0.6);
        }

        .camera-lens-ring::after {
            content: "";
            position: absolute;
            top: 16px;
            right: 24px;
            width: 32px;
            height: 14px;
            background: rgba(255, 255, 255, 0.22);
            border-radius: 50%;
            transform: rotate(-35deg);
        }

        .lens-badge {
            font-size: 0.65rem;
            color: var(--cam-gold-light);
            font-weight: 700;
        }

        .lens-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: #ffffff;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.9);
            line-height: 1.25;
            margin: 2px 0;
        }

        .lens-sub {
            font-size: 0.68rem;
            color: #93c5fd;
            font-weight: 600;
        }

        .camera-screen {
            flex: 1;
            min-width: 260px;
            background: #090d16;
            border: 3px solid #3f3f46;
            border-radius: 14px;
            padding: 1.2rem 1.4rem;
            box-shadow: inset 0 0 18px rgba(0, 0, 0, 0.9);
        }

        .rec-indicator {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.78rem;
            color: #94a3b8;
            margin-bottom: 0.5rem;
            border-bottom: 1px solid #1e293b;
            padding-bottom: 0.35rem;
        }

        .rec-dot {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #f87171;
            font-weight: 700;
        }

        .rec-dot::before {
            content: "";
            width: 9px;
            height: 9px;
            background: #ef4444;
            border-radius: 50%;
            box-shadow: 0 0 8px #ef4444;
            animation: blink 1.4s infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.25; }
        }

        .camera-screen h1 {
            font-size: 1.45rem;
            color: var(--cam-gold-light);
            margin-bottom: 0.25rem;
        }

        .camera-screen p {
            font-size: 0.92rem;
            color: #cbd5e1;
        }

        .user-status-bar {
            margin-top: 0.85rem;
            padding-top: 0.65rem;
            border-top: 1px solid #1e293b;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .role-pill-header {
            background: rgba(251, 191, 36, 0.15);
            border: 1px solid var(--cam-gold);
            color: var(--cam-gold-light);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .container {
            max-width: 960px;
            margin: 0 auto 3rem;
            padding: 0 1rem;
        }

        .notebook-card {
            background-color: var(--paper-bg);
            background-image: repeating-linear-gradient(
                to bottom,
                transparent 0px,
                transparent 31px,
                rgba(148, 163, 184, 0.18) 32px
            );
            border-radius: 14px;
            padding: 1.6rem;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 1.6rem;
            border: 1px solid #cbd5e1;
            border-right: 10px solid var(--cam-body);
        }

        .notebook-watermark {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.78rem;
            color: #94a3b8;
            font-weight: 700;
            margin-bottom: 0.6rem;
            padding-bottom: 0.3rem;
            border-bottom: 1px dashed #cbd5e1;
        }

        .notebook-card.admin-card { border-right-color: var(--admin-color); }
        .notebook-card.student-card { border-right-color: var(--secondary); }

        .notebook-card h2 {
            color: var(--primary);
            margin-bottom: 1rem;
            font-size: 1.2rem;
            border-bottom: 2px solid var(--cam-gold);
            padding-bottom: 0.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: 700;
            margin-bottom: 0.3rem;
            font-size: 0.9rem;
            color: #1e293b;
        }

        input, select, textarea {
            padding: 0.7rem;
            border: 1px solid #94a3b8;
            border-radius: 8px;
            font-size: 0.95rem;
            outline: none;
            background: rgba(255, 255, 255, 0.95);
            width: 100%;
        }

        .input-with-add {
            display: flex;
            gap: 0.4rem;
            align-items: center;
        }

        .btn-plus {
            background: var(--cam-body);
            color: var(--cam-gold-light);
            border: 1px solid var(--cam-gold);
            border-radius: 8px;
            padding: 0.65rem 0.85rem;
            font-size: 0.92rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-plus:hover {
            background: var(--cam-gold);
            color: white;
        }

        input[type="file"] {
            padding: 0.55rem;
            background: #f8fafc;
            border: 1px dashed #64748b;
            cursor: pointer;
        }

        .btn-submit {
            background: var(--secondary);
            color: white;
            border: none;
            padding: 0.85rem 1.5rem;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
        }

        .btn-admin {
            background: var(--admin-color);
            color: white;
        }

        .btn-logout {
            background: #fee2e2;
            color: var(--cam-red);
            border: none;
            padding: 0.4rem 0.9rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
        }

        .auth-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.2rem;
        }

        .auth-tab {
            flex: 1;
            padding: 0.7rem;
            background: #e2e8f0;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            color: var(--text);
        }

        .auth-tab.active {
            background: var(--cam-body);
            color: var(--cam-gold-light);
        }

        .quick-student-box {
            background: #ffffff;
            border: 2px solid #cbd5e1;
            border-right: 6px solid var(--secondary);
            border-radius: 10px;
            padding: 1.1rem;
            margin-bottom: 1.3rem;
        }

        .quick-student-box h3 {
            color: #065f46;
            font-size: 1.05rem;
            margin-bottom: 0.5rem;
        }

        .generated-credentials-box {
            background: #ecfdf5;
            border: 1px solid #6ee7b7;
            border-radius: 8px;
            padding: 0.9rem;
            margin-top: 0.8rem;
        }

        .cred-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            padding: 0.6rem 0.8rem;
            border-radius: 6px;
            border: 1px solid #a7f3d0;
            margin-bottom: 0.45rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .cred-code {
            font-family: monospace;
            font-size: 0.95rem;
            background: #f1f5f9;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            color: #0f172a;
            font-weight: 700;
        }

        .btn-copy-wa {
            background: var(--whatsapp);
            color: white;
            border: none;
            padding: 0.35rem 0.7rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .teacher-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.85rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            margin-bottom: 0.55rem;
            flex-wrap: wrap;
            gap: 0.8rem;
            background: #ffffff;
        }

        .teacher-row.pending {
            border-right: 4px solid var(--cam-gold);
            background: #fffbeb;
        }

        .teacher-row.approved {
            border-right: 4px solid var(--secondary);
        }

        .status-pill {
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .pill-pending { background: #fef3c7; color: #b45309; }
        .pill-approved { background: #d1fae5; color: #065f46; }
        .pill-role { background: #e0e7ff; color: #1e40af; }
        .pill-class { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }

        .admin-actions {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .inline-class-select {
            padding: 0.3rem 0.5rem;
            font-size: 0.8rem;
            border-radius: 6px;
            border: 1px solid #94a3b8;
            width: auto;
        }

        .btn-sm {
            border: none;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-approve { background: var(--secondary); color: white; }
        .btn-reject { background: #fee2e2; color: var(--cam-red); }

        .filter-tags-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            margin-top: 0.6rem;
        }

        .filter-chip {
            background: #e2e8f0;
            color: var(--text);
            padding: 0.25rem 0.7rem;
            border-radius: 20px;
            font-size: 0.82rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-weight: 600;
        }

        .filter-chip button {
            background: none;
            border: none;
            color: var(--cam-red);
            font-weight: 700;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
            gap: 0.8rem;
            margin-bottom: 1.5rem;
        }

        .student-class-banner {
            background: #ecfdf5;
            border: 2px solid #6ee7b7;
            border-radius: 10px;
            padding: 1rem 1.2rem;
            margin-bottom: 1.2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.8rem;
        }

        .student-choose-class-box {
            background: #fffbeb;
            border: 2px solid var(--cam-gold);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 1.2rem;
        }

        .task-list {
            display: flex;
            flex-direction: column;
            gap: 1.1rem;
        }

        .task-item {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-right: 6px solid var(--primary-light);
            border-radius: 10px;
            padding: 1.1rem 1.2rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .task-content {
            flex: 1;
            min-width: 240px;
        }

        .task-item.type-exam { border-right-color: var(--cam-red); }
        .task-item.type-note { border-right-color: var(--cam-gold); }
        .task-item.completed { opacity: 0.6; background: #f8fafc; }
        .task-item.completed .task-title { text-decoration: line-through; }

        .polaroid-stamp {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 800;
            color: var(--cam-gold);
            background: var(--cam-body);
            padding: 0.15rem 0.6rem;
            border-radius: 4px;
            margin-bottom: 0.45rem;
        }

        .task-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 0.4rem;
        }

        .badge {
            padding: 0.2rem 0.65rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            color: white;
        }

        .badge-type { background: var(--primary-light); }
        .badge-exam { background: var(--cam-red); }
        .badge-note { background: var(--cam-gold); }
        .badge-grade { background: #334155; }

        .task-title {
            font-weight: 800;
            font-size: 1.12rem;
            color: var(--primary);
        }

        .task-desc {
            color: var(--text);
            font-size: 0.95rem;
            margin-bottom: 0.7rem;
            white-space: pre-line;
            background: #fffdf7;
            padding: 0.6rem 0.8rem;
            border-radius: 6px;
            border-right: 3px solid #cbd5e1;
        }

        .attachments-box {
            display: flex;
            gap: 0.6rem;
            flex-wrap: wrap;
            margin-bottom: 0.7rem;
        }

        .polaroid-frame {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            border-bottom-width: 18px;
            border-radius: 6px;
            padding: 6px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            max-width: 220px;
            text-align: center;
        }

        .polaroid-frame img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 4px;
            display: block;
        }

        .polaroid-caption {
            font-size: 0.72rem;
            font-weight: 800;
            color: var(--cam-body);
            margin-top: 4px;
        }

        .attachment-link {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            background: #eff6ff;
            color: var(--primary-light);
            border: 1px solid #bfdbfe;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 700;
        }

        .attachment-file {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .task-meta {
            font-size: 0.85rem;
            color: var(--text-light);
            display: flex;
            gap: 1.2rem;
            flex-wrap: wrap;
        }

        .task-actions {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            min-width: 125px;
        }

        .btn-action {
            border: none;
            padding: 0.5rem 0.8rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.82rem;
            text-align: center;
            text-decoration: none;
            display: block;
        }

        .btn-check { background: #e2e8f0; color: var(--text); }
        .btn-check.done { background: var(--secondary); color: white; }
        .btn-wa { background: var(--whatsapp); color: white; }
        .btn-delete { background: #fee2e2; color: var(--cam-red); }

        .hidden { display: none !important; }
        .status-msg { text-align: center; padding: 2rem; color: var(--text-light); }
        .hint { font-size: 0.78rem; color: var(--text-light); margin-top: 0.25rem; }
        .alert-info { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; padding: 0.8rem; border-radius: 8px; font-size: 0.88rem; margin-bottom: 1rem; }

        @media (max-width: 600px) {
            .camera-lens-outer {
                width: 145px;
                height: 145px;
            }
            .lens-title {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

<div class="camera-wrapper">
    <div class="camera-top-buttons">
        <div class="shutter-btn"></div>
        <div class="viewfinder-bump">
            <div class="flash-glass"></div>
        </div>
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
        <div class="notebook-watermark">
            <span>🔐 بوابة معهد الجنوب</span>
            <span>تسجيل الدخول الموحد</span>
        </div>
        <h2>🔑 تسجيل الدخول إلى مفكرة معهد الجنوب</h2>
        <div class="auth-tabs">
            <button class="auth-tab active" id="tabLogin">تسجيل الدخول (Log In)</button>
            <button class="auth-tab" id="tabRegister">طلب حساب أستاذ جديد</button>
        </div>

        <form id="loginForm">
            <div class="alert-info">
                💡 أدخل اسم المستخدم وكلمة المرور؛ وسيقوم النظام بتوجيهك تلقائياً إلى <strong>صفحة التلميذ</strong> أو <strong>لوحة الإدارة والأساتذة</strong> حسب حسابك.
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label>اسم المستخدم</label>
                    <input type="text" name="username" placeholder="أدخل اسم المستخدم" required>
                </div>
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn-submit">تسجيل الدخول</button>
        </form>

        <form id="registerForm" class="hidden">
            <div class="alert-info">
                ℹ️ حسابات التلاميذ يتم إنشاؤها وتوليد يوزراتها تلقائياً من داخل لوحة الإدارة أو الأساتذة. هذا النموذج مخصص لطلبات <strong>الأساتذة الجدد</strong>.
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label>الاسم الكامل للأستاذ</label>
                    <input type="text" name="full_name" placeholder="مثال: أ. علي ناصر" required>
                </div>
                <div class="form-group">
                    <label>اسم المستخدم (للدخول)</label>
                    <input type="text" name="username" placeholder="اختر اسم مستخدم" required>
                </div>
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" name="password" placeholder="اختر كلمة مرور" required>
                </div>
            </div>
            <button type="submit" class="btn-submit">إرسال طلب حساب أستاذ للمدير</button>
        </form>
    </div>

    <div id="adminPanel" class="notebook-card admin-card hidden">
        <div class="notebook-watermark">
            <span>👑 الإدارة العامة</span>
            <span>معهد الجنوب</span>
        </div>
        <h2>👑 لوحة إشراف المدير (<strong id="adminDisplayName"></strong>)</h2>

        <div class="quick-student-box">
            <h3>🎓 إضافة اسم طالب وتوليد يوزر تلقائياً</h3>
            <p class="hint" style="margin-bottom: 0.6rem;">اكتب اسم الطالب (أو الصق قائمة أسماء، كل اسم في سطر) بدون تحديد فئة أو مع اختيار صف، وسيقوم النظام فوراً بتوليد <strong>يوزر + كلمة مرور</strong> لكل طالب.</p>
            <form id="quickStudentFormAdmin">
                <div class="form-group" style="margin-bottom: 0.7rem;">
                    <label>الصف الدراسي للتلاميذ (اختياري - أو يختاره التلميذ عند أول دخول)</label>
                    <select name="class_level" id="adminQuickStudentClass">
                        <option value="none">— بدون تحديد فئة الآن (يختار التلميذ صفه عند الدخول) —</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 0.7rem;">
                    <label>اسم الطالب (أو عدة أسماء كل اسم بسطر)</label>
                    <textarea name="student_names" rows="2" placeholder="مثال:
محمد علي
سارة حسن
علي ناصر" required></textarea>
                </div>
                <button type="submit" class="btn-submit">⚡ إنشاء وتوليد يوزر الطالب تلقائياً</button>
            </form>
            <div id="generatedStudentsResultAdmin" class="generated-credentials-box hidden"></div>
        </div>

        <h3 style="font-size: 1.05rem; margin-bottom: 0.8rem; color: var(--admin-color);">👥 قائمة الحسابات المولّدة (التلاميذ والأساتذة)</h3>
        <div id="usersManagementList" style="margin-bottom: 1.2rem;">
            <div class="status-msg">جاري تحميل قائمة الحسابات...</div>
        </div>

        <details style="background: #ffffff; padding: 1rem; border-radius: 8px; border: 1px solid #cbd5e1; margin-bottom: 0.8rem;">
            <summary style="cursor: pointer; font-weight: 700; color: var(--primary);">🏷️ إدارة الفلاتر المخصصة (الصفوف والتصنيفات)</summary>
            <div style="margin-top: 0.8rem;">
                <p style="font-size: 0.85rem; font-weight: 700;">الصفوف المتاحة:</p>
                <div id="adminClassChips" class="filter-tags-wrap"></div>
                <p style="font-size: 0.85rem; font-weight: 700; margin-top: 0.8rem;">التصنيفات المتاحة:</p>
                <div id="adminTypeChips" class="filter-tags-wrap"></div>
            </div>
        </details>

        <details style="background: #ffffff; padding: 1rem; border-radius: 8px; border: 1px solid #cbd5e1;">
            <summary style="cursor: pointer; font-weight: 700; color: var(--primary);">⚙️ تغيير اسم المستخدم أو كلمة مرور المدير</summary>
            <form id="adminSettingsForm" style="margin-top: 1rem;">
                <div class="form-grid">
                    <div class="form-group">
                        <label>الاسم الظاهر</label>
                        <input type="text" name="full_name" id="adminNewName" required>
                    </div>
                    <div class="form-group">
                        <label>اسم المستخدم الجديد</label>
                        <input type="text" name="username" id="adminNewUser" required>
                    </div>
                    <div class="form-group">
                        <label>كلمة مرور جديدة (اتركها فارغة لعدم التغيير)</label>
                        <input type="password" name="password" placeholder="كلمة مرور جديدة">
                    </div>
                </div>
                <button type="submit" class="btn-submit btn-admin">حفظ إعدادات المدير</button>
            </form>
        </details>
    </div>

    <div id="teacherStudentsPanel" class="notebook-card hidden">
        <div class="notebook-watermark">
            <span>🎓 تسجيل التلاميذ</span>
            <span>توليد يوزر تلقائي</span>
        </div>
        <h2>🎓 إضافة أسماء طلاب (توليد يوزر تلقائياً)</h2>
        <div class="quick-student-box" style="margin-bottom: 0.8rem;">
            <p class="hint" style="margin-bottom: 0.6rem;">اكتب اسم الطالب (أو عدة أسماء كل اسم بسطر) بدون تحديد فئة أو مع اختيار صف، وسيتم توليد يوزر وكلمة مرور تلقائياً فوراً.</p>
            <form id="quickStudentFormTeacher">
                <div class="form-group" style="margin-bottom: 0.7rem;">
                    <label>الصف الدراسي (اختياري)</label>
                    <select name="class_level" id="teacherQuickStudentClass">
                        <option value="none">— بدون تحديد فئة الآن (يختار التلميذ صفه عند الدخول) —</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 0.7rem;">
                    <label>اسم الطالب</label>
                    <textarea name="student_names" rows="2" placeholder="اكتب اسم الطالب هنا..." required></textarea>
                </div>
                <button type="submit" class="btn-submit">⚡ إنشاء وتوليد يوزر الطالب تلقائياً</button>
            </form>
            <div id="generatedStudentsResultTeacher" class="generated-credentials-box hidden"></div>
        </div>
        <details style="background: #ffffff; padding: 0.9rem; border-radius: 8px; border: 1px solid #cbd5e1;">
            <summary style="cursor: pointer; font-weight: 700; color: var(--primary);">📋 عرض قائمة يوزرات التلاميذ وصفوفهم</summary>
            <div id="teacherStudentsList" style="margin-top: 0.8rem;"></div>
        </details>
    </div>

    <div id="staffPublishPanel" class="notebook-card hidden">
        <div class="notebook-watermark">
            <span>📷 مفكرة معهد الجنوب</span>
            <span>إضافة لقطة / واجب جديد</span>
        </div>
        <h2>📸 نشر درس أو واجب جديد (<strong id="staffDisplayName"></strong>)</h2>
        <form id="taskForm" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group">
                    <label>الصف / المستوى (يظهر لتلاميذ هذا الصف فقط)</label>
                    <div class="input-with-add">
                        <select name="class_level" id="teacherClassSelect" required></select>
                        <button type="button" class="btn-plus" onclick="addCustomFilter('class_level')" title="إضافة صف جديد">+ صف</button>
                    </div>
                </div>
                <div class="form-group">
                    <label>اسم المادة</label>
                    <input type="text" name="subject_name" list="suggestedSubjects" placeholder="اكتب اسم المادة..." required>
                    <datalist id="suggestedSubjects">
                        <option value="محاسبة عامة">
                        <option value="معلوماتية">
                        <option value="رياضيات مالية">
                        <option value="إدارة أعمال">
                        <option value="تسويق">
                        <option value="لغة عربية">
                        <option value="لغة فرنسية">
                        <option value="لغة إنجليزية">
                        <option value="قانون وتنظيم">
                    </datalist>
                </div>
                <div class="form-group">
                    <label>نوع المهمة / التصنيف</label>
                    <div class="input-with-add">
                        <select name="task_type" id="teacherTypeSelect" required></select>
                        <button type="button" class="btn-plus" onclick="addCustomFilter('task_type')" title="إضافة نوع جديد">+ نوع</button>
                    </div>
                </div>
                <div class="form-group">
                    <label>تاريخ التسليم / الموعد</label>
                    <input type="date" name="due_date" required>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>📸 التقاط/رفع صورة أو ملف (PDF، صورة، Word)</label>
                    <input type="file" name="task_file" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.zip">
                    <span class="hint">الصور المرفوعة تظهر داخل إطار بولارويد يحمل اسم معهد الجنوب</span>
                </div>
                <div class="form-group">
                    <label>🔗 أو رابط خارجي (Drive / YouTube - اختياري)</label>
                    <input type="url" name="attachment_url" placeholder="https://drive.google.com/...">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label>تفاصيل الواجب أو المطلوب دراسته</label>
                <textarea name="description" rows="3" placeholder="اكتب تفاصيل التمارين أو الدروس المطلوبة..." required></textarea>
            </div>
            <button type="submit" class="btn-submit" id="btnPublish">📸 حفظ ونشر في مفكرة معهد الجنوب</button>
        </form>
    </div>

    <div id="agendaCard" class="notebook-card hidden">
        <div class="notebook-watermark">
            <span>📷 مفكرة معهد الجنوب</span>
            <span id="agendaCardSub">سجل الدروس والواجبات</span>
        </div>
        <h2 id="listHeading">📋 صفحات المفكرة</h2>

        <div id="studentLockedClassBanner" class="student-class-banner hidden">
            <div>
                <span style="font-size: 0.95rem; font-weight: 800; color: #065f46;">🎓 صفك المسجّل: <span id="studentClassBadgeText" style="background:#065f46; color:white; padding:0.15rem 0.65rem; border-radius:20px;"></span></span>
                <div style="font-size: 0.8rem; color: #047857; margin-top: 0.2rem;">تظهر لك هنا الدروس والواجبات الخاصة بصفك فقط.</div>
            </div>
        </div>

        <div id="studentChooseClassBox" class="student-choose-class-box hidden">
            <h3 style="color: #92400e; margin-bottom: 0.5rem;">🎓 مرحباً بك في مفكرة معهد الجنوب!</h3>
            <p style="font-size: 0.92rem; color: #78350f; margin-bottom: 1rem;">يرجى اختيار صفك الدراسي لمرة واحدة لتظهر لك دروس وواجبات صفك فقط:</p>
            <div style="max-width: 340px; margin: 0 auto; display: flex; gap: 0.5rem;">
                <select id="studentFirstClassSelect"></select>
                <button type="button" class="btn-submit" style="width: auto; padding: 0.65rem 1.2rem;" onclick="confirmStudentOwnClass()">✔️ تثبيت صفي</button>
            </div>
        </div>
        
        <div class="filters" id="filtersRow">
            <select id="filterClass">
                <option value="all">جميع الصفوف</option>
            </select>
            <select id="filterType">
                <option value="all">جميع التصنيفات</option>
            </select>
            <input type="text" id="filterSubject" placeholder="🔍 ابحث باسم المادة...">
            <input type="date" id="filterDate" title="تصفية حسب التاريخ">
        </div>

        <div id="taskList" class="task-list">
            <div class="status-msg">جاري التحميل...</div>
        </div>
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
        const res = await fetch('api.php?action=get_filters');
        const data = await res.json();
        if (data.status === 'success') {
            filtersData = data;
            populateFilterSelects(selectAfterAdd);
        }
    }

    function populateFilterSelects(selectAfterAdd = null) {
        const classOptionsHtml = filtersData.classes.map(c => `<option value="${c.filter_value}">${c.filter_value}</option>`).join('');

        const tClassSel = document.getElementById('teacherClassSelect');
        const prevTClass = tClassSel.value;
        tClassSel.innerHTML = classOptionsHtml;
        if (selectAfterAdd && selectAfterAdd.category === 'class_level') {
            tClassSel.value = selectAfterAdd.value;
        } else if (prevTClass) {
            tClassSel.value = prevTClass;
        }

        const optionalClassHtml = '<option value="none">— بدون تحديد فئة الآن (يختار التلميذ صفه عند الدخول) —</option>' + classOptionsHtml;
        document.getElementById('adminQuickStudentClass').innerHTML = optionalClassHtml;
        document.getElementById('teacherQuickStudentClass').innerHTML = optionalClassHtml;
        document.getElementById('studentFirstClassSelect').innerHTML = classOptionsHtml;

        const tTypeSel = document.getElementById('teacherTypeSelect');
        const prevTType = tTypeSel.value;
        tTypeSel.innerHTML = filtersData.types.map(t => `<option value="${t.filter_value}">${t.filter_value}</option>`).join('');
        if (selectAfterAdd && selectAfterAdd.category === 'task_type') {
            tTypeSel.value = selectAfterAdd.value;
        } else if (prevTType) {
            tTypeSel.value = prevTType;
        }

        const fClassSel = document.getElementById('filterClass');
        const prevFClass = fClassSel.value;
        fClassSel.innerHTML = '<option value="all">جميع الصفوف</option>' + classOptionsHtml;
        if (prevFClass) fClassSel.value = prevFClass;

        const fTypeSel = document.getElementById('filterType');
        const prevFType = fTypeSel.value;
        fTypeSel.innerHTML = '<option value="all">جميع التصنيفات</option>' +
            filtersData.types.map(t => `<option value="${t.filter_value}">${t.filter_value}</option>`).join('');
        if (prevFType) fTypeSel.value = prevFType;

        const adminClassChips = document.getElementById('adminClassChips');
        const adminTypeChips = document.getElementById('adminTypeChips');
        if (adminClassChips) {
            adminClassChips.innerHTML = filtersData.classes.map(c => `
                <span class="filter-chip">${c.filter_value} <button type="button" onclick="deleteFilter(${c.id}, '${c.filter_value}')" title="حذف">×</button></span>
            `).join('');
        }
        if (adminTypeChips) {
            adminTypeChips.innerHTML = filtersData.types.map(t => `
                <span class="filter-chip">${t.filter_value} <button type="button" onclick="deleteFilter(${t.id}, '${t.filter_value}')" title="حذف">×</button></span>
            `).join('');
        }
    }

    window.addCustomFilter = async function(category) {
        const promptTitle = category === 'class_level'
            ? "اكتب اسم الصف الجديد (مثال: BP أو BP1 أو TLE):"
            : "اكتب اسم التصنيف الجديد (مثال: مشروع عملي أو بحث أو تسميع):";
        const val = prompt(promptTitle);
        if (!val || !val.trim()) return;

        const formData = new FormData();
        formData.append('action', 'add_filter');
        formData.append('filter_category', category);
        formData.append('filter_value', val.trim());

        const res = await fetch('api.php', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.status === 'success') {
            alert(data.message);
            await loadDynamicFilters({ category: category, value: data.value });
        } else {
            alert(data.message);
        }
    };

    window.deleteFilter = async function(id, name) {
        if (!confirm(`هل تريد حذف الفلتر (${name}) من القائمة؟`)) return; const formData = new FormData(); formData.append('action', 'delete_filter'); formData.append('filter_id', id);  const res = await fetch('api.php', { method: 'POST', body: formData }); const data = await res.json(); if (data.status === 'success') { loadDynamicFilters(); } else { alert(data.message); } };  async function checkSession() { await loadDynamicFilters(); const res = await fetch('api.php?action=check_session'); const data = await res.json(); if (data.status === 'logged_in') { currentUser = data.user; } else { currentUser = null; } routeUserByRole(); }  function routeUserByRole() { const studentLockedClassBanner = document.getElementById('studentLockedClassBanner'); const studentChooseClassBox = document.getElementById('studentChooseClassBox'); const filterClassEl = document.getElementById('filterClass');  if (!currentUser) { authBox.classList.remove('hidden'); adminPanel.classList.add('hidden'); teacherStudentsPanel.classList.add('hidden'); staffPublishPanel.classList.add('hidden'); agendaCard.classList.add('hidden'); loggedUserBar.classList.add('hidden'); studentLockedClassBanner.classList.add('hidden'); studentChooseClassBox.classList.add('hidden');  document.getElementById('headerStatusDot').textContent = "LOCKED • بوابة الدخول"; document.getElementById('headerMainTitle').textContent = "📷 مفكرة معهد الجنوب"; document.getElementById('headerSubTitle').textContent = "يرجى تسجيل الدخول للانتقال إلى صفحتك (تلميذ / أستاذ / إدارة)"; return; }  authBox.classList.add('hidden'); loggedUserBar.classList.remove('hidden'); agendaCard.classList.remove('hidden');  if (currentUser.role === 'admin') { adminPanel.classList.remove('hidden'); teacherStudentsPanel.classList.add('hidden'); staffPublishPanel.classList.remove('hidden'); agendaCard.classList.remove('student-card'); studentLockedClassBanner.classList.add('hidden'); studentChooseClassBox.classList.add('hidden'); filterClassEl.classList.remove('hidden');  document.getElementById('headerStatusDot').textContent = "ADMIN MODE • الإدارة العامة"; document.getElementById('headerMainTitle').textContent = "👑 لوحة إدارة معهد الجنوب"; document.getElementById('headerSubTitle').textContent = "إضافة أسماء الطلاب وتوليد يوزراتهم تلقائياً، وإدارة المعهد"; document.getElementById('headerRoleBadge').textContent = `👑 المدير: ${currentUser.full_name}`;

            document.getElementById('adminDisplayName').textContent = currentUser.full_name;
            document.getElementById('staffDisplayName').textContent = currentUser.full_name;
            document.getElementById('adminNewName').value = currentUser.full_name;
            document.getElementById('adminNewUser').value = currentUser.username;
            document.getElementById('listHeading').textContent = "🛡️ جميع المواد المنشورة في معهد الجنوب";

            loadUsersList();
            loadTasks();

        } else if (currentUser.role === 'teacher') {
            adminPanel.classList.add('hidden');
            teacherStudentsPanel.classList.remove('hidden');
            staffPublishPanel.classList.remove('hidden');
            agendaCard.classList.remove('student-card');
            studentLockedClassBanner.classList.add('hidden');
            studentChooseClassBox.classList.add('hidden');
            filterClassEl.classList.remove('hidden');

            document.getElementById('headerStatusDot').textContent = "TEACHER MODE • الهيئة التعليمية";
            document.getElementById('headerMainTitle').textContent = "👨‍🏫 بوابة الأساتذة - معهد الجنوب";
            document.getElementById('headerSubTitle').textContent = "إضافة أسماء التلاميذ ونشر الدروس والواجبات";
            document.getElementById('headerRoleBadge').textContent = `👨‍🏫 الأستاذ: ${currentUser.full_name}`;  document.getElementById('staffDisplayName').textContent = currentUser.full_name; document.getElementById('listHeading').textContent = `📂 المواد التي قمت بنشرها (${currentUser.full_name})`;

            loadUsersList();
            loadTasks();

        } else {
            adminPanel.classList.add('hidden');
            teacherStudentsPanel.classList.add('hidden');
            staffPublishPanel.classList.add('hidden');
            agendaCard.classList.add('student-card');
            filterClassEl.classList.add('hidden');

            document.getElementById('headerStatusDot').textContent = `STUDENT • ${currentUser.full_name}`; document.getElementById('headerMainTitle').textContent = `🎓 مفكرة التلميذ - معهد الجنوب`;  if (currentUser.class_level) { studentChooseClassBox.classList.add('hidden'); studentLockedClassBanner.classList.remove('hidden'); document.getElementById('studentClassBadgeText').textContent = currentUser.class_level; document.getElementById('headerSubTitle').textContent = `أهلاً ${currentUser.full_name} — صف (${currentUser.class_level})`; document.getElementById('headerRoleBadge').textContent = `🎓 ${currentUser.full_name} (${currentUser.class_level})`; document.getElementById('listHeading').textContent = `📋 دروس وواجبات صف (${currentUser.class_level})`;
                document.getElementById('filtersRow').classList.remove('hidden');
                loadTasks();
            } else {
                studentLockedClassBanner.classList.add('hidden');
                studentChooseClassBox.classList.remove('hidden');
                document.getElementById('filtersRow').classList.add('hidden');
                document.getElementById('headerSubTitle').textContent = `أهلاً ${currentUser.full_name} — اختر صفك أولاً لعرض دروسك`; document.getElementById('headerRoleBadge').textContent = `🎓 التلميذ: ${currentUser.full_name}`;
                document.getElementById('listHeading').textContent = `📋 تحديد الصف الدراسي`;
                document.getElementById('taskList').innerHTML = '';
            }
        }
    }

    window.confirmStudentOwnClass = async function() {
        const chosenClass = document.getElementById('studentFirstClassSelect').value;
        if (!chosenClass) return;

        const formData = new FormData();
        formData.append('action', 'set_student_class');
        formData.append('class_level', chosenClass);

        const res = await fetch('api.php', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.status === 'success') {
            currentUser.class_level = data.class_level;
            alert(data.message);
            routeUserByRole();
        } else {
            alert(data.message);
        }
    };

    window.updateStudentClassByStaff = async function(userId, newClass) {
        const formData = new FormData();
        formData.append('action', 'set_student_class');
        formData.append('user_id', userId);
        formData.append('class_level', newClass);

        const res = await fetch('api.php', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.status === 'success') {
            loadUsersList();
        } else {
            alert(data.message);
        }
    };

    async function handleQuickStudentAdd(formEl, resultBoxId) {
        const formData = new FormData(formEl);
        formData.append('action', 'quick_add_students');

        const res = await fetch('api.php', { method: 'POST', body: formData });
        const data = await res.json();

        if (data.status === 'success') {
            formEl.reset();
            const resBox = document.getElementById(resultBoxId);
            resBox.classList.remove('hidden');

            const siteUrl = window.location.origin + window.location.pathname;
            resBox.innerHTML = `<div style="font-weight:800; color:#065f46; margin-bottom:0.5rem;">✅ ${data.message}</div>` +
                data.created.map(st => {
                    const clsNote = st.class_level ? `\n🎓 الصف: ${st.class_level}` : ''; const waShare = encodeURIComponent( `🎓 *مفكرة معهد الجنوب*\n` + `مرحباً *${st.full_name}*، تم إنشاء حسابك للدخول إلى المفكرة:${clsNote}\n` + `🔗 الرابط: ${siteUrl}\n` +
                        `👤 اسم المستخدم (User): ${st.username}\n` + `🔑 كلمة المرور: ${st.password}`
                    );
                    return `
                    <div class="cred-item">
                        <div>
                            <strong>🎓 ${st.full_name}</strong>${st.class_level ? `<span class="status-pill pill-class">${st.class_level}</span>` : ''}<br>
                            <span style="font-size:0.85rem;">اليوزر: <span class="cred-code">${st.username}</span> | الباسورد: <span class="cred-code">${st.password}</span></span>
                        </div>
                        <a href="https://wa.me/?text=${waShare}" target="_blank" class="btn-copy-wa">📲 إرسال للطالب واتساب</a>
                    </div>
                `}).join('');

            loadUsersList();
        } else {
            alert(data.message);
        }
    }

    document.getElementById('quickStudentFormAdmin').addEventListener('submit', (e) => {
        e.preventDefault();
        handleQuickStudentAdd(e.target, 'generatedStudentsResultAdmin');
    });

    document.getElementById('quickStudentFormTeacher').addEventListener('submit', (e) => {
        e.preventDefault();
        handleQuickStudentAdd(e.target, 'generatedStudentsResultTeacher');
    });

    document.getElementById('tabLogin').addEventListener('click', () => {
        document.getElementById('tabLogin').classList.add('active');
        document.getElementById('tabRegister').classList.remove('active');
        document.getElementById('loginForm').classList.remove('hidden');
        document.getElementById('registerForm').classList.add('hidden');
    });

    document.getElementById('tabRegister').addEventListener('click', () => {
        document.getElementById('tabRegister').classList.add('active');
        document.getElementById('tabLogin').classList.remove('active');
        document.getElementById('registerForm').classList.remove('hidden');
        document.getElementById('loginForm').classList.add('hidden');
    });

    document.getElementById('loginForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        formData.append('action', 'login');

        const res = await fetch('api.php', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.status === 'success') {
            currentUser = data.user;
            e.target.reset();
            routeUserByRole();
        } else {
            alert(data.message);
        }
    });

    document.getElementById('registerForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        formData.append('action', 'register_teacher');

        const res = await fetch('api.php', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.status === 'pending_approval') {
            alert(data.message);
            e.target.reset();
            document.getElementById('tabLogin').click();
        } else {
            alert(data.message);
        }
    });

    document.getElementById('btnGlobalLogout').addEventListener('click', async () => {
        await fetch('api.php?action=logout');
        currentUser = null;
        tasksData = [];
        routeUserByRole();
    });

    async function loadUsersList() {
        const res = await fetch('api.php?action=get_users');
        const data = await res.json();
        const siteUrl = window.location.origin + window.location.pathname;

        const renderUserRow = (u) => {
            const roleLabel = u.role === 'teacher' ? '👨‍🏫 أستاذ' : '🎓 تلميذ';
            const passInfo = u.plain_pass ? ` | الباسورد: <span class="cred-code">${u.plain_pass}</span>` : '';
            const waShare = u.plain_pass ? encodeURIComponent(
                `🎓 *مفكرة معهد الجنوب*\n` +
                `مرحباً *${u.full_name}*، بيانات دخولك:\n` + `🔗 الرابط: ${siteUrl}\n` +
                `👤 اليوزر: ${u.username}\n` + `🔑 الباسورد: ${u.plain_pass}`
            ) : '';

            const classSelectorHtml = u.role === 'student' ? `
                <select class="inline-class-select" onchange="updateStudentClassByStaff(${u.id}, this.value)" title="تحديد أو تغيير صف التلميذ">
                    <option value="none" ${!u.class_level ? 'selected' : ''}>بدون صف</option>
                    ${filtersData.classes.map(c => `<option value="${c.filter_value}" ${u.class_level === c.filter_value ? 'selected' : ''}>${c.filter_value}</option>`).join('')}
                </select>
            ` : '';

            return `
            <div class="teacher-row ${u.status}">
                <div>
                    <strong>${u.full_name}</strong>
                    <div style="margin-top:0.25rem; display:flex; gap:0.4rem; flex-wrap:wrap; align-items:center;">
                        <span class="status-pill pill-role">${roleLabel}</span>${u.role === 'student' ? `<span class="status-pill pill-class">${u.class_level || 'لم يحدد صفه بعد'}</span>` : ''}
                        <span style="font-size:0.85rem;">اليوزر: <span class="cred-code">${u.username}</span>${passInfo}</span>${u.status === 'pending'
                            ? '<span class="status-pill pill-pending">⏳ بانتظار موافقتك</span>'
                            : ''
                        }
                    </div>
                </div>
                <div class="admin-actions">
                    ${classSelectorHtml}${waShare ? `<a href="https://wa.me/?text=${waShare}" target="_blank" class="btn-copy-wa">📲 واتساب</a>` : ''}
                    ${u.status === 'pending' && currentUser.role === 'admin' ? `
                        <button class="btn-sm btn-approve" onclick="approveUser(${u.id})">✔️ موافقة</button>
                    ` : ''}
                    <button class="btn-sm btn-reject" onclick="deleteUser(${u.id}, '${u.full_name}')">🗑️ حذف</button>
                </div>
            </div>
        `};

        if (currentUser.role === 'admin') {
            const box = document.getElementById('usersManagementList');
            if (data.status !== 'success' || data.users.length === 0) {
                box.innerHTML = '<div class="status-msg" style="padding: 1rem;">لا يوجد تلاميذ أو أساتذة مسجلون بعد.</div>';
            } else {
                box.innerHTML = data.users.map(renderUserRow).join('');
            }
        } else if (currentUser.role === 'teacher') {
            const tBox = document.getElementById('teacherStudentsList');
            if (data.status !== 'success' || data.users.length === 0) {
                tBox.innerHTML = '<div class="status-msg" style="padding: 1rem;">لا يوجد تلاميذ مسجلون بعد.</div>';
            } else {
                tBox.innerHTML = data.users.map(renderUserRow).join('');
            }
        }
    }

    window.approveUser = async function(id) {
        const formData = new FormData();
        formData.append('action', 'approve_user');
        formData.append('user_id', id);

        const res = await fetch('api.php', { method: 'POST', body: formData });
        const data = await res.json();
        alert(data.message);
        loadUsersList();
    };

    window.deleteUser = async function(id, name) {
        if (!confirm(`هل أنت متأكد من حذف حساب (${name})؟`)) return;
        const formData = new FormData();
        formData.append('action', 'delete_user');
        formData.append('user_id', id);

        const res = await fetch('api.php', { method: 'POST', body: formData });
        const data = await res.json();
        alert(data.message);
        loadUsersList();
        loadTasks();
    };

    document.getElementById('adminSettingsForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        formData.append('action', 'update_admin_credentials');

        const res = await fetch('api.php', { method: 'POST', body: formData });
        const data = await res.json();
        alert(data.message);
        if (data.status === 'success') {
            checkSession();
        }
    });

    document.getElementById('taskForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('btnPublish');
        btn.disabled = true;
        btn.textContent = "⏳ جاري حفظ اللقطة ونشر المادة...";

        const formData = new FormData(e.target);
        formData.append('action', 'add_task');

        try {
            const res = await fetch('api.php', { method: 'POST', body: formData });
            const data = await res.json();

            if (data.status === 'success') {
                alert(data.message);
                e.target.reset();
                await loadDynamicFilters();
                loadTasks();
            } else {
                alert(data.message);
            }
        } catch (err) {
            alert("حدث خطأ أثناء الرفع.");
        } finally {
            btn.disabled = false;
            btn.textContent = "📸 حفظ ونشر في مفكرة معهد الجنوب";
        }
    });

    async function loadTasks() {
        const list = document.getElementById('taskList');
        list.innerHTML = '<div class="status-msg">جاري التحميل...</div>';

        try {
            const res = await fetch('api.php?action=get_tasks');
            const data = await res.json();
            if (data.status === 'success') {
                tasksData = data.tasks;
                renderTasks();
            } else if (data.status === 'need_class') {
                tasksData = [];
                list.innerHTML = '';
            } else {
                list.innerHTML = `<div class="status-msg">${data.message}</div>`;
            }
        } catch (err) {
            list.innerHTML = '<div class="status-msg">خطأ في الاتصال بالسيرفر.</div>';
        }
    }

    document.getElementById('filterClass').addEventListener('change', renderTasks);
    document.getElementById('filterType').addEventListener('change', renderTasks);
    document.getElementById('filterSubject').addEventListener('input', renderTasks);
    document.getElementById('filterDate').addEventListener('change', renderTasks);

    function isImageFile(path) {
        if (!path) return false;
        return /\.(jpg|jpeg|png|webp|gif)$/i.test(path);
    }

    function renderTasks() {
        if (!currentUser) return;
        const list = document.getElementById('taskList');
        const isStudent = (currentUser.role === 'student');
        const fClass = isStudent ? currentUser.class_level : document.getElementById('filterClass').value;
        const fType = document.getElementById('filterType').value;
        const fSubject = document.getElementById('filterSubject').value.trim().toLowerCase();
        const fDate = document.getElementById('filterDate').value;

        const filtered = tasksData.filter(t => {
            return (fClass === 'all' || t.class_level === fClass) &&
                   (fType === 'all' || t.task_type === fType) &&
                   (!fSubject || t.subject_name.toLowerCase().includes(fSubject)) &&
                   (!fDate || t.due_date === fDate);
        });

        if (filtered.length === 0) {
            list.innerHTML = isStudent
                ? `<div class="status-msg">لا توجد دروس أو واجبات منشورة لصف <strong>(${currentUser.class_level})</strong> حالياً 📭</div>`
                : '<div class="status-msg">لا توجد صفحات أو واجبات مطابقة للفلتر حالياً 📭</div>';
            return;
        }

        const isStaff = (currentUser.role === 'admin' || currentUser.role === 'teacher');
        const siteBaseUrl = window.location.origin + window.location.pathname.replace('index.php', '');

        list.innerHTML = filtered.map(task => {
            const isDone = completedIds.includes(String(task.id));
            const typeText = task.task_type || 'واجب';
            const fullFileUrl = task.file_path ? (siteBaseUrl + task.file_path) : '';
            const hasImage = isImageFile(task.file_path);

            let typeClass = 'badge-type';
            let cardClass = '';
            if (typeText.includes('امتحان') || typeText.includes('مسابقة')) {
                typeClass = 'badge-exam';
                cardClass = 'type-exam';
            } else if (typeText.includes('إعلان') || typeText.includes('ملاحظة')) {
                typeClass = 'badge-note';
                cardClass = 'type-note';
            }

            const waText = encodeURIComponent(
                `📷 *مفكرة معهد الجنوب - ${typeText}*\n` + `🎓 الصف: ${task.class_level}\n` +
                `📚 المادة: ${task.subject_name}\n` + `📅 الموعد: ${task.due_date}\n` +
                `👨‍🏫 الأستاذ: ${task.teacher_name}\n` + `📝 المطلوب: ${task.description}` +
                (fullFileUrl ? `\n📄 تحميل المرفق: ${fullFileUrl}` : '') + (task.attachment_url ? `\n🔗 الرابط: ${task.attachment_url}` : '')
            );

            return `
            <div class="task-item ${cardClass}${isDone && !isStaff ? 'completed' : ''}">
                <div class="task-content">
                    <div class="polaroid-stamp">📷 مفكرة معهد الجنوب</div>
                    <div class="task-header">
                        <span class="badge ${typeClass}">${typeText}</span>
                        <span class="badge badge-grade">${task.class_level}</span>
                        <span class="task-title">${task.subject_name}</span>
                    </div>
                    <p class="task-desc">${task.description}</p>
                    
                    <div class="attachments-box">
                        ${task.file_path ? (
                            hasImage ? `
                                <a href="${task.file_path}" target="_blank" class="polaroid-frame" style="text-decoration:none;">
                                    <img src="${task.file_path}" alt="${task.file_name || 'صورة الدرس'}">
                                    <div class="polaroid-caption">📷 معهد الجنوب • اضغط للتكبير</div>
                                </a>
                            ` : `
                                <a href="${task.file_path}" target="_blank" download="${task.file_name || 'file'}" class="attachment-link attachment-file">
                                    📄 تحميل الملف (${task.file_name || 'مرفق'}) • معهد الجنوب
                                </a>
                            `
                        ) : ''}
                        ${task.attachment_url ? `
                            <a href="${task.attachment_url}" target="_blank" rel="noopener noreferrer" class="attachment-link">
                                🔗 فتح الرابط الخارجي
                            </a>
                        ` : ''}
                    </div>

                    <div class="task-meta">
                        <span>📅 الموعد: <strong>${task.due_date}</strong></span>
                        <span>👨‍🏫 ${task.teacher
