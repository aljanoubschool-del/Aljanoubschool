<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المفكرة الإلكترونية - معهد الجنوب</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap');
        :root {
            --primary: #1b2a4a;
            --accent: #2563eb;
            --accent-dark: #1d4ed8;
            --accent-soft: #eff6ff;
            --accent-border: #bfdbfe;
            --bg: #e6ecf2;
            --card: #ffffff;
            --border: #e2e8f0;
            --text: #1e293b;
            --muted: #64748b;
            --success: #10b981;
            --success-dark: #059669;
            --danger: #ef4444;
            --warning: #f59e0b;
            --cover-bg: linear-gradient(145deg, #24375c 0%, #162238 100%);
            --paper: #fffdf8;
            --ruled: #e7eef7;
            --margin-line: #f59e0b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Cairo', sans-serif; }
        body { background: var(--bg); color: var(--text); font-size: 13px; line-height: 1.45; padding-bottom: 2.5rem; }

        .topbar { background: var(--primary); color: #fff; padding: 0.55rem 0.9rem; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 8px rgba(0,0,0,0.12); }
        .topbar-inner { max-width: 760px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; position: relative; }
        .brand { display: flex; align-items: center; gap: 0.5rem; }
        .brand-logo { width: 30px; height: 30px; background: var(--accent); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.95rem; font-weight: 800; flex-shrink: 0; }
        .brand-title { font-size: 0.95rem; font-weight: 800; line-height: 1.15; }
        .brand-sub { font-size: 0.65rem; color: rgba(255,255,255,0.75); }

        .user-controls { display: flex; align-items: center; gap: 0.45rem; position: relative; }
        .user-badge { background: rgba(255,255,255,0.14); padding: 0.18rem 0.55rem; border-radius: 20px; font-size: 0.7rem; font-weight: 700; max-width: 140px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .btn-burger {
            width: 34px; height: 34px; border-radius: 8px;
            background: rgba(255,255,255,0.14); color: #fff;
            border: 1px solid rgba(255,255,255,0.2);
            font-size: 1.15rem; font-weight: 800; line-height: 1;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; position: relative;
        }
        .btn-burger.open { background: var(--accent); border-color: var(--accent); }
        .notif-dot { position: absolute; top: -3px; right: -3px; width: 9px; height: 9px; background: var(--danger); border-radius: 50%; border: 2px solid var(--primary); }

        .dropdown-menu {
            position: absolute; top: 40px; left: 0; width: 235px;
            background: #fff; border-radius: 12px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.22);
            border: 1px solid var(--border); padding: 0.35rem; z-index: 200;
        }
        .menu-item {
            width: 100%; display: flex; align-items: center; justify-content: space-between;
            padding: 0.52rem 0.7rem; border: none; background: transparent;
            border-radius: 8px; font-size: 0.8rem; font-weight: 700; color: var(--text);
            cursor: pointer; text-align: right; margin-bottom: 0.1rem;
        }
        .menu-item:hover { background: #f1f5f9; }
        .menu-item.active { background: var(--accent-soft); color: var(--accent); }
        .menu-divider { height: 1px; background: var(--border); margin: 0.3rem 0; }
        .menu-item.danger { color: var(--danger); }
        .badge-count { background: #e2e8f0; color: var(--primary); font-size: 0.66rem; padding: 0.05rem 0.45rem; border-radius: 10px; font-weight: 800; }
        .badge-count.red { background: var(--danger); color: #fff; }

        .container { max-width: 760px; margin: 0.75rem auto 0; padding: 0 0.7rem; }
        .card { background: var(--card); border-radius: 14px; padding: 0.9rem; box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05); border: 1px solid var(--border); margin-bottom: 0.75rem; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.7rem; padding-bottom: 0.45rem; border-bottom: 1px solid #f1f5f9; gap: 0.4rem; flex-wrap: wrap; }
        .card-title { font-size: 0.92rem; font-weight: 800; color: var(--primary); }
        .stats-pill { font-size: 0.68rem; font-weight: 700; background: #f1f5f9; color: var(--muted); padding: 0.15rem 0.5rem; border-radius: 20px; }

        /* كاتيكوريز المواد المحفوظة عند التلميذ + إشعارات */
        .student-notif-banner {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border: 1px solid #93c5fd;
            color: #1e3a8a;
            border-radius: 10px;
            padding: 0.5rem 0.7rem;
            margin-bottom: 0.65rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            font-size: 0.76rem;
            font-weight: 800;
        }
        .btn-mark-all-read {
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 7px;
            padding: 0.22rem 0.6rem;
            font-size: 0.69rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .subject-categories-bar {
            display: flex;
            gap: 0.35rem;
            overflow-x: auto;
            padding-bottom: 0.35rem;
            margin-bottom: 0.65rem;
            scrollbar-width: thin;
        }
        .subject-cat-btn {
            background: #f8fafc;
            color: var(--primary);
            border: 1px solid #cbd5e1;
            border-radius: 20px;
            padding: 0.28rem 0.7rem;
            font-size: 0.74rem;
            font-weight: 800;
            cursor: pointer;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: all 0.14s ease;
        }
        .subject-cat-btn.active {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }
        .subject-cat-btn.has-alert {
            border-color: var(--danger);
            background: #fef2f2;
        }
        .subject-cat-btn.active.has-alert {
            background: var(--primary);
            border-color: var(--warning);
        }
        .cat-alert-badge {
            background: var(--danger);
            color: #fff;
            font-size: 0.64rem;
            font-weight: 800;
            padding: 0.02rem 0.4rem;
            border-radius: 10px;
        }

        .tag-new-alert {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fca5a5;
        }
        .task-card.is-unread-student {
            background: #f8fbff;
            border-left: 3px solid var(--danger);
        }

        .filters-compact { display: grid; grid-template-columns: 1fr 1fr; gap: 0.4rem; margin-bottom: 0.75rem; }
        .filters-compact.has-teacher-filter .span-full { grid-column: span 2; }
        input, select, textarea {
            width: 100%; height: 38px; padding: 0.3rem 0.65rem;
            border: 1px solid #cbd5e1; border-radius: 9px;
            font-size: 0.8rem; background: #f8fafc; color: var(--text); outline: none;
            transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
        }
        textarea { height: auto; min-height: 78px; padding: 0.5rem 0.65rem; resize: vertical; }
        input:focus, select:focus, textarea:focus {
            background: #fff;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .publish-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 0.55rem; margin-bottom: 0.55rem; }
        @media (max-width: 480px) { .publish-grid-2 { grid-template-columns: 1fr 1fr; gap: 0.45rem; } }
        .form-group { display: flex; flex-direction: column; margin-bottom: 0.55rem; }
        .publish-grid-2 .form-group { margin-bottom: 0; }
        label { font-size: 0.75rem; font-weight: 700; color: var(--primary); margin-bottom: 0.22rem; }
        .input-row { display: flex; gap: 0.3rem; align-items: center; }
        .btn-mini { background: #e2e8f0; color: var(--primary); border: none; border-radius: 8px; padding: 0 0.55rem; font-weight: 700; font-size: 0.72rem; cursor: pointer; white-space: nowrap; height: 38px; }

        .file-picker-box {
            position: relative; display: flex; align-items: center; justify-content: space-between;
            gap: 0.5rem; min-height: 40px; padding: 0.35rem 0.6rem;
            border: 1.5px dashed #93c5fd; border-radius: 10px; background: #f8fbff;
            cursor: pointer; transition: all 0.15s ease;
        }
        .file-picker-box:hover, .file-picker-box.has-file { background: var(--accent-soft); border-color: var(--accent); border-style: solid; }
        .file-picker-label { font-size: 0.76rem; font-weight: 700; color: var(--primary); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .file-picker-tag { background: var(--accent); color: #fff; font-size: 0.69rem; font-weight: 700; padding: 0.16rem 0.55rem; border-radius: 7px; flex-shrink: 0; }
        .hidden-file-input { display: none; }

        .btn-publish-main {
            width: 100%; height: 42px; border: none; border-radius: 10px;
            background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
            color: #fff; font-size: 0.86rem; font-weight: 800; cursor: pointer;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25); transition: transform 0.12s ease, opacity 0.15s ease;
        }
        .btn-publish-main:active { transform: scale(0.99); }

        .quick-gen-bar { display: grid; grid-template-columns: 82px 1.3fr 1fr auto; gap: 0.35rem; align-items: center; }
        @media (max-width: 520px) {
            .quick-gen-bar { grid-template-columns: 85px 1fr; }
            .quick-gen-bar .gen-spec-select { grid-column: span 1; }
            .quick-gen-bar .btn-gen-sm { grid-column: span 1; }
        }
        .btn-gen-sm {
            height: 36px; padding: 0 0.85rem; border: none; border-radius: 8px;
            background: var(--accent); color: #fff; font-size: 0.78rem; font-weight: 700;
            cursor: pointer; white-space: nowrap; display: inline-flex; align-items: center; justify-content: center; gap: 0.25rem;
        }
        .btn-gen-sm:hover { background: var(--accent-dark); }
        .mode-toggle-link {
            background: var(--accent-soft); color: var(--accent); border: 1px solid var(--accent-border);
            padding: 0.15rem 0.5rem; border-radius: 6px; font-size: 0.7rem; font-weight: 700; cursor: pointer;
        }

        .student-num-badge {
            display: inline-block; background: var(--accent-soft); color: var(--accent-dark);
            font-family: monospace; font-size: 0.71rem; font-weight: 800;
            padding: 0.04rem 0.38rem; border-radius: 5px; margin-left: 0.25rem; border: 1px solid var(--accent-border);
        }

        .spec-summary-strip { display: flex; gap: 0.35rem; flex-wrap: wrap; margin-bottom: 0.65rem; padding-bottom: 0.55rem; border-bottom: 1px dashed #e2e8f0; }
        .spec-stat-pill {
            background: #f8fafc; border: 1px solid #cbd5e1; padding: 0.2rem 0.55rem; border-radius: 20px;
            font-size: 0.71rem; font-weight: 700; color: var(--primary); cursor: pointer; display: inline-flex; align-items: center; gap: 0.3rem;
        }
        .spec-stat-pill:hover { background: var(--accent-soft); border-color: var(--accent); }
        .spec-stat-pill span { background: var(--accent); color: #fff; padding: 0 0.38rem; border-radius: 10px; font-size: 0.66rem; }

        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0.55rem; margin-bottom: 0.55rem; }

        .btn { width: 100%; height: 36px; border: none; border-radius: 8px; font-size: 0.8rem; font-weight: 700; cursor: pointer; transition: 0.15s ease; }
        .btn-compact { width: auto; height: 34px; padding: 0 0.9rem; border: none; border-radius: 8px; font-size: 0.76rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 0.25rem; }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-primary:hover { background: var(--accent-dark); }
        .btn-success { background: var(--success); color: #fff; }
        .btn-dark { background: var(--primary); color: #fff; }

        .login-wrap { max-width: 390px; margin: 1.5rem auto; }
        .realistic-notebook {
            background: var(--cover-bg); border-radius: 16px 6px 6px 16px;
            padding: 0.75rem 0.65rem 0.75rem 1.35rem; position: relative;
            box-shadow: 0 18px 34px rgba(15, 23, 42, 0.22), inset -3px 0 6px rgba(0, 0, 0, 0.28);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .realistic-notebook::after {
            content: ""; position: absolute; top: 8px; bottom: 8px; left: 3px; width: 8px;
            border-radius: 6px 0 0 6px;
            background: repeating-linear-gradient(to bottom, #f8fafc 0px, #f8fafc 3px, #cbd5e1 3px, #cbd5e1 5px);
            opacity: 0.9;
        }
        .spiral-rings {
            position: absolute; top: 22px; bottom: 22px; right: -6px; width: 14px;
            display: flex; flex-direction: column; justify-content: space-between; z-index: 5; pointer-events: none;
        }
        .spiral-ring {
            width: 14px; height: 7px; border-radius: 999px;
            background: linear-gradient(90deg, #94a3b8 0%, #f1f5f9 50%, #64748b 100%);
            box-shadow: 0 2px 3px rgba(0, 0, 0, 0.35);
        }

        .notebook-inner-sheet {
            position: relative; background-color: var(--paper);
            background-image: repeating-linear-gradient(to bottom, transparent 0px, transparent 27px, var(--ruled) 27px, var(--ruled) 28px);
            border-radius: 10px 4px 4px 10px; padding: 0.95rem 1.25rem 0.85rem 1rem;
            box-shadow: -2px 2px 8px rgba(0, 0, 0, 0.18); overflow: visible;
        }
        .notebook-inner-sheet::before {
            content: ""; position: absolute; top: 0; bottom: 0; right: 26px; width: 1.5px;
            background: var(--margin-line); opacity: 0.55; pointer-events: none; border-radius: 10px 4px 4px 10px;
        }

        .cover-label-tag {
            position: relative; background: #fef9c3; color: #422006; border: 1px solid #fde047;
            border-radius: 8px; padding: 0.55rem 0.7rem; text-align: center; margin-bottom: 0.65rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.06);
        }
        .cover-label-tag h1 { font-size: 1.02rem; font-weight: 800; line-height: 1.2; }
        .cover-label-tag p { font-size: 0.69rem; color: #713f12; font-weight: 600; margin-top: 0.1rem; }

        .sticker-bar { position: relative; display: flex; align-items: center; justify-content: center; gap: 0.45rem; margin-bottom: 0.65rem; }
        .sticker-pick-btn {
            background: #ffffff; color: var(--primary); border: 1px solid #cbd5e1;
            border-radius: 20px; padding: 0.24rem 0.7rem; font-size: 0.76rem; font-weight: 800;
            cursor: pointer; display: inline-flex; align-items: center; gap: 0.3rem;
            box-shadow: 0 2px 5px rgba(15, 23, 42, 0.06); transition: transform 0.12s ease, border-color 0.12s ease, background 0.12s ease;
        }
        .sticker-pick-btn:hover { transform: translateY(-1px); border-color: var(--accent); background: var(--accent-soft); }

        .edge-sticker {
            position: absolute; z-index: 6; width: 34px; height: 34px; border-radius: 50%;
            background: #ffffff; border: 1.5px solid #e2e8f0; box-shadow: 0 4px 10px rgba(15, 23, 42, 0.18);
            display: inline-flex; align-items: center; justify-content: center; font-size: 1.15rem;
            cursor: pointer; user-select: none; transition: transform 0.15s ease;
        }
        .edge-sticker:hover { transform: scale(1.12) rotate(0deg) !important; border-color: var(--danger); }
        .edge-pos-0 { top: -14px; left: 16px; transform: rotate(-10deg); }
        .edge-pos-1 { bottom: -14px; left: 20px; transform: rotate(8deg); }
        .edge-pos-2 { top: 28%; left: -15px; transform: rotate(-12deg); }
        .edge-pos-3 { bottom: 24%; left: -15px; transform: rotate(10deg); }
        .edge-pos-4 { top: -14px; left: 68px; transform: rotate(9deg); }
        .edge-pos-5 { bottom: -14px; left: 76px; transform: rotate(-9deg); }

        .notebook-inner-sheet .auth-switch {
            position: relative; display: flex; gap: 0.3rem; margin-bottom: 0.65rem;
            background: rgba(241, 245, 249, 0.92); padding: 0.22rem; border-radius: 8px; border: 1px solid #e2e8f0;
        }
        .notebook-inner-sheet .auth-switch button {
            flex: 1; padding: 0.36rem; border: none; background: transparent;
            border-radius: 6px; font-weight: 700; font-size: 0.74rem; color: var(--muted); cursor: pointer;
        }
        .notebook-inner-sheet .auth-switch button.active { background: #fff; color: var(--primary); box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .notebook-inner-sheet .form-group { position: relative; margin-bottom: 0.5rem; }
        .notebook-inner-sheet input { background: rgba(255, 255, 255, 0.94); }
        .notebook-sheet-foot {
            position: relative; margin-top: 0.6rem; padding-top: 0.4rem;
            border-top: 1px solid #e2e8f0; text-align: center; font-size: 0.66rem; color: var(--muted); font-weight: 600;
        }

        .task-card {
            background: #fff; border: 1px solid var(--border); border-right: 4px solid var(--accent);
            border-radius: 10px; padding: 0.7rem 0.8rem; margin-bottom: 0.55rem;
        }
        .task-card.is-exam { border-right-color: var(--danger); }
        .task-card.completed { opacity: 0.55; background: #f8fafc; }
        .task-top { display: flex; justify-content: space-between; align-items: center; gap: 0.3rem; margin-bottom: 0.28rem; flex-wrap: wrap; }
        .tags { display: flex; gap: 0.25rem; flex-wrap: wrap; align-items: center; }
        .tag { padding: 0.08rem 0.45rem; border-radius: 12px; font-size: 0.67rem; font-weight: 700; }
        .tag-blue { background: var(--accent-soft); color: var(--accent-dark); }
        .tag-gray { background: #f1f5f9; color: #334155; }
        .tag-red { background: #fee2e2; color: #991b1b; }
        .tag-teacher { background: #fef3c7; color: #92400e; }

        .task-subject { font-size: 0.9rem; font-weight: 800; color: var(--primary); margin-bottom: 0.2rem; }
        .task-body { font-size: 0.8rem; color: #334155; white-space: pre-line; margin-bottom: 0.45rem; background: #f8fafc; padding: 0.38rem 0.55rem; border-radius: 6px; }
        .task-img { max-width: 100%; max-height: 165px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 0.4rem; display: block; }
        .task-footer {
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.35rem;
            padding-top: 0.35rem; border-top: 1px solid #f1f5f9; font-size: 0.7rem; color: var(--muted);
        }
        .task-btns { display: flex; gap: 0.28rem; flex-wrap: wrap; }
        .btn-xs {
            padding: 0.2rem 0.5rem; border-radius: 6px; font-size: 0.69rem; font-weight: 700;
            border: none; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 0.18rem;
        }
        .btn-wa { background: #dcfce7; color: #166534; }
        .btn-copy { background: #e0e7ff; color: #1e40af; }
        .btn-pass { background: #fef3c7; color: #92400e; }
        .btn-views { background: #f3e8ff; color: #6b21a8; }
        .btn-done { background: #f1f5f9; color: var(--text); }
        .btn-done.is-done { background: var(--success); color: #fff; }
        .btn-del { background: #fee2e2; color: var(--danger); }
        .btn-file { background: var(--accent-soft); color: var(--accent); margin-bottom: 0.35rem; }

        .viewers-box { margin-top: 0.5rem; background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 8px; padding: 0.45rem 0.6rem; }
        .viewers-title { font-size: 0.73rem; font-weight: 800; color: #6b21a8; margin-bottom: 0.3rem; }
        .viewer-item { display: flex; justify-content: space-between; align-items: center; gap: 0.3rem; padding: 0.22rem 0; border-bottom: 1px dashed #e9d5ff; font-size: 0.72rem; }
        .viewer-item:last-child { border-bottom: none; }

        .specialty-group-card {
            border: 1px solid #cbd5e1; border-right: 4px solid var(--accent);
            border-radius: 9px; background: #fff; margin-bottom: 0.6rem; overflow: hidden;
        }
        .specialty-group-card.unassigned { border-right-color: var(--warning); }
        .specialty-group-head {
            background: #f8fafc; padding: 0.45rem 0.7rem; display: flex; justify-content: space-between;
            align-items: center; cursor: pointer; border-bottom: 1px solid #e2e8f0; user-select: none;
        }
        .specialty-group-head:hover { background: var(--accent-soft); }
        .specialty-title { font-size: 0.81rem; font-weight: 800; color: var(--primary); }
        .specialty-count { background: var(--accent); color: #fff; font-size: 0.66rem; font-weight: 700; padding: 0.06rem 0.45rem; border-radius: 10px; }
        .specialty-group-card.unassigned .specialty-count { background: var(--warning); color: #0f172a; }
        .specialty-group-body { padding: 0.25rem 0.5rem; }

        .compact-row {
            display: flex; justify-content: space-between; align-items: center; gap: 0.35rem;
            padding: 0.38rem 0.3rem; border-bottom: 1px solid #f1f5f9; flex-wrap: wrap;
        }
        .compact-row:last-child { border-bottom: none; }
        .compact-row.is-pending { background: #fffbeb; border-radius: 6px; padding: 0.38rem 0.5rem; }
        .row-info { display: flex; flex-direction: column; min-width: 130px; }
        .row-name { font-weight: 800; font-size: 0.79rem; color: var(--primary); display: flex; align-items: center; flex-wrap: wrap; gap: 0.2rem; }
        .row-creds { font-size: 0.69rem; color: var(--muted); }
        .code-pill { font-family: monospace; background: #e2e8f0; padding: 0.05rem 0.32rem; border-radius: 4px; font-weight: 700; color: #0f172a; }
        .row-actions { display: flex; gap: 0.25rem; align-items: center; }
        .mini-select { width: auto; height: 25px; padding: 0 0.3rem; font-size: 0.69rem; border-radius: 6px; max-width: 130px; }

        .cred-result { background: #ecfdf5; border: 1px solid #a7f3d0; padding: 0.5rem; border-radius: 8px; margin-top: 0.55rem; }
        .chip { display: inline-flex; align-items: center; gap: 0.25rem; background: #f1f5f9; padding: 0.2rem 0.55rem; border-radius: 12px; font-size: 0.72rem; font-weight: 700; margin: 0.15rem; border: 1px solid #e2e8f0; }
        .chip button { border: none; background: none; color: var(--danger); font-weight: 800; cursor: pointer; font-size: 0.85rem; }
        .banner-student { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 0.45rem 0.7rem; border-radius: 8px; margin-bottom: 0.65rem; font-size: 0.78rem; font-weight: 700; }
        .empty-state { text-align: center; padding: 1rem 0.5rem; color: var(--muted); font-size: 0.76rem; }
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
            <button class="btn-burger" id="btnBurgerMenu" aria-label="القائمة">
                ☰
                <span class="notif-dot hidden" id="pendingNotifDot"></span>
            </button>

            <div class="dropdown-menu hidden" id="burgerDropdown">
                <div id="staffMenuItems" class="hidden">
                    <button class="menu-item active" data-tab="agendaSection">
                        <span>📋 الدروس والمنشورات</span>
                    </button>
                    <button class="menu-item" data-tab="publishSection">
                        <span>➕ نشر واجب / درس</span>
                    </button>
                    <button class="menu-item" data-tab="studentsSection">
                        <span>🎓 التلاميذ والاختصاصات</span>
                        <span class="badge-count" id="menuStudentsCount">0</span>
                    </button>
                    <button class="menu-item" data-tab="teachersSection">
                        <span>👩‍🏫 المعلمات والأساتذة</span>
                        <span class="badge-count" id="menuTeachersCount">0</span>
                    </button>
                    <div id="adminOnlyMenuItems" class="hidden">
                        <div class="menu-divider"></div>
                        <button class="menu-item" data-tab="specialtiesSection">
                            <span>🏷️ إدارة الاختصاصات</span>
                        </button>
                        <button class="menu-item" data-tab="adminSettingsSection">
                            <span>⚙️ إعدادات المدير</span>
                        </button>
                    </div>
                    <div class="menu-divider"></div>
                </div>
                <button class="menu-item danger" id="btnGlobalLogout">
                    <span>🚪 تسجيل خروج</span>
                </button>
            </div>
        </div>
    </div>
</header>

<div class="container">
    <div id="authBox" class="login-wrap">
        <div class="realistic-notebook">
            <div class="spiral-rings" aria-hidden="true">
                <span class="spiral-ring"></span>
                <span class="spiral-ring"></span>
                <span class="spiral-ring"></span>
                <span class="spiral-ring"></span>
                <span class="spiral-ring"></span>
                <span class="spiral-ring"></span>
                <span class="spiral-ring"></span>
                <span class="spiral-ring"></span>
            </div>

            <div class="notebook-inner-sheet" id="notebookSheet">
                <div id="edgeStickersContainer"></div>

                <div class="cover-label-tag">
                    <h1>مفكرة معهد الجنوب</h1>
                    <p>دروس • فروض • إعلانات</p>
                </div>

                <div class="sticker-bar" aria-label="ستيكرات المفكرة">
                    <button type="button" class="sticker-pick-btn" title="لصق ستيكر شبابي على حافة المفكرة" onclick="addEdgeSticker('⚡')">
                        <span>⚡</span>
                        <span>شباب</span>
                    </button>
                    <button type="button" class="sticker-pick-btn" title="لصق ستيكر بنّاتي على حافة المفكرة" onclick="addEdgeSticker('🌸')">
                        <span>🌸</span>
                        <span>بنات</span>
                    </button>
                </div>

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

                <div class="notebook-sheet-foot">معهد الجنوب • المفكرة الإلكترونية</div>
            </div>
        </div>
    </div>

    <div id="agendaSection" class="hidden">
        <div class="card">
            <div class="card-header">
                <span class="card-title" id="listHeading">📋 سجل الدروس والواجبات</span>
                <span class="stats-pill" id="tasksCounterBadge">0 منشور</span>
            </div>

            <div id="studentLockedClassBanner" class="banner-student hidden">🎓 اختصاصك / صفك: <span id="studentClassBadgeText"></span></div>
            <div id="studentChooseClassBox" class="card hidden" style="background:#fffbeb; border-color:#fde68a; text-align:center;">
                <p style="font-weight:700; color:#92400e; margin-bottom:0.45rem; font-size:0.8rem;">🎓 اختر اختصاصك / صفك الدراسي لعرض دروسك:</p>
                <div style="max-width:260px; margin:0 auto; display:flex; gap:0.35rem;">
                    <select id="studentFirstClassSelect"></select>
                    <button type="button" class="btn-compact btn-primary" onclick="confirmStudentOwnClass()">تثبيت</button>
                </div>
            </div>

            <!-- إشعار المنشورات الجديدة للتلميذ -->
            <div id="studentNewAlertBanner" class="student-notif-banner hidden">
                <span id="studentNewAlertText">🔔 وصلك منشورات جديدة!</span>
                <button type="button" class="btn-mark-all-read" onclick="markAllStudentTasksRead()">تم الاطلاع</button>
            </div>

            <!-- شريط كاتيكوريز المواد المحفوظة عند التلميذ -->
            <div id="studentSubjectsBar" class="subject-categories-bar hidden"></div>

            <div class="filters-compact" id="filtersRow">
                <select id="filterClass"><option value="all">كل الاختصاصات والصفوف</option></select>
                <select id="filterType"><option value="all">كل التصنيفات</option></select>
                <select id="filterTeacher" class="hidden"><option value="all">👩‍🏫 كل المعلمات والأساتذة</option></select>
                <input type="text" onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" id="filterDate" placeholder="📅 التاريخ">
                <input type="text" id="filterSubject" class="span-full" placeholder="🔍 ابحث باسم المادة أو الكلمة...">
            </div>

            <div id="taskList"></div>
        </div>
    </div>

    <div id="publishSection" class="hidden">
        <div class="card">
            <div class="card-header">
                <span class="card-title">➕ نشر درس أو واجب جديد</span>
                <span class="stats-pill">نشر سريع</span>
            </div>
            <form id="taskForm" enctype="multipart/form-data">
                <div class="publish-grid-2">
                    <div class="form-group">
                        <label>الاختصاص / الصف</label>
                        <div class="input-row">
                            <select name="class_level" id="teacherClassSelect" required></select>
                            <button type="button" id="btnAddClassInPublish" class="btn-mini hidden" onclick="addCustomFilter('class_level')">+</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>النوع</label>
                        <div class="input-row">
                            <select name="task_type" id="teacherTypeSelect" required></select>
                            <button type="button" id="btnAddTypeInPublish" class="btn-mini hidden" onclick="addCustomFilter('task_type')">+</button>
                        </div>
                    </div>
                </div>

                <div class="publish-grid-2">
                    <div class="form-group">
                        <label>المادة (تُحفظ كاتيكوري للتلميذ)</label>
                        <input type="text" name="subject_name" placeholder="مثال: فرنسي، تمديدات..." required>
                    </div>
                    <div class="form-group">
                        <label>تاريخ التسليم</label>
                        <input type="date" name="due_date" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>تفاصيل المطلوب</label>
                    <textarea name="description" rows="3" placeholder="اكتب تفاصيل الواجب أو الدرس أو الملاحظات هنا..." required></textarea>
                </div>

                <div class="publish-grid-2">
                    <div class="form-group">
                        <label>مرفق (صورة / ملف)</label>
                        <label class="file-picker-box" id="taskFileBox" for="taskFileInput">
                            <span class="file-picker-label" id="taskFileLabel">اختياري</span>
                            <span class="file-picker-tag">📎 ملف</span>
                        </label>
                        <input type="file" name="task_file" id="taskFileInput" class="hidden-file-input">
                    </div>
                    <div class="form-group">
                        <label>رابط خارجي (اختياري)</label>
                        <input type="url" name="attachment_url" dir="ltr" placeholder="https://...">
                    </div>
                </div>

                <button type="submit" class="btn-publish-main" id="btnPublish">🚀 نشر في المفكرة</button>
            </form>
        </div>
    </div>

    <div id="studentsSection" class="hidden">
        <div class="card" style="padding: 0.7rem 0.85rem;">
            <div class="card-header" style="margin-bottom: 0.5rem; padding-bottom: 0.35rem;">
                <span class="card-title">⚡ إضافة تلميذ وتوليد حساب</span>
                <div style="display:flex; align-items:center; gap:0.35rem;">
                    <span class="stats-pill" id="nextSeqBadge">رقم التلميذ التالي: #1</span>
                    <button type="button" class="mode-toggle-link" id="toggleBulkGenBtn">📋 عدة أسماء</button>
                </div>
            </div>

            <form id="singleStudentForm" class="quick-gen-bar">
                <input type="text" id="singleStudentNumber" placeholder="رقم التلميذ" title="رقم التلميذ (يتولد تلقائياً أو عدّله)" style="text-align:center; font-weight:800;">
                <input type="text" id="singleStudentName" class="gen-name-input" placeholder="اسم التلميذ (مثال: علي نصر الدين)" required>
                <select id="singleStudentClass" class="gen-spec-select"><option value="none">اختر الاختصاص...</option></select>
                <button type="submit" class="btn-gen-sm" id="btnSingleGen">+ توليد</button>
            </form>

            <form id="bulkStudentForm" class="hidden" style="margin-top:0.4rem;">
                <div class="form-grid" style="margin-bottom:0.4rem;">
                    <select id="bulkStudentClass"><option value="none">— بدون تحديد اختصاص —</option></select>
                    <textarea id="bulkStudentNames" rows="2" placeholder="اكتب كل اسم في سطر مستقل (سيأخذ كل تلميذ رقمه التسلسلي تلقائياً)..."></textarea>
                </div>
                <div style="display:flex; justify-content:flex-end;">
                    <button type="submit" class="btn-gen-sm" id="btnBulkGen">⚡ توليد للجميع</button>
                </div>
            </form>

            <div id="generatedStudentsResult" class="cred-result hidden"></div>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">🎓 التلاميذ حسب الاختصاص (<span id="studentsCountLabel">0</span>)</span>
            </div>

            <div id="specialtyStatsStrip" class="spec-summary-strip"></div>

            <div class="filters-compact" style="margin-bottom:0.55rem;">
                <input type="text" id="searchStudentInput" placeholder="🔍 ابحث بالاسم أو الرقم أو اليوزر...">
                <select id="filterStudentClass"><option value="all">كل خانات الاختصاصات</option></select>
            </div>
            <div id="studentsGroupedContainer"></div>
        </div>
    </div>

    <div id="teachersSection" class="hidden">
        <div class="card">
            <div class="card-header">
                <span class="card-title">👩‍🏫 المعلمات والأساتذة (<span id="teachersCountLabel">0</span>)</span>
                <span id="teachersPendingPill" class="tag tag-red hidden">0 طلب جديد</span>
            </div>
            <div id="teachersListContainer"></div>
        </div>
    </div>

    <div id="specialtiesSection" class="hidden">
        <div class="card">
            <div class="card-header">
                <span class="card-title">🏷️ إدارة الاختصاصات والصفوف (للمدير فقط)</span>
                <button type="button" class="btn-xs btn-file" style="margin:0;" onclick="seedInstituteSpecialties()">⚡ إضافة كل اختصاصات المعاهد</button>
            </div>

            <form id="addSpecialtyDirectForm" class="input-row" style="margin-bottom:0.75rem;">
                <input type="text" id="newSpecialtyInput" placeholder="اكتب اسم اختصاص جديد (مثال: كهرباء BT1)..." required>
                <button type="submit" class="btn-gen-sm">+ إضافة اختصاص</button>
            </form>

            <p style="font-size:0.74rem; font-weight:700; color:var(--muted); margin-bottom:0.25rem;">الاختصاصات والصفوف المعتمدة:</p>
            <div id="adminClassChips" style="margin-bottom:0.75rem;"></div>

            <div style="border-top:1px solid #f1f5f9; padding-top:0.65rem;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.35rem;">
                    <p style="font-size:0.74rem; font-weight:700; color:var(--muted);">تصنيفات المنشورات:</p>
                    <button type="button" class="btn-xs btn-file" style="margin:0;" onclick="addCustomFilter('task_type')">+ تصنيف جديد</button>
                </div>
                <div id="adminTypeChips"></div>
            </div>
        </div>
    </div>

    <div id="adminSettingsSection" class="hidden">
        <div class="card">
            <div class="card-header">
                <span class="card-title">⚙️ إعدادات حساب المدير</span>
            </div>
            <form id="adminSettingsForm">
                <div class="form-grid">
                    <div class="form-group"><label>الاسم</label><input type="text" name="full_name" id="adminNewName" required></div>
                    <div class="form-group"><label>اسم المستخدم</label><input type="text" name="username" id="adminNewUser" required></div>
                    <div class="form-group"><label>كلمة مرور جديدة</label><input type="password" name="password" placeholder="اتركها فارغة لعدم التغيير"></div>
                </div>
                <button type="submit" class="btn-compact btn-dark">حفظ التغييرات</button>
            </form>
        </div>
    </div>
</div>

<script>
    const ALLOW_TEACHERS_CHANGE_PASS = false;

    let currentUser = null;
    let tasksData = [];
    let allUsersData = [];
    let filtersData = { classes: [], types: [] };
    let completedIds = JSON.parse(localStorage.getItem('instituteCompletedTasks')) || [];
    let recordedTaskViews = JSON.parse(localStorage.getItem('instituteRecordedTaskViews')) || [];
    let edgeStickers = JSON.parse(localStorage.getItem('instituteEdgeStickers')) || [];
    let openViewersTaskIds = {};
    let selectedStudentCategory = 'all';

    function getStudentStorageKey(prefix) {
        const uid = currentUser ? (currentUser.id || currentUser.username || 'guest') : 'guest';
        return `${prefix}_${uid}`;
    }

    function getSavedStudentSubjects() {
        try {
            return JSON.parse(localStorage.getItem(getStudentStorageKey('instituteStudentSubjects'))) || [];
        } catch (e) {
            return [];
        }
    }

    function saveStudentSubjects(list) {
        localStorage.setItem(getStudentStorageKey('instituteStudentSubjects'), JSON.stringify(list));
    }

    function getSeenTaskIdsForStudent() {
        try {
            return JSON.parse(localStorage.getItem(getStudentStorageKey('instituteSeenTasks'))) || [];
        } catch (e) {
            return [];
        }
    }

    function saveSeenTaskIdsForStudent(ids) {
        localStorage.setItem(getStudentStorageKey('instituteSeenTasks'), JSON.stringify([...new Set(ids.map(String))]));
    }

    function syncStudentSubjectsAndNotifications(tasks) {
        if (!currentUser || currentUser.role !== 'student') return;

        const savedSubjects = getSavedStudentSubjects();
        const subjectSet = new Set(savedSubjects);
        tasks.forEach(t => {
            const subj = (t.subject_name || '').trim();
            if (subj) subjectSet.add(subj);
        });
        const mergedSubjects = Array.from(subjectSet);
        saveStudentSubjects(mergedSubjects);

        const seenIds = getSeenTaskIdsForStudent();
        if (seenIds.length === 0 && tasks.length > 0) {
            // أول مرة يدخل التلميذ على صفه نعتبر الموجود سابقاً مقروءاً حتى يظهر الإشعار بوضوح لأي جديد قادم
            saveSeenTaskIdsForStudent(tasks.map(t => String(t.id)));
        }
    }

    window.selectStudentSubjectCategory = function(subjName) {
        selectedStudentCategory = subjName;
        renderStudentCategoriesBar();
        renderTasks();
    };

    window.markTaskReadForStudent = function(taskId) {
        if (!currentUser || currentUser.role !== 'student') return;
        const seen = getSeenTaskIdsForStudent();
        if (!seen.includes(String(taskId))) {
            seen.push(String(taskId));
            saveSeenTaskIdsForStudent(seen);
            renderStudentCategoriesBar();
            renderTasks();
        }
    };

    window.markAllStudentTasksRead = function() {
        if (!currentUser || currentUser.role !== 'student') return;
        const allIds = tasksData.map(t => String(t.id));
        saveSeenTaskIdsForStudent(allIds);
        renderStudentCategoriesBar();
        renderTasks();
    };

    function renderStudentCategoriesBar() {
        const bar = document.getElementById('studentSubjectsBar');
        const banner = document.getElementById('studentNewAlertBanner');
        const alertText = document.getElementById('studentNewAlertText');

        if (!currentUser || currentUser.role !== 'student') {
            bar.classList.add('hidden');
            banner.classList.add('hidden');
            return;
        }

        const subjects = getSavedStudentSubjects();
        const seenIds = getSeenTaskIdsForStudent();
        const unreadTasks = tasksData.filter(t => !seenIds.includes(String(t.id)));

        if (unreadTasks.length > 0) {
            banner.classList.remove('hidden');
            const unreadSubjects = [...new Set(unreadTasks.map(t => t.subject_name).filter(Boolean))];
            alertText.textContent = `🔔 إشعار: لديك ${unreadTasks.length} منشور جديد في (${unreadSubjects.join('، ') || 'المواد'})`;
        } else {
            banner.classList.add('hidden');
        }

        if (!subjects.length) {
            bar.classList.add('hidden');
            return;
        }

        bar.classList.remove('hidden');
        const allBtn = `<button type="button" class="subject-cat-btn ${selectedStudentCategory === 'all' ? 'active' : ''} ${unreadTasks.length ? 'has-alert' : ''}" onclick="selectStudentSubjectCategory('all')">
            <span>📚 كل المواد</span>
            ${unreadTasks.length ? `<span class="cat-alert-badge">${unreadTasks.length} جديد</span>` : ''}
        </button>`;

        const subjBtns = subjects.map(subj => {
            const subUnread = unreadTasks.filter(t => (t.subject_name || '').trim() === subj).length;
            const isActive = selectedStudentCategory === subj;
            return `<button type="button" class="subject-cat-btn ${isActive ? 'active' : ''} ${subUnread > 0 ? 'has-alert' : ''}" onclick="selectStudentSubjectCategory('${subj.replace(/'/g, "\\'")}')">
                <span>${subj}</span>
                ${subUnread > 0 ? `<span class="cat-alert-badge">🔔 ${subUnread}</span>` : ''}
            </button>`;
        }).join('');

        bar.innerHTML = allBtn + subjBtns;
    }

    const taskFileInput = document.getElementById('taskFileInput');
    const taskFileLabel = document.getElementById('taskFileLabel');
    const taskFileBox = document.getElementById('taskFileBox');
    taskFileInput.addEventListener('change', () => {
        if (taskFileInput.files && taskFileInput.files.length > 0) {
            taskFileLabel.textContent = taskFileInput.files[0].name;
            taskFileBox.classList.add('has-file');
        } else {
            taskFileLabel.textContent = 'اختياري';
            taskFileBox.classList.remove('has-file');
        }
    });

    function canChangePasswords() {
        if (!currentUser) return false;
        if (currentUser.role === 'admin') return true;
        if (ALLOW_TEACHERS_CHANGE_PASS && currentUser.role === 'teacher') return true;
        return false;
    }

    function renderEdgeStickers() {
        const container = document.getElementById('edgeStickersContainer');
        container.innerHTML = edgeStickers.map((emoji, idx) => `
            <span class="edge-sticker edge-pos-${idx % 6}" title="اضغط لإزالة الستيكر" onclick="removeEdgeSticker(${idx})">${emoji}</span>
        `).join('');
    }

    window.addEdgeSticker = function(emoji) {
        if (emoji !== '⚡' && emoji !== '🌸') return;
        if (edgeStickers.length >= 6) {
            edgeStickers.shift();
        }
        edgeStickers.push(emoji);
        localStorage.setItem('instituteEdgeStickers', JSON.stringify(edgeStickers));
        renderEdgeStickers();
    };

    window.removeEdgeSticker = function(index) {
        edgeStickers.splice(index, 1);
        localStorage.setItem('instituteEdgeStickers', JSON.stringify(edgeStickers));
        renderEdgeStickers();
    };

    renderEdgeStickers();

    const ALL_SECTIONS = [
        'agendaSection',
        'publishSection',
        'studentsSection',
        'teachersSection',
        'specialtiesSection',
        'adminSettingsSection'
    ];

    const INSTITUTE_SPECIALTIES = [
        "كهرباء (BP)", "كهرباء (BT1)", "كهرباء (BT2)", "كهرباء (BT3)", "كهرباء (TS1)", "كهرباء (TS2)",
        "تمريض (BP)", "تمريض (BT1)", "تمريض (BT2)", "تمريض (BT3)", "تمريض (TS1)", "تمريض (TS2)",
        "معلوماتية إدارية (BT1)", "معلوماتية إدارية (BT2)", "معلوماتية إدارية (BT3)", "معلوماتية إدارية (TS1)", "معلوماتية إدارية (TS2)",
        "محاسبة ومعلوماتية (BT1)", "محاسبة ومعلوماتية (BT2)", "محاسبة ومعلوماتية (BT3)", "محاسبة ومعلوماتية (TS1)", "محاسبة ومعلوماتية (TS2)",
        "تربية حضانية (BT1)", "تربية حضانية (BT2)", "تربية حضانية (BT3)", "تربية حضانية (TS1)", "تربية حضانية (TS2)",
        "ميكانيك سيارات (BP)", "ميكانيك سيارات (BT1)", "ميكانيك سيارات (BT2)", "ميكانيك سيارات (BT3)",
        "فندقية وسياحة (BT1)", "فندقية وسياحة (BT2)", "فندقية وسياحة (BT3)",
        "إلكترونيك (BT1)", "إلكترونيك (BT2)", "إلكترونيك (BT3)"
    ];

    const btnBurger = document.getElementById('btnBurgerMenu');
    const burgerDropdown = document.getElementById('burgerDropdown');

    btnBurger.addEventListener('click', (e) => {
        e.stopPropagation();
        burgerDropdown.classList.toggle('hidden');
        btnBurger.classList.toggle('open');
    });

    document.addEventListener('click', (e) => {
        if (!burgerDropdown.contains(e.target) && e.target !== btnBurger) {
            burgerDropdown.classList.add('hidden');
            btnBurger.classList.remove('open');
        }
    });

    document.getElementById('toggleBulkGenBtn').addEventListener('click', function() {
        const singleF = document.getElementById('singleStudentForm');
        const bulkF = document.getElementById('bulkStudentForm');
        if (bulkF.classList.contains('hidden')) {
            singleF.classList.add('hidden');
            bulkF.classList.remove('hidden');
            this.textContent = '👤 تلميذ واحد';
        } else {
            bulkF.classList.add('hidden');
            singleF.classList.remove('hidden');
            this.textContent = '📋 عدة أسماء';
        }
    });

    window.toggleAccordion = function(id) {
        const el = document.getElementById(id);
        if (el) el.classList.toggle('hidden');
    };

    window.changeUserPassword = async function(userId, displayName, currentPass = '') {
        if (!canChangePasswords()) {
            alert('غير مسموح لك بتغيير كلمات المرور.');
            return;
        }
        const suggested = currentPass || String(Math.floor(100000 + Math.random() * 900000));
        const inputVal = prompt(`أدخل كلمة المرور الجديدة لـ (${displayName}):`, suggested);
        if (inputVal === null) return;
        const newPass = inputVal.trim();
        if (newPass.length < 3) {
            alert('يرجى إدخال كلمة مرور لا تقل عن 3 أحرف أو أرقام.');
            return;
        }

        const fd = new FormData();
        fd.append('action', 'change_user_password');
        fd.append('user_id', userId);
        fd.append('new_password', newPass);

        try {
            const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
            const data = await res.json();
            alert(data.message);
            if (data.status === 'success') {
                await loadUsersList();
            }
        } catch (err) {
            alert('حدث خطأ أثناء تغيير كلمة المرور.');
        }
    };

    function switchSection(tabId) {
        if ((tabId === 'specialtiesSection' || tabId === 'adminSettingsSection') && (!currentUser || currentUser.role !== 'admin')) {
            tabId = 'agendaSection';
        }
        document.querySelectorAll('#staffMenuItems .menu-item[data-tab]').forEach(b => {
            b.classList.toggle('active', b.dataset.tab === tabId);
        });
        ALL_SECTIONS.forEach(id => document.getElementById(id).classList.add('hidden'));
        document.getElementById(tabId).classList.remove('hidden');
        burgerDropdown.classList.add('hidden');
        btnBurger.classList.remove('open');
    }

    document.querySelectorAll('#staffMenuItems .menu-item[data-tab]').forEach(btn => {
        btn.addEventListener('click', () => switchSection(btn.dataset.tab));
    });

    function parseStudentIdentity(rawFullName, fallbackIndex = null) {
        const str = String(rawFullName || '').trim();
        const match = str.match(/^\[([^\]]+)\]\s*(.+)$/);
        if (match) {
            return { number: match[1].trim(), cleanName: match[2].trim() };
        }
        return {
            number: fallbackIndex !== null ? String(fallbackIndex) : '',
            cleanName: str
        };
    }

    function getNextStudentNumber() {
        let maxNum = 0;
        allUsersData.forEach(u => {
            if (u.role === 'student') {
                const parsed = parseStudentIdentity(u.full_name);
                if (parsed.number && /^\d+$/.test(parsed.number)) {
                    const n = parseInt(parsed.number, 10);
                    if (n > maxNum) maxNum = n;
                }
                const uMatch = String(u.username || '').match(/^st(\d+)$/i);
                if (uMatch) {
                    const un = parseInt(uMatch[1], 10);
                    if (un < 1000 && un > maxNum) maxNum = un;
                }
            }
        });
        const studentCount = allUsersData.filter(u => u.role === 'student').length;
        return Math.max(maxNum + 1, studentCount + 1);
    }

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

        const sClass = document.getElementById('singleStudentClass');
        const prevS = sClass.value;
        sClass.innerHTML = '<option value="none">اختر الاختصاص...</option>' + classOpts;
        if (prevS && prevS !== 'none') sClass.value = prevS;

        document.getElementById('bulkStudentClass').innerHTML = '<option value="none">— بدون تحديد اختصاص —</option>' + classOpts;
        document.getElementById('studentFirstClassSelect').innerHTML = classOpts;
        document.getElementById('filterStudentClass').innerHTML = '<option value="all">كل خانات الاختصاصات</option><option value="none">📌 غير محدد الاختصاص</option>' + classOpts;

        const tType = document.getElementById('teacherTypeSelect');
        tType.innerHTML = filtersData.types.map(t => `<option value="${t.filter_value}">${t.filter_value}</option>`).join('');
        if (selectAfterAdd && selectAfterAdd.category === 'task_type') tType.value = selectAfterAdd.value;

        document.getElementById('filterClass').innerHTML = '<option value="all">كل الاختصاصات والصفوف</option>' + classOpts;
        document.getElementById('filterType').innerHTML = '<option value="all">كل التصنيفات</option>' + filtersData.types.map(t => `<option value="${t.filter_value}">${t.filter_value}</option>`).join('');

        document.getElementById('adminClassChips').innerHTML = filtersData.classes.map(c => `<span class="chip">${c.filter_value} <button type="button" onclick="deleteFilter(${c.id}, '${c.filter_value}')">×</button></span>`).join('');
        document.getElementById('adminTypeChips').innerHTML = filtersData.types.map(t => `<span class="chip">${t.filter_value} <button type="button" onclick="deleteFilter(${t.id}, '${t.filter_value}')">×</button></span>`).join('');
    }

    document.getElementById('addSpecialtyDirectForm').addEventListener('submit', async e => {
        e.preventDefault();
        if (!currentUser || currentUser.role !== 'admin') return;
        const inp = document.getElementById('newSpecialtyInput');
        const val = inp.value.trim();
        if (!val) return;
        const fd = new FormData();
        fd.append('action', 'add_filter');
        fd.append('filter_category', 'class_level');
        fd.append('filter_value', val);
        const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json();
        alert(data.message);
        if (data.status === 'success') {
            inp.value = '';
            await loadDynamicFilters();
            renderUsersLists();
        }
    });

    window.seedInstituteSpecialties = async function() {
        if (!currentUser || currentUser.role !== 'admin') return;
        if (!confirm("هل تريد إضافة جميع اختصاصات المعاهد المهنية (كهرباء، تمريض، معلوماتية، محاسبة، تربية حضانية، ميكانيك، فندقية...)؟")) return;
        const existing = new Set(filtersData.classes.map(c => c.filter_value));
        let addedCount = 0;
        for (const spec of INSTITUTE_SPECIALTIES) {
            if (!existing.has(spec)) {
                const fd = new FormData();
                fd.append('action', 'add_filter');
                fd.append('filter_category', 'class_level');
                fd.append('filter_value', spec);
                const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
                const data = await res.json();
                if (data.status === 'success') addedCount++;
            }
        }
        await loadDynamicFilters();
        renderUsersLists();
        alert(`تمت إضافة ${addedCount} اختصاص جديد بنجاح ✅`);
    };

    window.addCustomFilter = async function(category) {
        if (!currentUser || currentUser.role !== 'admin') {
            alert("إضافة الاختصاصات والتصنيفات متاحة للمدير فقط.");
            return;
        }
        const val = prompt(category === 'class_level' ? "اسم الاختصاص الجديد:" : "اسم التصنيف الجديد:");
        if (!val || !val.trim()) return;
        const fd = new FormData(); fd.append('action', 'add_filter'); fd.append('filter_category', category); fd.append('filter_value', val.trim());
        const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json();
        alert(data.message);
        if (data.status === 'success') await loadDynamicFilters({ category, value: data.value });
    };

    window.deleteFilter = async function(id, name) {
        if (!currentUser || currentUser.role !== 'admin') return;
        if (!confirm(`حذف (${name})؟`)) return;
        const fd = new FormData(); fd.append('action', 'delete_filter'); fd.append('filter_id', id);
        const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        if ((await res.json()).status === 'success') {
            await loadDynamicFilters();
            renderUsersLists();
        }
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
        const adminOnlyMenuItems = document.getElementById('adminOnlyMenuItems');
        const btnAddClassInPublish = document.getElementById('btnAddClassInPublish');
        const btnAddTypeInPublish = document.getElementById('btnAddTypeInPublish');
        const banner = document.getElementById('studentLockedClassBanner');
        const chooseBox = document.getElementById('studentChooseClassBox');
        const filterClassEl = document.getElementById('filterClass');
        const filterTeacherEl = document.getElementById('filterTeacher');
        const filtersRow = document.getElementById('filtersRow');

        selectedStudentCategory = 'all';

        if (!currentUser) {
            authBox.classList.remove('hidden');
            loggedUserBar.classList.add('hidden');
            staffMenuItems.classList.add('hidden');
            ALL_SECTIONS.forEach(id => document.getElementById(id).classList.add('hidden'));
            document.getElementById('topSubTitle').textContent = "بوابة تسجيل الدخول";
            return;
        }

        authBox.classList.add('hidden');
        loggedUserBar.classList.remove('hidden');
        switchSection('agendaSection');

        if (currentUser.role === 'admin' || currentUser.role === 'teacher') {
            staffMenuItems.classList.remove('hidden');
            banner.classList.add('hidden');
            chooseBox.classList.add('hidden');
            filterClassEl.classList.remove('hidden');
            document.getElementById('studentSubjectsBar').classList.add('hidden');
            document.getElementById('studentNewAlertBanner').classList.add('hidden');

            if (currentUser.role === 'admin') {
                adminOnlyMenuItems.classList.remove('hidden');
                btnAddClassInPublish.classList.remove('hidden');
                btnAddTypeInPublish.classList.remove('hidden');
                filterTeacherEl.classList.remove('hidden');
                filtersRow.classList.remove('has-teacher-filter');
                document.getElementById('topSubTitle').textContent = "إشراف الإدارة العامة";
                document.getElementById('listHeading').textContent = "📋 كل ما أرسلته المعلمات والأساتذة";
                document.getElementById('headerRoleBadge').textContent = `👑 ${currentUser.full_name}`;
                document.getElementById('adminNewName').value = currentUser.full_name;
                document.getElementById('adminNewUser').value = currentUser.username;
            } else {
                adminOnlyMenuItems.classList.add('hidden');
                btnAddClassInPublish.classList.add('hidden');
                btnAddTypeInPublish.classList.add('hidden');
                filterTeacherEl.classList.add('hidden');
                filtersRow.classList.add('has-teacher-filter');
                document.getElementById('topSubTitle').textContent = "بوابة الهيئة التعليمية";
                document.getElementById('listHeading').textContent = "📋 الدروس التي قمتِ بنشرها";
                document.getElementById('headerRoleBadge').textContent = `👩‍🏫 ${currentUser.full_name}`;
            }
            loadUsersList();
            loadTasks();
        } else {
            staffMenuItems.classList.add('hidden');
            adminOnlyMenuItems.classList.add('hidden');
            filterClassEl.classList.add('hidden');
            filterTeacherEl.classList.add('hidden');
            filtersRow.classList.add('has-teacher-filter');
            document.getElementById('topSubTitle').textContent = "مفكرة التلميذ";
            document.getElementById('listHeading').textContent = "📋 موادك ودروسك";

            const parsedSelf = parseStudentIdentity(currentUser.full_name);
            const displayStudentBadge = parsedSelf.number ? `🎓 #${parsedSelf.number} ${parsedSelf.cleanName}` : `🎓 ${parsedSelf.cleanName}`;

            if (currentUser.class_level) {
                chooseBox.classList.add('hidden');
                banner.classList.remove('hidden');
                document.getElementById('studentClassBadgeText').textContent = currentUser.class_level;
                document.getElementById('headerRoleBadge').textContent = displayStudentBadge;
                filtersRow.classList.remove('hidden');
                renderStudentCategoriesBar();
                loadTasks();
            } else {
                banner.classList.add('hidden');
                chooseBox.classList.remove('hidden');
                filtersRow.classList.add('hidden');
                document.getElementById('headerRoleBadge').textContent = displayStudentBadge;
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

    function getNextSequentialUsernameNum() {
        let maxNum = 1000;
        allUsersData.forEach(u => {
            const match = String(u.username || '').match(/^st(\d+)$/i);
            if (match) {
                const n = parseInt(match[1], 10);
                if (n > maxNum) maxNum = n;
            }
        });
        return maxNum + 1;
    }

    window.copyCredText = function(text, btn) {
        navigator.clipboard.writeText(text);
        const old = btn.textContent;
        btn.textContent = '✔️ تم';
        setTimeout(() => btn.textContent = old, 1200);
    };

    async function generateStudentsBatch(itemsArray, classLevel, triggerBtn, defaultBtnLabel) {
        if (!itemsArray.length) return;
        triggerBtn.disabled = true; triggerBtn.textContent = "...";
        let nextUserNum = getNextSequentialUsernameNum();
        const createdList = [];

        try {
            for (const item of itemsArray) {
                const seqUsername = 'st' + nextUserNum;
                const formattedNameWithNum = `[${item.studentNum}] ${item.name}`;
                const fd = new FormData();
                fd.append('action', 'quick_add_students');
                fd.append('student_names', formattedNameWithNum);
                fd.append('class_level', classLevel);
                fd.append('custom_username', seqUsername);

                const res = await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
                const data = await res.json();
                if (data.status === 'success' && data.created && data.created.length) {
                    createdList.push({
                        ...data.created[0],
                        studentNum: item.studentNum,
                        cleanName: item.name
                    });
                    nextUserNum++;
                }
            }

            if (createdList.length) {
                const box = document.getElementById('generatedStudentsResult');
                box.classList.remove('hidden');
                const siteUrl = window.location.origin + window.location.pathname;
                const targetLabel = classLevel !== 'none' ? `(${classLevel})` : '';
                box.innerHTML = `<div style="font-weight:800; color:#065f46; margin-bottom:0.35rem; font-size:0.76rem;">✅ تم التوليد ${targetLabel} برقم التلميذ:</div>` +
                    createdList.map(st => {
                        const copyStr = `رقم التلميذ: #${st.studentNum} | الاسم: ${st.cleanName} | اليوزر: ${st.username} | الباسورد: ${st.password}`;
                        const wa = encodeURIComponent(`🎓 *مفكرة معهد الجنوب*\nمرحباً *${st.cleanName}* (رقم التلميذ: #${st.studentNum})\n🔗 ${siteUrl}\n👤 اليوزر: ${st.username}\n🔑 الباسورد: ${st.password}`);
                        return `<div class="compact-row" style="background:#fff; border-radius:6px; margin-bottom:0.25rem; padding:0.3rem 0.5rem;">
                            <div class="row-info">
                                <span class="row-name"><span class="student-num-badge">#${st.studentNum}</span> ${st.cleanName}</span>
                                <span class="row-creds">اليوزر: <span class="code-pill">${st.username}</span> | الباس: <span class="code-pill">${st.password}</span></span>
                            </div>
                            <div class="row-actions">
                                <button type="button" class="btn-xs btn-copy" onclick="copyCredText('${copyStr}', this)">نسخ</button>
                                <a href="https://wa.me/?text=${wa}" target="_blank" class="btn-xs btn-wa">📲</a>
                            </div>
                        </div>`;
                    }).join('');
                await loadUsersList();
            }
        } catch (err) {
            alert("حدث خطأ أثناء التوليد.");
        } finally {
            triggerBtn.disabled = false; triggerBtn.textContent = defaultBtnLabel;
        }
    }

    document.getElementById('singleStudentForm').addEventListener('submit', async e => {
        e.preventDefault();
        const numInput = document.getElementById('singleStudentNumber');
        const nameInput = document.getElementById('singleStudentName');
        const fullName = nameInput.value.trim();
        const studentNum = numInput.value.trim() || String(getNextStudentNumber());
        const classLevel = document.getElementById('singleStudentClass').value;
        if (!fullName) return;

        await generateStudentsBatch([{ studentNum, name: fullName }], classLevel, document.getElementById('btnSingleGen'), '+ توليد');
        nameInput.value = '';
    });

    document.getElementById('bulkStudentForm').addEventListener('submit', async e => {
        e.preventDefault();
        const namesArea = document.getElementById('bulkStudentNames');
        const names = namesArea.value.split('\n').map(s => s.trim()).filter(Boolean);
        const classLevel = document.getElementById('bulkStudentClass').value;
        if (!names.length) return;

        let startNum = getNextStudentNumber();
        const items = names.map((name, idx) => ({
            studentNum: String(startNum + idx),
            name
        }));
        await generateStudentsBatch(items, classLevel, document.getElementById('btnBulkGen'), '⚡ توليد للجميع');
        namesArea.value = '';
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
        burgerDropdown.classList.add('hidden'); btnBurger.classList.remove('open');
        await fetch('api.php?action=logout', { credentials: 'same-origin' });
        currentUser = null; tasksData = []; routeUserByRole();
    });

    async function loadUsersList() {
        const res = await fetch('api.php?action=get_users', { credentials: 'same-origin' });
        const data = await res.json();
        allUsersData = (data.status === 'success' && data.users) ? data.users : [];
        const nextStNum = getNextStudentNumber();
        document.getElementById('nextSeqBadge').textContent = `رقم التلميذ التالي: #${nextStNum}`;
        document.getElementById('singleStudentNumber').value = nextStNum;
        renderUsersLists();
    }

    window.filterBySpecialtyPill = function(specKey) {
        const sel = document.getElementById('filterStudentClass');
        sel.value = (sel.value === specKey) ? 'all' : specKey;
        renderUsersLists();
    };

    function renderUsersLists() {
        const isAdmin = currentUser && currentUser.role === 'admin';
        const allowPassBtn = canChangePasswords();
        const siteUrl = window.location.origin + window.location.pathname;
        const teachers = allUsersData.filter(u => u.role === 'teacher');
        const students = allUsersData.filter(u => u.role === 'student');

        document.getElementById('menuStudentsCount').textContent = students.length;
        const menuTeachersBadge = document.getElementById('menuTeachersCount');
        const pendingTeachers = teachers.filter(u => u.status === 'pending');
        const notifDot = document.getElementById('pendingNotifDot');
        const teachersPendingPill = document.getElementById('teachersPendingPill');

        if (pendingTeachers.length > 0 && isAdmin) {
            notifDot.classList.remove('hidden');
            menuTeachersBadge.textContent = `${pendingTeachers.length} جديد`;
            menuTeachersBadge.classList.add('red');
            teachersPendingPill.classList.remove('hidden');
            teachersPendingPill.textContent = `${pendingTeachers.length} بانتظار التفعيل`;
        } else {
            notifDot.classList.add('hidden');
            menuTeachersBadge.textContent = teachers.length;
            menuTeachersBadge.classList.remove('red');
            teachersPendingPill.classList.add('hidden');
        }

        document.getElementById('teachersCountLabel').textContent = teachers.length;
        const tBox = document.getElementById('teachersListContainer');
        if (!teachers.length) {
            tBox.innerHTML = '<div class="empty-state">لا يوجد معلمات أو أساتذة مسجلون.</div>';
        } else {
            tBox.innerHTML = teachers.map((u, idx) => {
                const safePass = (u.plain_pass || '').replace(/'/g, "\\'");
                const safeName = (u.full_name || '').replace(/'/g, "\\'");
                return `<div class="compact-row ${u.status === 'pending' ? 'is-pending' : ''}">
                    <div class="row-info">
                        <span class="row-name">${idx + 1}. ${u.full_name} ${u.status === 'pending' ? '<span class="tag tag-red">⏳ جديد</span>' : ''}</span>
                        <span class="row-creds">اليوزر: <span class="code-pill">${u.username}</span>${isAdmin && u.plain_pass ? ` | الباس: <span class="code-pill">${u.plain_pass}</span>` : ''}</span>
                    </div>
                    <div class="row-actions">
                        ${allowPassBtn ? `<button type="button" class="btn-xs btn-pass" onclick="changeUserPassword(${u.id}, '${safeName}', '${safePass}')">🔑 باس</button>` : ''}
                        ${u.status === 'pending' && isAdmin ? `<button class="btn-xs btn-done is-done" onclick="approveUser(${u.id})">✔️ تفعيل</button>` : ''}
                        <button class="btn-xs btn-del" onclick="deleteUser(${u.id}, '${safeName}')">حذف</button>
                    </div>
                </div>`;
            }).join('');
        }

        const allGroupsCount = {};
        students.forEach(st => {
            const k = (st.class_level && st.class_level !== 'none') ? st.class_level : 'none';
            allGroupsCount[k] = (allGroupsCount[k] || 0) + 1;
        });
        const statsStrip = document.getElementById('specialtyStatsStrip');
        const statKeys = Object.keys(allGroupsCount);
        if (statKeys.length) {
            statsStrip.classList.remove('hidden');
            statsStrip.innerHTML = statKeys.map(k => {
                const label = k === 'none' ? 'غير محدد' : k;
                return `<button type="button" class="spec-stat-pill" onclick="filterBySpecialtyPill('${k}')">${label} <span>${allGroupsCount[k]}</span></button>`;
            }).join('');
        } else {
            statsStrip.classList.add('hidden');
        }

        const searchQ = (document.getElementById('searchStudentInput').value || '').trim().toLowerCase();
        const classQ = document.getElementById('filterStudentClass').value;

        const filteredStudents = students.filter(s => {
            const stClass = s.class_level || 'none';
            const matchName = !searchQ || s.full_name.toLowerCase().includes(searchQ) || s.username.toLowerCase().includes(searchQ);
            const matchClass = classQ === 'all' || stClass === classQ;
            return matchName && matchClass;
        });

        document.getElementById('studentsCountLabel').textContent = `${filteredStudents.length} تلميذ`;
        const groupedContainer = document.getElementById('studentsGroupedContainer');

        if (!filteredStudents.length) {
            groupedContainer.innerHTML = '<div class="empty-state">لا يوجد تلاميذ مسجلون في هذه الخانة بعد.</div>';
            return;
        }

        const groupsMap = {};
        filteredStudents.forEach(st => {
            const key = (st.class_level && st.class_level !== 'none') ? st.class_level : 'unassigned';
            if (!groupsMap[key]) groupsMap[key] = [];
            groupsMap[key].push(st);
        });

        const orderedKeys = Object.keys(groupsMap).sort((a, b) => {
            if (a === 'unassigned') return 1;
            if (b === 'unassigned') return -1;
            return a.localeCompare(b, 'ar');
        });

        groupedContainer.innerHTML = orderedKeys.map((key, gIdx) => {
            const groupStudents = groupsMap[key];
            const isUnassigned = key === 'unassigned';
            const groupLabel = isUnassigned ? '📌 غير محدد الاختصاص' : `⚡ ${key}`;
            const bodyId = `specGroupBody_${gIdx}`;

            const rowsHtml = groupStudents.map((u, idx) => {
                const parsed = parseStudentIdentity(u.full_name, idx + 1);
                const numBadge = `<span class="student-num-badge">#${parsed.number}</span>`;
                const safePass = (u.plain_pass || '').replace(/'/g, "\\'");
                const safeCleanName = (parsed.cleanName || '').replace(/'/g, "\\'");
                const wa = (isAdmin && u.plain_pass) ? encodeURIComponent(`🎓 *مفكرة معهد الجنوب*\nمرحباً *${parsed.cleanName}* (رقم التلميذ: #${parsed.number})\n🔗 ${siteUrl}\n👤 اليوزر: ${u.username}\n🔑 الباسورد: ${u.plain_pass}`) : '';
                const clsSel = `<select class="mini-select" title="نقل لاختصاص آخر" onchange="updateStudentClassByStaff(${u.id}, this.value)"><option value="none">بدون اختصاص</option>${filtersData.classes.map(c => `<option value="${c.filter_value}" ${u.class_level === c.filter_value ? 'selected' : ''}>${c.filter_value}</option>`).join('')}</select>`;
                return `<div class="compact-row">
                    <div class="row-info">
                        <span class="row-name">${numBadge} ${parsed.cleanName}</span>
                        <span class="row-creds">اليوزر: <span class="code-pill">${u.username}</span>${isAdmin && u.plain_pass ? ` | الباس: <span class="code-pill">${u.plain_pass}</span>` : ''}</span>
                    </div>
                    <div class="row-actions">
                        ${allowPassBtn ? `<button type="button" class="btn-xs btn-pass" onclick="changeUserPassword(${u.id}, '${safeCleanName}', '${safePass}')">🔑 باس</button>` : ''}
                        ${clsSel}
                        ${wa ? `<a href="https://wa.me/?text=${wa}" target="_blank" class="btn-xs btn-wa">📲</a>` : ''}
                        <button class="btn-xs btn-del" onclick="deleteUser(${u.id}, '${safeCleanName}')">حذف</button>
                    </div>
                </div>`;
            }).join('');

            return `<div class="specialty-group-card ${isUnassigned ? 'unassigned' : ''}">
                <div class="specialty-group-head" onclick="toggleAccordion('${bodyId}')">
                    <span class="specialty-title">${groupLabel}</span>
                    <div style="display:flex; align-items:center; gap:0.35rem;">
                        <span class="specialty-count">${groupStudents.length} تلميذ</span>
                        <span style="font-size:0.72rem; color:var(--muted);">▾</span>
                    </div>
                </div>
                <div class="specialty-group-body" id="${bodyId}">
                    ${rowsHtml}
                </div>
            </div>`;
        }).join('');
    }

    document.getElementById('searchStudentInput').addEventListener('input', renderUsersLists);
    document.getElementById('filterStudentClass').addEventListener('change', renderUsersLists);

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
                taskFileLabel.textContent = 'اختياري';
                taskFileBox.classList.remove('has-file');
                await loadDynamicFilters();
                loadTasks();
                switchSection('agendaSection');
            }
        } catch (err) { alert("حدث خطأ."); }
        finally { btn.disabled = false; btn.textContent = "🚀 نشر في المفكرة"; }
    });

    async function recordStudentView(taskId) {
        if (!currentUser || currentUser.role !== 'student') return;
        const key = `${currentUser.id || currentUser.username}_${taskId}`;
        if (recordedTaskViews.includes(key)) return;
        recordedTaskViews.push(key);
        localStorage.setItem('instituteRecordedTaskViews', JSON.stringify(recordedTaskViews));

        try {
            const fd = new FormData();
            fd.append('action', 'mark_task_seen');
            fd.append('task_id', taskId);
            await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        } catch (e) {}
    }

    window.toggleTaskViewers = function(taskId) {
        openViewersTaskIds[taskId] = !openViewersTaskIds[taskId];
        renderTasks();
    };

    function getTaskViewersList(task) {
        if (Array.isArray(task.seen_by)) return task.seen_by;
        if (Array.isArray(task.viewers)) return task.viewers;
        if (Array.isArray(task.views)) return task.views;
        return [];
    }

    async function loadTasks() {
        const list = document.getElementById('taskList');
        list.innerHTML = '<div class="empty-state">جاري التحميل...</div>';
        try {
            const res = await fetch('api.php?action=get_tasks', { credentials: 'same-origin' });
            const data = await res.json();
            if (data.status === 'success') {
                tasksData = data.tasks;
                if (currentUser && currentUser.role === 'admin') {
                    const fTeacher = document.getElementById('filterTeacher');
                    const prevVal = fTeacher.value;
                    const uniqueTeachers = [...new Set(tasksData.map(t => t.teacher_name).filter(Boolean))];
                    fTeacher.innerHTML = '<option value="all">👩‍🏫 كل المعلمات والأساتذة</option>' +
                        uniqueTeachers.map(name => `<option value="${name}">👩‍🏫 ${name}</option>`).join('');
                    if (uniqueTeachers.includes(prevVal)) fTeacher.value = prevVal;
                }
                if (currentUser && currentUser.role === 'student') {
                    syncStudentSubjectsAndNotifications(tasksData);
                    renderStudentCategoriesBar();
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
        const isStaff = isAdmin || currentUser.role === 'teacher';

        const fClass = isStudent ? currentUser.class_level : document.getElementById('filterClass').value;
        const fType = document.getElementById('filterType').value;
        const fTeacher = isAdmin ? document.getElementById('filterTeacher').value : 'all';
        const fSub = document.getElementById('filterSubject').value.trim().toLowerCase();
        const fDate = document.getElementById('filterDate').value;
        const seenIds = isStudent ? getSeenTaskIdsForStudent() : [];

        const filtered = tasksData.filter(t =>
            (fClass === 'all' || t.class_level === fClass) &&
            (!isStudent || selectedStudentCategory === 'all' || (t.subject_name || '').trim() === selectedStudentCategory) &&
            (fType === 'all' || t.task_type === fType) &&
            (fTeacher === 'all' || t.teacher_name === fTeacher) &&
            (!fSub || t.subject_name.toLowerCase().includes(fSub) || t.description.toLowerCase().includes(fSub)) &&
            (!fDate || t.due_date === fDate)
        );

        counterBadge.textContent = `${filtered.length} منشور`;
        if (!filtered.length) { list.innerHTML = '<div class="empty-state">لا توجد واجبات أو دروس مطابقة حالياً 📭</div>'; return; }

        if (isStudent) {
            filtered.forEach(t => recordStudentView(t.id));
        }

        list.innerHTML = filtered.map(task => {
            const isDone = completedIds.includes(String(task.id));
            const isUnread = isStudent && !seenIds.includes(String(task.id));
            const hasImg = task.file_path && /\.(jpg|jpeg|png|webp|gif)$/i.test(task.file_path);
            const isExam = task.task_type.includes('امتحان');
            const tagColor = isExam ? 'tag-red' : 'tag-blue';
            const sentTime = task.created_at ? task.created_at.slice(0, 16) : '';
            const waText = encodeURIComponent(`📚 *معهد الجنوب - ${task.task_type}*\n🎓 الاختصاص: ${task.class_level}\n📖 المادة: ${task.subject_name}\n📅 الموعد: ${task.due_date}\n📝 ${task.description}`);

            const viewersArr = getTaskViewersList(task);
            const viewsCount = typeof task.views_count === 'number' ? task.views_count : viewersArr.length;
            const isViewersOpen = !!openViewersTaskIds[task.id];

            const viewersHtml = isStaff && isViewersOpen ? `
                <div class="viewers-box">
                    <div class="viewers-title">👁️ التلاميذ الذين شاهدوا هذا المنشور (${viewsCount}):</div>
                    ${viewersArr.length ? viewersArr.map(v => {
                        const vName = v.full_name || v.student_name || v.name || 'تلميذ';
                        const vTime = v.seen_at || v.viewed_at || v.created_at || '';
                        const p = parseStudentIdentity(vName);
                        return `<div class="viewer-item">
                            <span>${p.number ? `<span class="student-num-badge">#${p.number}</span>` : ''} <strong>${p.cleanName}</strong></span>
                            <span style="color:var(--muted);">${vTime ? String(vTime).slice(0, 16) : 'شوهد'}</span>
                        </div>`;
                    }).join('') : '<div style="font-size:0.71rem; color:var(--muted);">لم يسجّل أي تلميذ مشاهدة بعد.</div>'}
                </div>
            ` : '';

            return `<div class="task-card ${isExam ? 'is-exam' : ''} ${isDone && !isStaff ? 'completed' : ''} ${isUnread ? 'is-unread-student' : ''}" onclick="recordStudentView(${task.id}); ${isStudent ? `markTaskReadForStudent(${task.id})` : ''}">
                <div class="task-top">
                    <div class="tags">
                        ${isUnread ? '<span class="tag tag-new-alert">🔔 جديد</span>' : ''}
                        <span class="tag ${tagColor}">${task.task_type}</span>
                        <span class="tag tag-gray">${task.class_level}</span>
                        <span class="tag tag-teacher">👩‍🏫 ${task.teacher_name}</span>
                    </div>
                    <span style="font-size:0.68rem; font-weight:700; color:var(--muted);">📅 ${task.due_date}</span>
                </div>
                <div class="task-subject">${task.subject_name}</div>
                <div class="task-body">${task.description}</div>
                ${task.file_path ? (hasImg ? `<a href="${task.file_path}" target="_blank"><img src="${task.file_path}" class="task-img"></a>` : `<a href="${task.file_path}" target="_blank" class="btn-xs btn-file">📄 ${task.file_name || 'تحميل المرفق'}</a>`) : ''}
                ${task.attachment_url ? `<a href="${task.attachment_url}" target="_blank" class="btn-xs btn-file">🔗 فتح الرابط</a>` : ''}
                <div class="task-footer">
                    <span>🕒 نُشر: ${sentTime}</span>
                    <div class="task-btns" onclick="event.stopPropagation()">
                        ${isStaff ? `<button type="button" class="btn-xs btn-views" onclick="toggleTaskViewers(${task.id})">👁️ المشاهدات (${viewsCount})</button>` : ''}
                        ${!isStaff ? `<button class="btn-xs btn-done ${isDone ? 'is-done' : ''}" onclick="toggleComplete(${task.id})">${isDone ? '✔️ منجز' : '⬜ إنجاز'}</button>` : ''}
                        <a href="https://wa.me/?text=${waText}" target="_blank" class="btn-xs btn-wa">📲 مشاركة</a>
                        ${isStaff ? `<button class="btn-xs btn-del" onclick="deleteTask(${task.id})">حذف</button>` : ''}
                    </div>
                </div>
                ${viewersHtml}
            </div>`;
        }).join('');
    }

    checkSession();
</script>
    <footer style="text-align:center; font-size:0.7rem; color:#64748b; margin-top:0.8rem; font-weight:700; line-height:1.5;">
    <div>The Programmer: Ali Hassan Nasr El Dine — Haddad TS</div>
    <div>معهد الجنوب • The Programmer: Ali Hassan Nasr El Dine — TS Management and Marketing</div>
</footer>

</body>
</html>
