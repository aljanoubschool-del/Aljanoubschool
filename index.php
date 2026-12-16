<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المفكرة الإلكترونية - معهد الجنوب</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap');
        :root {
            --primary: #0f172a; --accent: #2563eb; --accent-dark: #1d4ed8;
            --bg: #f1f5f9; --card: #ffffff; --border: #e2e8f0;
            --text: #1e293b; --muted: #64748b; --success: #10b981;
            --danger: #ef4444; --warning: #f59e0b;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Cairo', sans-serif; }
        body { background: var(--bg); color: var(--text); font-size: 14px; line-height: 1.5; padding-bottom: 2.5rem; }

        /* الشريط العلوي المدمج */
        .topbar { background: var(--primary); color: #fff; padding: 0.65rem 1rem; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .topbar-inner { max-width: 760px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; position: relative; }
        .brand { display: flex; align-items: center; gap: 0.55rem; }
        .brand-logo { width: 32px; height: 32px; background: var(--accent); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1rem; font-weight: 800; flex-shrink: 0; }
        .brand-title { font-size: 0.98rem; font-weight: 800; line-height: 1.15; }
        .brand-sub { font-size: 0.68rem; color: #94a3b8; }

        .user-controls { display: flex; align-items: center; gap: 0.45rem; position: relative; }
        .user-badge { background: rgba(255,255,255,0.12); padding: 0.22rem 0.6rem; border-radius: 20px; font-size: 0.72rem; font-weight: 700; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .btn-dots {
            width: 34px; height: 34px; border-radius: 8px;
            background: rgba(255,255,255,0.14); color: #fff;
            border: 1px solid rgba(255,255,255,0.18);
            font-size: 1.25rem; font-weight: 800; line-height: 1;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; position: relative;
        }
        .btn-dots.open { background: var(--accent); }
        .notif-dot { position: absolute; top: -3px; right: -3px; width: 9px; height: 9px; background: var(--danger); border-radius: 50%; border: 2px solid var(--primary); }

        /* قائمة الـ 3 نقط */
        .dropdown-menu {
            position: absolute; top: 42px; left: 0; width: 215px;
            background: #fff; border-radius: 12px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.18);
            border: 1px solid var(--border); padding: 0.35rem; z-index: 200;
        }
        .menu-item {
            width: 100%; display: flex; align-items: center; justify-content: space-between;
            padding: 0.55rem 0.75rem; border: none; background: transparent;
            border-radius: 8px; font-size: 0.82rem; font-weight: 700; color: var(--text);
            cursor: pointer; text-align: right;
        }
        .menu-item:hover { background: #f1f5f9; }
        .menu-item.active { background: #eff6ff; color: var(--accent); }
        .menu-divider { height: 1px; background: var(--border); margin: 0.3rem 0; }
        .menu-item.danger { color: var(--danger); }
        .badge-count { background: var(--danger); color: #fff; font-size: 0.68rem; padding: 0.05rem 0.45rem; border-radius: 10px; }

        .container { max-width: 760px; margin: 0.9rem auto 0; padding: 0 0.75rem; }
        .card { background: var(--card); border-radius: 12px; padding: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.04); border: 1px solid var(--border); margin-bottom: 0.9rem; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem; padding-bottom: 0.5rem; border-bottom: 1px solid #f1f5f9; }
        .card-title { font-size: 0.95rem; font-weight: 800; color: var(--primary); }
        .stats-pill { font-size: 0.72rem; font-weight: 700; background: #f1f5f9; color: var(--muted); padding: 0.2rem 0.55rem; border-radius: 20px; }

        /* شبكة فلاتر صغيرة ومرتبة (عمودين على الموبايل) */
        .filters-compact { display: grid; grid-template-columns: 1fr 1fr; gap: 0.45rem; margin-bottom: 0.9rem; }
        .filters-compact.has-teacher-filter .span-full { grid-column: span 2; }
        input, select, textarea {
            width: 100%; height: 36px; padding: 0.35rem 0.65rem;
            border: 1px solid #cbd5e1; border-radius: 8px;
            font-size: 0.82rem; background: #f8fafc; color: var(--text); outline: none;
        }
        textarea { height: auto; min-height: 68px; padding: 0.5rem 0.65rem; }
        input[type="file"] { padding: 0.3rem 0.5rem; font-size: 0.76rem; }
        input:focus, select:focus, textarea:focus { background: #fff; border-color: var(--accent); }

        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 0.65rem; margin-bottom: 0.65rem; }
        .form-group { display: flex; flex-direction: column; margin-bottom: 0.65rem; }
        label { font-size: 0.78rem; font-weight: 700; color: var(--text); margin-bottom: 0.2rem; }
        .input-row { display: flex; gap: 0.35rem; }
        .btn-mini { background: #e2e8f0; color: var(--primary); border: none; border-radius: 8px; padding: 0 0.65rem; font-weight: 700; font-size: 0.76rem; cursor: pointer; white-space: nowrap; height: 36px; }

        .btn { width: 100%; height: 38px; border: none; border-radius: 8px; font-size: 0.85rem; font-weight: 700; cursor: pointer; }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-success { background: var(--success); color: #fff; }
        .btn-dark { background: var(--primary); color: #fff; }

        /* تسجيل الدخول */
        .login-wrap { max-width: 390px; margin: 1.5rem auto; }
        .auth-switch { display: flex; gap: 0.35rem; margin-bottom: 0.9rem; background: #f1f5f9; padding: 0.25rem; border-radius: 8px; }
        .auth-switch button { flex: 1; padding: 0.45rem; border: none; background: transparent; border-radius: 6px; font-weight: 700; font-size: 0.8rem; color: var(--muted); cursor: pointer; }
        .auth-switch button.active { background: #fff; color: var(--primary); box-shadow: 0 1px 3px rgba(0,0,0,0.06); }

        /* بطاقة الواجب المدمجة والواضحة */
        .task-card {
            background: #fff; border: 1px solid var(--border); border-right: 4px solid var(--accent);
            border-radius: 10px; padding: 0.8rem 0.9rem; margin-bottom: 0.65rem;
        }
        .task-card.is-exam { border-right-color: var(--danger); }
        .task-card.completed { opacity: 0.55; background: #f8fafc; }
        .task-top { display: flex; justify-content: space-between; align-items: center; gap: 0.4rem; margin-bottom: 0.35rem; }
        .tags { display: flex; gap: 0.3rem; flex-wrap: wrap; align-items: center; }
        .tag { padding: 0.12rem 0.5rem; border-radius: 12px; font-size: 0.7rem; font-weight: 700; }
        .tag-blue { background: #dbeafe; color: #1e40af; }
        .tag-gray { background: #f1f5f9; color: #334155; }
        .tag-red { background: #fee2e2; color: #991b1b; }
        .tag-teacher { background: #fef3c7; color: #92400e; }

        .task-subject { font-size: 0.95rem; font-weight: 800; color: var(--primary); margin-bottom: 0.25rem; }
        .task-body { font-size: 0.84rem; color: #334155; white-space: pre-line; margin-bottom: 0.55rem; background: #f8fafc; padding: 0.45rem 0.65rem; border-radius: 6px; }
        .task-img { max-width: 100%; max-height: 180px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 0.5rem; display: block; }

        .task-footer {
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.4rem;
            padding-top: 0.45rem; border-top: 1px solid #f1f5f9; font-size: 0.74rem; color: var(--muted);
        }
        .task-btns { display: flex; gap: 0.35rem; }
        .btn-xs {
            padding: 0.25rem 0.6rem; border-radius: 6px; font-size: 0.73rem; font-weight: 700;
            border: none; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 0.2rem;
        }
        .btn-wa { background: #dcfce7; color: #166534; }
        .btn-done { background: #f1f5f9; color: var(--text); }
        .btn-done.is-done { background: var(--success); color: #fff; }
        .btn-del { background: #fee2e2; color: var(--danger); }
        .btn-file { background: #eff6ff; color: var(--accent); margin-bottom: 0.45rem; }

        /* قائمة الحسابات */
        .user-item {
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;
            padding: 0.65rem 0.75rem; border: 1px solid var(--border); border-radius: 10px; margin-bottom: 0.5rem; background: #f8fafc;
        }
        .user-item.is-pending { background: #fffbeb; border-color: #fde68a; }
        .code-pill { font-family: monospace; background: #e2e8f0; padding: 0.1rem 0.4rem; border-radius: 5px; font-weight: 700; font-size: 0.78rem; }
        .cred-result { background: #ecfdf5; border: 1px solid #a7f3d0; padding: 0.7rem; border-radius: 10px; margin-top: 0.7rem; }
        .chip { display: inline-flex; align-items: center; gap: 0.3rem; background: #f1f5f9; padding: 0.18rem 0.55rem; border-radius: 16px; font-size: 0.74rem; font-weight: 700; margin: 0.15rem; }
        .chip button { border: none; background: none; color: var(--danger); font-weight: 800; cursor: pointer; }
        .banner-student { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 0.55rem 0.8rem; border-radius: 8px; margin-bottom: 0.75rem; font-size: 0.82rem; font-weight: 700; }
        .empty-state { text-align: center; padding: 1.8rem 0.8rem; color: var(--muted); font-size: 0.84rem; }
        .hidden { display: none !important; }
    </style>
</head>
<body>

<header class="topbar">
    <div class="topbar-inner">
        <div class="brand">
            <div class="brand-logo">م</div>
            <div>
                <div class="brand-title">معهد الجنوب</div>
                <div class="brand-sub" id="topSubTitle">المفكرة الإلكترونية</div>
            </div>
        </div>

        <div id="loggedUserBar" class="user-controls hidden">
            <span class="user-badge" id="headerRoleBadge"></span>
            <button class="btn-dots" id="btnDotsMenu" aria-label="القائمة">
                ⋮
                <span class="notif-dot hidden" id="pendingNotifDot"></span>
            </button>

            <div class="dropdown-menu hidden" id="dotsDropdown">
                <div id="staffMenuItems" class="hidden">
                    <button class="menu-item active" data-tab="agendaSection"><span>📋 الدروس والمنشورات</span></button>
                    <button class="menu-item" data-tab="publishSection"><span>➕ نشر واجب / درس</span></button>
                    <button class="menu-item" data-tab="usersSection">
                        <span>👥 الطلاب والمعلمات</span>
                        <span class="badge-count hidden" id="pendingMenuBadge">0</span>
                    </button>
                    <div class="menu-divider"></div>
                </div>
                <button class="menu-item danger" id="btnGlobalLogout"><span>🚪 تسجيل خروج</span></button>
            </div>
        </div>
    </div>
</header>

<div class="container">
    <!-- تسجيل الدخول -->
    <div id="authBox" class="login-wrap">
        <div class="card">
            <div class="auth-switch">
                <button class="active" id="tabLogin">تسجيل الدخول</button>
                <button id="tabRegister">حساب معلمة / أستاذ</button>
            </div>
            <form id="loginForm">
                <div class="form-group"><label>اسم المستخدم</label><input type="text" name="username" placeholder="أدخل اسم المستخدم" required></div>
                <div class="form-group"><label>كلمة المرور</label><input type="password" name="password" placeholder="••••••••" required></div>
                <button type="submit" class="btn btn-primary">دخول</button>
            </form>
            <form id="registerForm" class="hidden">
                <div class="form-group"><label>الاسم الكامل للمعلمة / الأستاذ</label><input type="text" name="full_name" placeholder="مثال: أ. سارة محمد" required></div>
                <div class="form-group"><label>اسم المستخدم</label><input type="text" name="username" placeholder="اختر اسم مستخدم" required></div>
                <div class="form-group"><label>كلمة المرور</label><input type="password" name="password" placeholder="اختر كلمة مرور" required></div>
                <button type="submit" class="btn btn-primary">إرسال طلب للمدير</button>
            </form>
        </div>
    </div>

    <!-- القسم 1: الدروس والمنشورات (مع رقابة كاملة للمدير على ما أرسلته المعلمات) -->
    <div id="agendaSection" class="hidden">
        <div class="card">
            <div class="card-header">
                <span class="card-title" id="listHeading">📋 سجل الدروس والواجبات</span>
                <span class="stats-pill" id="tasksCounterBadge">0 منشور</span>
            </div>

            <div id="studentLockedClassBanner" class="banner-student hidden">🎓 صفك المسجّل: <span id="studentClassBadgeText"></span></div>
            <div id="studentChooseClassBox" class="card hidden" style="background:#fffbeb; border-color:#fde68a; text-align:center;">
                <p style="font-weight:700; color:#92400e; margin-bottom:0.6rem; font-size:0.85rem;">🎓 اختر صفك الدراسي لعرض دروسك:</p>
                <div style="max-width:260px; margin:0 auto; display:flex; gap:0.4rem;">
                    <select id="studentFirstClassSelect"></select>
                    <button type="button" class="btn btn-primary" style="width:auto; padding:0 1rem;" onclick="confirmStudentOwnClass()">تثبيت</button>
                </div>
            </div>

            <div class="filters-compact" id="filtersRow">
                <select id="filterClass"><option value="all">كل الصفوف</option></select>
                <select id="filterType"><option value="all">كل التصنيفات</option></select>
                <select id="filterTeacher" class="hidden"><option value="all">👩‍🏫 كل المعلمات والأساتذة</option></select>
                <input type="text" onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" id="filterDate" placeholder="📅 التاريخ">
                <input type="text" id="filterSubject" class="span-full" placeholder="🔍 ابحث باسم المادة أو الكلمة...">
            </div>

            <div id="taskList"></div>
        </div>
    </div>

    <!-- القسم 2: نشر واجب جديد -->
    <div id="publishSection" class="hidden">
        <div class="card">
            <div class="card-header"><span class="card-title">➕ نشر درس أو واجب جديد</span></div>
            <form id="taskForm" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label>الصف / المستوى</label>
                        <div class="input-row">
                            <select name="class_level" id="teacherClassSelect" required></select>
                            <button type="button" class="btn-mini" onclick="addCustomFilter('class_level')">+ صف</button>
                        </div>
                    </div>
                    <div class="form-group"><label>المادة</label><input type="text" name="subject_name" placeholder="مثال: محاسبة، رياضيات..." required></div>
                    <div class="form-group">
                        <label>النوع</label>
                        <div class="input-row">
                            <select name="task_type" id="teacherTypeSelect" required></select>
                            <button type="button" class="btn-mini" onclick="addCustomFilter('task_type')">+ نوع</button>
                        </div>
                    </div>
                    <div class="form-group"><label>تاريخ التسليم</label><input type="date" name="due_date" required></div>
                </div>
                <div class="form-grid">
                    <div class="form-group"><label>إرفاق صورة أو ملف (اختياري)</label><input type="file" name="task_file"></div>
                    <div class="form-group"><label>رابط خارجي (اختياري)</label><input type="url" name="attachment_url" placeholder="https://..."></div>
                </div>
                <div class="form-group"><label>تفاصيل المطلوب</label><textarea name="description" rows="3" placeholder="اكتب تفاصيل الواجب أو الدرس هنا..." required></textarea></div>
                <button type="submit" class="btn btn-success" id="btnPublish">نشر في المفكرة</button>
            </form>
        </div>
    </div>

    <!-- القسم 3: الطلاب والمعلمات والإعدادات -->
    <div id="usersSection" class="hidden">
        <div class="card">
            <div class="card-header"><span class="card-title">🎓 إضافة طلاب وتوليد حسابات تلقائياً</span></div>
            <form id="quickStudentForm">
                <div class="form-group"><label>الصف الدراسي (اختياري)</label><select name="class_level" id="quickStudentClass"><option value="none">— بدون تحديد صف الآن —</option></select></div>
                <div class="form-group"><label>أسماء الطلاب (كل اسم في سطر)</label><textarea name="student_names" rows="2" placeholder="محمد علي&#10;سارة حسن" required></textarea></div>
                <button type="submit" class="btn btn-primary">توليد الحسابات</button>
            </form>
            <div id="generatedStudentsResult" class="cred-result hidden"></div>
        </div>

        <div class="card">
            <div class="card-header"><span class="card-title">👥 قائمة الحسابات (المعلمات والتلاميذ)</span></div>
            <div id="usersManagementList"></div>
        </div>

        <div id="adminOnlySettings" class="hidden">
            <div class="card">
                <div class="card-header"><span class="card-title">🏷️ إدارة الصفوف والتصنيفات</span></div>
                <p style="font-size:0.76rem; font-weight:700; color:var(--muted);">الصفوف:</p><div id="adminClassChips" style="margin-bottom:0.6rem;"></div>
                <p style="font-size:0.76rem; font-weight:700; color:var(--muted);">التصنيفات:</p><div id="adminTypeChips"></div>
            </div>
            <div class="card">
                <div class="card-header"><span class="card-title">⚙️ إعدادات حساب المدير</span></div>
                <form id="adminSettingsForm">
                    <div class="form-grid">
                        <div class="form-group"><label>الاسم</label><input type="text" name="full_name" id="adminNewName" required></div>
                        <div class="form-group"><label>اسم المستخدم</label><input type="text" name="username" id="adminNewUser" required></div>
                        <div class="form-group"><label>كلمة مرور جديدة</label><input type="password" name="password" placeholder="اتركها فارغة لعدم التغيير"></div>
                    </div>
                    <button type="submit" class="btn btn-dark">حفظ التغييرات</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let currentUser = null;
    let tasksData = [];
    let filtersData = { classes: [], types: [] };
    let completedIds = JSON.parse(localStorage.getItem('instituteCompletedTasks')) || [];

    const btnDots = document.getElementById('btnDotsMenu');
    const dotsDropdown = document.getElementById('dotsDropdown');

    btnDots.addEventListener('click', (e) => {
        e.stopPropagation();
        dotsDropdown.classList.toggle('hidden');
        btnDots.classList.toggle('open');
    });

    document.addEventListener('click', (e) => {
        if (!dotsDropdown.contains(e.target) && e.target !== btnDots) {
            dotsDropdown.classList.add('hidden');
            btnDots.classList.remove('open');
        }
    });

    function switchSection(tabId) {
        document.querySelectorAll('#staffMenuItems .menu-item').forEach(b => b.classList.toggle('active', b.dataset.tab === tabId));
        ['agendaSection', 'publishSection', 'usersSection'].forEach(id => document.getElementById(id).classList.add('hidden'));
        document.getElementById(tabId).classList.remove('hidden');
        dotsDropdown.classList.add('hidden');
        btnDots.classList.remove('open');
    }

    document.querySelectorAll('#staffMenuItems .menu-item').forEach(btn => {
        btn.addEventListener('click', () => switchSection(btn.dataset.tab));
    });

    async function loadDynamicFilters(selectAfterAdd = null) {
        try {
            const res = await fetch('api.php?action=get_filters', { credentials: 'same-origin' });
            const data = await res.json();
            if (data.status === 'success') { filtersData = data; populateFilterSelects(selectAfterAdd); }
        } catch (e) {}
    }

    function populateFilterSelects(selectAfterAdd = null) {
        const classOpts = filtersData.classes.map(c => `<option value="${c.filter_value}">${c.filter_value}</option>`).join('');
        const tClass = document.getElementById('teacherClassSelect');
        tClass.innerHTML = classOpts;
        if (selectAfterAdd && selectAfterAdd.category === 'class_level') tClass.value = selectAfterAdd.value;

        document.getElementById('quickStudentClass').innerHTML = '<option value="none">— بدون تحديد صف الآن —</option>' + classOpts;
        document.getElementById('studentFirstClassSelect').innerHTML = classOpts;

        const tType = document.getElementById('teacherTypeSelect');
        tType.innerHTML = filtersData.types.map(t => `<option value="${t.filter_value}">${t.filter_value}</option>`).join('');
        if (selectAfterAdd && selectAfterAdd.category === 'task_type') tType.value = selectAfterAdd.value;

        document.getElementById('filterClass').innerHTML = '<option value="all">كل الصفوف</option>' + classOpts;
        document.getElementById('filterType').innerHTML = '<option value="all">كل التصنيفات</option>' + filtersData.types.map(t => `<option value="${t.filter_value}">${t.filter_value}</option>`).join('');

        document.getElementById('adminClassChips').innerHTML = filtersData.classes.map(c => `<span class="chip">${c.filter_value} <button type="button" onclick="deleteFilter(${c.id}, '${c.filter_value}')">×</button></span>`).join('');
        document.getElementById('adminTypeChips').innerHTML = filtersData.types.map(t => `<span class="chip">${t.filter_value} <button type="button" onclick="deleteFilter(${t.id}, '${t.filter_value}')">×</button></span>`).join('');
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
        if ((await res.json()).status === 'success') loadDynamicFilters();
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
        const authBox = document.getElementById('authBox');
        const loggedUserBar = document.getElementById('loggedUserBar');
        const staffMenuItems = document.getElementById('staffMenuItems');
        const agendaSection = document.getElementById('agendaSection');
        const publishSection = document.getElementById('publishSection');
        const usersSection = document.getElementById('usersSection');
        const adminOnlySettings = document.getElementById('adminOnlySettings');
        const banner = document.getElementById('studentLockedClassBanner');
        const chooseBox = document.getElementById('studentChooseClassBox');
        const filterClassEl = document.getElementById('filterClass');
        const filterTeacherEl = document.getElementById('filterTeacher');
        const filtersRow = document.getElementById('filtersRow');

        if (!currentUser) {
            authBox.classList.remove('hidden'); loggedUserBar.classList.add('hidden');
            staffMenuItems.classList.add('hidden'); agendaSection.classList.add('hidden');
            publishSection.classList.add('hidden'); usersSection.classList.add('hidden');
            document.getElementById('topSubTitle').textContent = "بوابة تسجيل الدخول";
            return;
        }

        authBox.classList.add('hidden'); loggedUserBar.classList.remove('hidden');
        switchSection('agendaSection');

        if (currentUser.role === 'admin' || currentUser.role === 'teacher') {
            staffMenuItems.classList.remove('hidden');
            banner.classList.add('hidden'); chooseBox.classList.add('hidden'); filterClassEl.classList.remove('hidden');

            if (currentUser.role === 'admin') {
                adminOnlySettings.classList.remove('hidden');
                filterTeacherEl.classList.remove('hidden');
                filtersRow.classList.remove('has-teacher-filter');
                document.getElementById('topSubTitle').textContent = "إشراف الإدارة العامة";
                document.getElementById('listHeading').textContent = "📋 كل ما أرسلته المعلمات والأساتذة";
                document.getElementById('headerRoleBadge').textContent = `👑 ${currentUser.full_name}`;
                document.getElementById('adminNewName').value = currentUser.full_name;
                document.getElementById('adminNewUser').value = currentUser.username;
            } else {
                adminOnlySettings.classList.add('hidden');
                filterTeacherEl.classList.add('hidden');
                filtersRow.classList.add('has-teacher-filter');
                document.getElementById('topSubTitle').textContent = "بوابة الهيئة التعليمية";
                document.getElementById('listHeading').textContent = "📋 الدروس التي قمتِ بنشرها";
                document.getElementById('headerRoleBadge').textContent = `👩‍🏫 ${currentUser.full_name}`;
            }
            loadUsersList(); loadTasks();
        } else {
            staffMenuItems.classList.add('hidden');
            filterClassEl.classList.add('hidden');
            filterTeacherEl.classList.add('hidden');
            filtersRow.classList.add('has-teacher-filter');
            document.getElementById('topSubTitle').textContent = "مفكرة التلميذ";
            document.getElementById('listHeading').textContent = "📋 دروسك وواجباتك";

            if (currentUser.class_level) {
                chooseBox.classList.add('hidden'); banner.classList.remove('hidden');
                document.getElementById('studentClassBadgeText').textContent = currentUser.class_level;
                document.getElementById('headerRoleBadge').textContent = `🎓 ${currentUser.full_name}`;
                filtersRow.classList.remove('hidden');
                loadTasks();
            } else {
                banner.classList.add('hidden'); chooseBox.classList.remove('hidden');
                filtersRow.classList.add('hidden');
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
        if ((await res.json()).status === 'success') loadUsersList();
    };

    document.getElementById('quickStudentForm').addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target); fd.append('action', 'quick_add_students');
        const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json();
        if (data.status === 'success') {
            e.target.reset();
            const box = document.getElementById('generatedStudentsResult');
            box.classList.remove('hidden');
            const siteUrl = window.location.origin + window.location.pathname;
            box.innerHTML = `<div style="font-weight:800; color:#065f46; margin-bottom:0.4rem; font-size:0.82rem;">✅ ${data.message}</div>` +
                data.created.map(st => {
                    const wa = encodeURIComponent(`🎓 *مفكرة معهد الجنوب*\nمرحباً *${st.full_name}*\n🔗 ${siteUrl}\n👤 اليوزر: ${st.username}\n🔑 الباسورد: ${st.password}`);
                    return `<div class="user-item" style="background:#fff; padding:0.5rem 0.65rem;"><div><strong style="font-size:0.85rem;">${st.full_name}</strong><br><span style="font-size:0.76rem;">اليوزر: <span class="code-pill">${st.username}</span> | الباسورد: <span class="code-pill">${st.password}</span></span></div><a href="https://wa.me/?text=${wa}" target="_blank" class="btn-xs btn-wa">📲 واتساب</a></div>`;
                }).join('');
            loadUsersList();
        } else alert(data.message);
    });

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
        dotsDropdown.classList.add('hidden'); btnDots.classList.remove('open');
        await fetch('api.php?action=logout', { credentials: 'same-origin' });
        currentUser = null; tasksData = []; routeUserByRole();
    });

    async function loadUsersList() {
        const res = await fetch('api.php?action=get_users', { credentials: 'same-origin' });
        const data = await res.json();
        const siteUrl = window.location.origin + window.location.pathname;
        const box = document.getElementById('usersManagementList');

        if (data.status !== 'success' || !data.users.length) {
            box.innerHTML = '<div class="empty-state">لا يوجد حسابات مسجلة بعد.</div>';
            return;
        }

        // إشعار للمدير بعدد المعلمات بانتظار الموافقة
        const pendingCount = data.users.filter(u => u.status === 'pending').length;
        const notifDot = document.getElementById('pendingNotifDot');
        const pendingMenuBadge = document.getElementById('pendingMenuBadge');
        if (pendingCount > 0 && currentUser.role === 'admin') {
            notifDot.classList.remove('hidden');
            pendingMenuBadge.classList.remove('hidden');
            pendingMenuBadge.textContent = pendingCount;
        } else {
            notifDot.classList.add('hidden');
            pendingMenuBadge.classList.add('hidden');
        }

        box.innerHTML = data.users.map(u => {
            const wa = u.plain_pass ? encodeURIComponent(`🎓 *مفكرة معهد الجنوب*\nمرحباً *${u.full_name}*\n🔗 ${siteUrl}\n👤 اليوزر: ${u.username}\n🔑 الباسورد: ${u.plain_pass}`) : '';
            const clsSel = u.role === 'student' ? `<select style="width:auto; height:30px; padding:0.15rem 0.45rem; font-size:0.75rem;" onchange="updateStudentClassByStaff(${u.id}, this.value)"><option value="none">بدون صف</option>${filtersData.classes.map(c => `<option value="${c.filter_value}" ${u.class_level === c.filter_value ? 'selected' : ''}>${c.filter_value}</option>`).join('')}</select>` : '';
            return `<div class="user-item ${u.status === 'pending' ? 'is-pending' : ''}">
                <div>
                    <strong style="font-size:0.86rem;">${u.full_name}</strong>
                    <span class="tag ${u.role === 'teacher' ? 'tag-blue' : 'tag-gray'}">${u.role === 'teacher' ? '👩‍🏫 معلمة / أستاذ' : '🎓 تلميذ'}</span>
                    ${u.status === 'pending' ? '<span class="tag tag-red">⏳ بانتظار الموافقة</span>' : ''}
                    <div style="margin-top:0.2rem; font-size:0.76rem; color:var(--muted);">اليوزر: <span class="code-pill">${u.username}</span>${u.plain_pass ? ` | الباسورد: <span class="code-pill">${u.plain_pass}</span>` : ''}</div>
                </div>
                <div style="display:flex; gap:0.35rem; align-items:center; flex-wrap:wrap;">
                    ${clsSel}
                    ${wa ? `<a href="https://wa.me/?text=${wa}" target="_blank" class="btn-xs btn-wa">📲 واتساب</a>` : ''}
                    ${u.status === 'pending' && currentUser.role === 'admin' ? `<button class="btn-xs btn-done is-done" onclick="approveUser(${u.id})">✔️ تفعيل</button>` : ''}
                    <button class="btn-xs btn-del" onclick="deleteUser(${u.id}, '${u.full_name}')">حذف</button>
                </div>
            </div>`;
        }).join('');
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
        const btn = document.getElementById('btnPublish'); btn.disabled = true; btn.textContent = "جاري النشر...";
        const fd = new FormData(e.target); fd.append('action', 'add_task');
        try {
            const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
            const data = await res.json(); alert(data.message);
            if (data.status === 'success') {
                e.target.reset();
                await loadDynamicFilters();
                loadTasks();
                switchSection('agendaSection');
            }
        } catch (err) { alert("حدث خطأ."); }
        finally { btn.disabled = false; btn.textContent = "نشر في المفكرة"; }
    });

    async function loadTasks() {
        const list = document.getElementById('taskList');
        list.innerHTML = '<div class="empty-state">جاري التحميل...</div>';
        try {
            const res = await fetch('api.php?action=get_tasks', { credentials: 'same-origin' });
            const data = await res.json();
            if (data.status === 'success') {
                tasksData = data.tasks;
                // تعبئة قائمة المعلمات تلقائياً للمدير لمراقبة ما أرسلته كل معلمة
                if (currentUser && currentUser.role === 'admin') {
                    const fTeacher = document.getElementById('filterTeacher');
                    const prevVal = fTeacher.value;
                    const uniqueTeachers = [...new Set(tasksData.map(t => t.teacher_name).filter(Boolean))];
                    fTeacher.innerHTML = '<option value="all">👩‍🏫 كل المعلمات والأساتذة</option>' +
                        uniqueTeachers.map(name => `<option value="${name}">👩‍🏫 ${name}</option>`).join('');
                    if (uniqueTeachers.includes(prevVal)) fTeacher.value = prevVal;
                }
                renderTasks();
            } else list.innerHTML = '';
        } catch (err) { list.innerHTML = '<div class="empty-state">خطأ في الاتصال.</div>'; }
    }

    ['filterClass', 'filterType', 'filterTeacher', 'filterDate'].forEach(id => document.getElementById(id).addEventListener('change', renderTasks));
    document.getElementById('filterSubject').addEventListener('input', renderTasks);

    window.toggleComplete = id => {
        const s = String(id);
        completedIds = completedIds.includes(s) ? completedIds.filter(x => x !== s) : [...completedIds, s];
        localStorage.setItem('instituteCompletedTasks', JSON.stringify(completedIds));
        renderTasks();
    };

    window.deleteTask = async id => {
        if (!confirm("حذف هذا المنشور؟")) return;
        const fd = new FormData(); fd.append('action', 'delete_task'); fd.append('task_id', id);
        const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        if ((await res.json()).status === 'success') loadTasks();
    };

    function renderTasks() {
        if (!currentUser) return;
        const list = document.getElementById('taskList');
        const counterBadge = document.getElementById('tasksCounterBadge');
        const isStudent = currentUser.role === 'student';
        const isAdmin = currentUser.role === 'admin';

        const fClass = isStudent ? currentUser.class_level : document.getElementById('filterClass').value;
        const fType = document.getElementById('filterType').value;
        const fTeacher = isAdmin ? document.getElementById('filterTeacher').value : 'all';
        const fSub = document.getElementById('filterSubject').value.trim().toLowerCase();
        const fDate = document.getElementById('filterDate').value;

        const filtered = tasksData.filter(t =>
            (fClass === 'all' || t.class_level === fClass) &&
            (fType === 'all' || t.task_type === fType) &&
            (fTeacher === 'all' || t.teacher_name === fTeacher) &&
            (!fSub || t.subject_name.toLowerCase().includes(fSub) || t.description.toLowerCase().includes(fSub)) &&
            (!fDate || t.due_date === fDate)
        );

        counterBadge.textContent = `${filtered.length} منشور`;
        if (!filtered.length) { list.innerHTML = '<div class="empty-state">لا توجد واجبات أو دروس مطابقة حالياً 📭</div>'; return; }

        const isStaff = isAdmin || currentUser.role === 'teacher';
        list.innerHTML = filtered.map(task => {
            const isDone = completedIds.includes(String(task.id));
            const hasImg = task.file_path && /\.(jpg|jpeg|png|webp|gif)$/i.test(task.file_path);
            const isExam = task.task_type.includes('امتحان');
            const tagColor = isExam ? 'tag-red' : 'tag-blue';
            const sentTime = task.created_at ? task.created_at.slice(0, 16) : '';
            const waText = encodeURIComponent(`📚 *معهد الجنوب - ${task.task_type}*\n🎓 الصف: ${task.class_level}\n📖 المادة: ${task.subject_name}\n📅 الموعد: ${task.due_date}\n📝 ${task.description}`);

            return `<div class="task-card ${isExam ? 'is-exam' : ''} ${isDone && !isStaff ? 'completed' : ''}">
                <div class="task-top">
                    <div class="tags">
                        <span class="tag ${tagColor}">${task.task_type}</span>
                        <span class="tag tag-gray">صف: ${task.class_level}</span>
                        <span class="tag tag-teacher">👩‍🏫 أرسلتها: ${task.teacher_name}</span>
                    </div>
                    <span style="font-size:0.72rem; font-weight:700; color:var(--muted);">📅 التسليم: ${task.due_date}</span>
                </div>
                <div class="task-subject">${task.subject_name}</div>
                <div class="task-body">${task.description}</div>
                ${task.file_path ? (hasImg ? `<a href="${task.file_path}" target="_blank"><img src="${task.file_path}" class="task-img"></a>` : `<a href="${task.file_path}" target="_blank" class="btn-xs btn-file">📄 ${task.file_name || 'تحميل المرفق'}</a>`) : ''}
                ${task.attachment_url ? `<a href="${task.attachment_url}" target="_blank" class="btn-xs btn-file">🔗 فتح الرابط</a>` : ''}
                <div class="task-footer">
                    <span>🕒 نُشر: ${sentTime}</span>
                    <div class="task-btns">
                        ${!isStaff ? `<button class="btn-xs btn-done ${isDone ? 'is-done' : ''}" onclick="toggleComplete(${task.id})">${isDone ? '✔️ منجز' : '⬜ إنجاز'}</button>` : ''}
                        <a href="https://wa.me/?text=${waText}" target="_blank" class="btn-xs btn-wa">📲 مشاركة</a>
                        ${isStaff ? `<button class="btn-xs btn-del" onclick="deleteTask(${task.id})">حذف</button>` : ''}
                    </div>
                </div>
            </div>`;
        }).join('');
    }

    checkSession();
</script>
</body>
</html>
