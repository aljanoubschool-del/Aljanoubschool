<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المفكرة الإلكترونية - معهد الجنوب</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap');
        :root {
            --primary: #075e54;
            --primary-dark: #054640;
            --wa-teal: #128c7e;
            --wa-green: #25d366;
            --wa-bubble-in: #ffffff;
            --wa-bubble-out: #d9fdd3;
            --wa-bg: #efeae2;
            --accent: #0284c7;
            --accent-dark: #0369a1;
            --accent-soft: #e0f2fe;
            --accent-border: #bae6fd;
            --bg: #dadbd3;
            --card: #ffffff;
            --border: #e2e8f0;
            --text: #111b21;
            --muted: #667781;
            --success: #16a34a;
            --danger: #dc2626;
            --warning: #f59e0b;
            --cover-bg: linear-gradient(145deg, #075e54 0%, #053b35 100%);
            --paper: #fffdf8;
            --ruled: #e7eef7;
            --margin-line: #f59e0b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Cairo', sans-serif; }
        html, body { height: 100%; }
        body {
            background: var(--bg);
            color: var(--text);
            font-size: 13px;
            line-height: 1.45;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
        }

        .topbar { background: var(--primary); color: #fff; padding: 0.52rem 0.9rem; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 8px rgba(0,0,0,0.14); flex-shrink: 0; }
        .topbar-inner { max-width: 100%; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; position: relative; }
        .brand { display: flex; align-items: center; gap: 0.5rem; }
        .brand-logo { width: 32px; height: 32px; background: var(--wa-green); color: #062e29; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.95rem; font-weight: 800; flex-shrink: 0; }
        .brand-title { font-size: 0.95rem; font-weight: 800; line-height: 1.15; }
        .brand-sub { font-size: 0.65rem; color: rgba(255,255,255,0.8); }

        .user-controls { display: flex; align-items: center; gap: 0.45rem; position: relative; }
        .user-badge { background: rgba(255,255,255,0.16); padding: 0.18rem 0.58rem; border-radius: 20px; font-size: 0.7rem; font-weight: 700; max-width: 165px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .btn-burger {
            width: 34px; height: 34px; border-radius: 50%;
            background: rgba(255,255,255,0.16); color: #fff;
            border: 1px solid rgba(255,255,255,0.22);
            font-size: 1.15rem; font-weight: 800; line-height: 1;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; position: relative;
        }
        .btn-burger.open { background: var(--wa-teal); border-color: #fff; }
        .notif-dot { position: absolute; top: -2px; right: -2px; width: 9px; height: 9px; background: #ef4444; border-radius: 50%; border: 2px solid var(--primary); }

        .dropdown-menu {
            position: absolute; top: 42px; left: 0; width: 245px;
            background: #fff; border-radius: 12px;
            box-shadow: 0 12px 30px rgba(17, 27, 33, 0.24);
            border: 1px solid var(--border); padding: 0.35rem; z-index: 200;
        }
        .menu-item {
            width: 100%; display: flex; align-items: center; justify-content: space-between;
            padding: 0.52rem 0.7rem; border: none; background: transparent;
            border-radius: 8px; font-size: 0.8rem; font-weight: 700; color: var(--text);
            cursor: pointer; text-align: right; margin-bottom: 0.1rem;
        }
        .menu-item:hover { background: #f0f2f5; }
        .menu-item.active { background: #e7f8ee; color: var(--primary-dark); }
        .menu-divider { height: 1px; background: var(--border); margin: 0.3rem 0; }
        .menu-item.danger { color: var(--danger); }
        .badge-count { background: #e2e8f0; color: var(--text); font-size: 0.66rem; padding: 0.05rem 0.45rem; border-radius: 10px; font-weight: 800; }
        .badge-count.red { background: var(--danger); color: #fff; }

        .container {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0.4rem 0.5rem;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            min-height: calc(100dvh - 52px);
        }
        .container > div:not(.hidden) {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
        }

        .card { background: var(--card); border-radius: 12px; padding: 0.85rem; box-shadow: 0 2px 10px rgba(17, 27, 33, 0.06); border: 1px solid var(--border); margin-bottom: 0.75rem; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.65rem; padding-bottom: 0.45rem; border-bottom: 1px solid #f0f2f5; gap: 0.4rem; flex-wrap: wrap; }
        .card-title { font-size: 0.92rem; font-weight: 800; color: var(--text); }
        .stats-pill { font-size: 0.68rem; font-weight: 700; background: #f0f2f5; color: var(--muted); padding: 0.15rem 0.55rem; border-radius: 20px; }

        .wa-chat-shell {
            display: grid;
            grid-template-columns: 295px 1fr;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(17, 27, 33, 0.12);
            border: 1px solid #d1d7db;
            flex: 1 1 auto;
            min-height: calc(100dvh - 66px);
            height: calc(100dvh - 66px);
        }
        .wa-chat-shell.student-chat-only {
            grid-template-columns: 1fr;
            height: auto;
            min-height: calc(100dvh - 76px);
        }
        .wa-sidebar {
            background: #fff;
            border-left: 1px solid #e9edef;
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
        }
        .wa-sidebar-head {
            background: #f0f2f5;
            padding: 0.55rem 0.7rem;
            border-bottom: 1px solid #e9edef;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            flex-shrink: 0;
        }
        .wa-sidebar-title { font-size: 0.82rem; font-weight: 800; color: var(--text); display: flex; justify-content: space-between; align-items: center; }
        .wa-chat-list { overflow-y: auto; flex: 1 1 auto; }
        .wa-chat-item {
            padding: 0.52rem 0.7rem;
            border-bottom: 1px solid #f0f2f5;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.55rem;
            transition: background 0.12s ease;
        }
        .wa-chat-item:hover { background: #f5f6f6; }
        .wa-chat-item.active { background: #e9edef; }
        .wa-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--wa-teal); color: #fff;
            font-weight: 800; font-size: 0.74rem;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .wa-chat-meta { flex: 1; min-width: 0; }
        .wa-chat-top { display: flex; justify-content: space-between; align-items: center; gap: 0.25rem; }
        .wa-chat-name { font-size: 0.78rem; font-weight: 800; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .wa-unread-pill { background: var(--wa-green); color: #062e29; font-size: 0.63rem; font-weight: 800; padding: 0.02rem 0.42rem; border-radius: 10px; }

        .class-group-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0.68rem;
            background: #f1f5f9;
            border-bottom: 1px solid #e2e8f0;
            cursor: pointer;
            font-size: 0.77rem;
            font-weight: 800;
            color: var(--text);
            user-select: none;
        }
        .class-group-head:hover { background: #e2e8f0; }
        .class-subj-item {
            padding: 0.4rem 1.05rem 0.4rem 0.68rem;
            border-bottom: 1px solid #f1f5f9;
            background: #fcfcfd;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.3rem;
        }
        .class-subj-item:hover { background: #f5f6f6; }
        .class-subj-item.active { background: #e9edef; }

        .wa-main-pane {
            position: relative;
            display: flex;
            flex-direction: column;
            background-color: var(--wa-bg);
            background-image: radial-gradient(rgba(17, 27, 33, 0.045) 1px, transparent 0);
            background-size: 18px 18px;
            height: 100%;
            overflow: hidden;
        }
        .wa-chat-shell.student-chat-only .wa-main-pane {
            height: auto;
            min-height: calc(100dvh - 76px);
            overflow: visible;
        }
        .wa-room-header {
            background: #f0f2f5;
            padding: 0.55rem 0.75rem;
            border-bottom: 1px solid #d1d7db;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
            flex-shrink: 0;
        }
        .wa-room-info { display: flex; align-items: center; gap: 0.5rem; }
        .wa-back-mobile {
            display: none;
            background: var(--primary); color: #fff; border: none;
            border-radius: 7px; padding: 0.25rem 0.55rem; font-size: 0.72rem; font-weight: 800; cursor: pointer;
        }
        .wa-room-title { font-size: 0.86rem; font-weight: 800; color: var(--text); }
        .wa-room-sub { font-size: 0.67rem; color: var(--muted); font-weight: 700; }

        .wa-messages-area {
            flex: 1 1 auto;
            overflow-y: auto;
            padding: 0.75rem 0.85rem 4.6rem 0.85rem;
            display: flex;
            flex-direction: column;
            gap: 0.55rem;
        }
        .wa-chat-shell.student-chat-only .wa-messages-area {
            flex: 0 1 auto;
            min-height: 240px;
            max-height: 68dvh;
        }

        .wa-bubble {
            width: 100%;
            max-width: 680px;
            align-self: flex-start;
            background: var(--wa-bubble-in);
            border-radius: 10px 0 10px 10px;
            padding: 0.6rem 0.78rem;
            box-shadow: 0 1px 2px rgba(11, 20, 26, 0.13);
            border: 1px solid rgba(0,0,0,0.05);
            position: relative;
            transition: background 0.15s ease;
        }
        .wa-bubble.own-msg { background: var(--wa-bubble-out); }
        .wa-bubble.is-exam { border-right: 4px solid var(--danger); }
        .wa-bubble.is-unread-bubble { background: #f0fdf4; box-shadow: 0 2px 8px rgba(22, 163, 74, 0.16); }
        .wa-bubble.completed-bubble { opacity: 0.65; }
        .wa-bubble-sender {
            font-size: 0.73rem; font-weight: 800; color: var(--primary);
            margin-bottom: 0.22rem; display: flex; align-items: center; justify-content: space-between; gap: 0.4rem; flex-wrap: wrap;
        }

        .student-chat-toolbar {
            background: #f8fafc;
            border-bottom: 1px solid #d1d7db;
            padding: 0.45rem 0.7rem;
            flex-shrink: 0;
        }

        .fab-compose-btn {
            position: absolute;
            bottom: 16px;
            left: 16px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: none;
            background: var(--wa-teal);
            color: #fff;
            font-size: 1.35rem;
            font-weight: 800;
            line-height: 1;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(7, 94, 84, 0.35);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            z-index: 25;
            transition: transform 0.14s ease, background 0.14s ease;
        }
        .fab-compose-btn:hover { background: var(--primary-dark); transform: scale(1.04); }
        .fab-compose-btn.open { background: var(--danger); transform: rotate(45deg); }

        .mini-compose-popover {
            position: absolute;
            bottom: 68px;
            left: 16px;
            width: 340px;
            max-width: calc(100% - 32px);
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            box-shadow: 0 12px 28px rgba(17, 27, 33, 0.24);
            padding: 0.65rem;
            z-index: 30;
            max-height: 75dvh;
            overflow-y: auto;
        }
        .mini-compose-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.45rem;
            padding-bottom: 0.3rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.78rem;
            font-weight: 800;
            color: var(--primary-dark);
        }
        .mini-compose-close {
            background: #f1f5f9;
            color: var(--text);
            border: none;
            border-radius: 6px;
            width: 22px;
            height: 22px;
            font-size: 0.75rem;
            font-weight: 800;
            cursor: pointer;
        }
        .mini-compose-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.32rem; margin-bottom: 0.35rem; }
        .mini-compose-actions { display: flex; justify-content: flex-end; gap: 0.35rem; margin-top: 0.4rem; }

        @media (max-width: 720px) {
            .wa-chat-shell:not(.student-chat-only) {
                grid-template-columns: 1fr;
                min-height: calc(100dvh - 62px);
                height: calc(100dvh - 62px);
            }
            .wa-chat-shell.student-chat-only {
                min-height: calc(100dvh - 62px);
                height: auto;
            }
            .wa-sidebar { height: 100%; }
            .wa-main-pane { height: 100%; }
            .wa-chat-shell.student-chat-only .wa-main-pane { height: auto; }
            .wa-chat-shell:not(.student-chat-only).mobile-room-open .wa-sidebar { display: none; }
            .wa-chat-shell:not(.student-chat-only):not(.mobile-room-open) .wa-main-pane { display: none; }
            .wa-back-mobile { display: inline-flex; align-items: center; }
            .wa-bubble { max-width: 100%; }
        }

        .btn-reuse-last {
            background: var(--accent-soft);
            color: var(--accent-dark);
            border: 1px solid var(--accent-border);
            border-radius: 8px;
            padding: 0.2rem 0.55rem;
            font-size: 0.69rem;
            font-weight: 800;
            cursor: pointer;
        }
        .btn-reuse-last:hover { background: #dbeafe; }

        .suggested-subjects-row { display: flex; flex-wrap: wrap; gap: 0.25rem; margin-top: 0.28rem; }
        .subj-quick-chip {
            background: #f8fafc; color: var(--text); border: 1px solid #cbd5e1;
            border-radius: 14px; padding: 0.06rem 0.45rem; font-size: 0.65rem; font-weight: 700; cursor: pointer;
        }
        .subj-quick-chip:hover { background: #e7f8ee; border-color: var(--wa-teal); color: var(--primary-dark); }

        .student-notif-banner {
            background: linear-gradient(135deg, #e7f8ee 0%, #d1fae5 100%);
            border: 1px solid #86efac; color: #064e3b; border-radius: 10px;
            padding: 0.42rem 0.65rem; margin-bottom: 0.45rem;
            display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
            font-size: 0.73rem; font-weight: 800;
        }
        .btn-mark-all-read { background: var(--primary); color: #fff; border: none; border-radius: 7px; padding: 0.2rem 0.55rem; font-size: 0.68rem; font-weight: 700; cursor: pointer; white-space: nowrap; }

        .subject-categories-bar { display: flex; gap: 0.32rem; overflow-x: auto; padding-bottom: 0.25rem; margin-bottom: 0.4rem; scrollbar-width: thin; }
        .subject-cat-btn {
            background: #ffffff; color: var(--text); border: 1px solid #cbd5e1; border-radius: 20px;
            padding: 0.22rem 0.62rem; font-size: 0.71rem; font-weight: 800; cursor: pointer; white-space: nowrap;
            display: inline-flex; align-items: center; gap: 0.3rem; transition: all 0.14s ease;
        }
        .subject-cat-btn.active { background: var(--primary); color: #fff; border-color: var(--primary); }
        .cat-alert-badge { background: var(--danger); color: #fff; font-size: 0.62rem; font-weight: 800; padding: 0.02rem 0.38rem; border-radius: 10px; }

        .tag-new-alert { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }

        .filters-compact { display: grid; grid-template-columns: 1fr 1fr; gap: 0.35rem; }
        input, select, textarea {
            width: 100%; height: 34px; padding: 0.2rem 0.55rem;
            border: 1px solid #cbd5e1; border-radius: 8px;
            font-size: 0.76rem; background: #fff; color: var(--text); outline: none;
        }
        textarea { height: auto; min-height: 48px; padding: 0.36rem 0.55rem; resize: vertical; }
        input:focus, select:focus, textarea:focus { border-color: var(--wa-teal); }

        .input-row { display: flex; gap: 0.25rem; align-items: center; }
        .btn-mini { background: #e2e8f0; color: var(--text); border: none; border-radius: 8px; padding: 0 0.5rem; font-weight: 700; font-size: 0.72rem; cursor: pointer; white-space: nowrap; height: 34px; }

        .file-picker-box {
            display: flex; align-items: center; justify-content: space-between;
            gap: 0.35rem; height: 34px; padding: 0.15rem 0.45rem;
            border: 1px dashed #94a3b8; border-radius: 8px; background: #fff; cursor: pointer;
        }
        .file-picker-box.has-file { background: #e7f8ee; border-color: var(--wa-teal); border-style: solid; }
        .file-picker-label { font-size: 0.69rem; font-weight: 700; color: var(--text); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .file-picker-tag { background: var(--wa-teal); color: #fff; font-size: 0.64rem; font-weight: 700; padding: 0.08rem 0.38rem; border-radius: 6px; flex-shrink: 0; }
        .hidden-file-input { display: none; }

        .quick-gen-bar { display: grid; grid-template-columns: 82px 1.3fr 1fr auto; gap: 0.35rem; align-items: center; }
        @media (max-width: 520px) { .quick-gen-bar { grid-template-columns: 85px 1fr; } }
        .btn-gen-sm {
            height: 34px; padding: 0 0.8rem; border: none; border-radius: 8px;
            background: var(--wa-teal); color: #fff; font-size: 0.75rem; font-weight: 700;
            cursor: pointer; white-space: nowrap; display: inline-flex; align-items: center; justify-content: center; gap: 0.25rem;
        }
        .btn-gen-sm:hover { background: var(--primary-dark); }
        .mode-toggle-link {
            background: #e7f8ee; color: var(--primary-dark); border: 1px solid #86efac;
            padding: 0.15rem 0.5rem; border-radius: 6px; font-size: 0.7rem; font-weight: 700; cursor: pointer;
        }

        .student-num-badge {
            display: inline-block; background: #e7f8ee; color: var(--primary-dark);
            font-family: monospace; font-size: 0.71rem; font-weight: 800;
            padding: 0.04rem 0.38rem; border-radius: 5px; margin-left: 0.25rem; border: 1px solid #86efac;
        }

        .spec-summary-strip { display: flex; gap: 0.35rem; flex-wrap: wrap; margin-bottom: 0.65rem; padding-bottom: 0.55rem; border-bottom: 1px dashed #e2e8f0; }

        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0.55rem; margin-bottom: 0.55rem; }
        .form-group { display: flex; flex-direction: column; margin-bottom: 0.5rem; }
        label { font-size: 0.74rem; font-weight: 700; color: var(--text); margin-bottom: 0.2rem; }
        .btn { width: 100%; height: 38px; border: none; border-radius: 8px; font-size: 0.82rem; font-weight: 700; cursor: pointer; }
        .btn-compact { width: auto; height: 34px; padding: 0 0.9rem; border: none; border-radius: 8px; font-size: 0.76rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 0.25rem; }
        .btn-primary { background: var(--wa-teal); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-dark { background: var(--primary); color: #fff; }

        .login-wrap {
            width: 100%;
            max-width: 100%;
            flex: 1 1 auto;
            margin: 0;
            display: flex;
            flex-direction: column;
        }
        .realistic-notebook {
            flex: 1 1 auto;
            width: 100%;
            min-height: 100%;
            background: var(--cover-bg);
            border-radius: 14px;
            padding: 0.8rem 0.75rem 0.8rem 1.4rem;
            position: relative;
            box-shadow: 0 18px 34px rgba(15, 23, 42, 0.22), inset -3px 0 6px rgba(0, 0, 0, 0.28);
            border: 1px solid rgba(255, 255, 255, 0.12);
            display: flex;
            flex-direction: column;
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
            position: relative;
            flex: 1 1 auto;
            width: 100%;
            min-height: 100%;
            background-color: var(--paper);
            background-image: repeating-linear-gradient(to bottom, transparent 0px, transparent 27px, var(--ruled) 27px, var(--ruled) 28px);
            border-radius: 10px 4px 4px 10px;
            padding: 1.2rem 1.35rem 1rem 1.1rem;
            box-shadow: -2px 2px 8px rgba(0, 0, 0, 0.18);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .notebook-inner-sheet::before {
            content: ""; position: absolute; top: 0; bottom: 0; right: 26px; width: 1.5px;
            background: var(--margin-line); opacity: 0.55; pointer-events: none; border-radius: 10px 4px 4px 10px;
        }

        .cover-label-tag,
        .notebook-inner-sheet .auth-switch,
        .notebook-inner-sheet form,
        .notebook-sheet-foot {
            position: relative;
            width: 100%;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .cover-label-tag {
            background: #fef9c3; color: #422006; border: 1px solid #fde047;
            border-radius: 10px; padding: 0.7rem 0.85rem; text-align: center; margin-bottom: 0.85rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.06);
        }
        .cover-label-tag h1 { font-size: 1.12rem; font-weight: 800; line-height: 1.25; }
        .cover-label-tag p { font-size: 0.74rem; color: #713f12; font-weight: 600; margin-top: 0.15rem; }

        .notebook-inner-sheet .auth-switch {
            display: flex; gap: 0.35rem; margin-bottom: 0.85rem;
            background: rgba(241, 245, 249, 0.92); padding: 0.25rem; border-radius: 9px; border: 1px solid #e2e8f0;
        }
        .notebook-inner-sheet .auth-switch button {
            flex: 1; padding: 0.42rem; border: none; background: transparent;
            border-radius: 7px; font-weight: 700; font-size: 0.78rem; color: var(--muted); cursor: pointer;
        }
        .notebook-inner-sheet .auth-switch button.active { background: #fff; color: var(--text); box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .notebook-inner-sheet .form-group { margin-bottom: 0.65rem; }
        .notebook-inner-sheet input { background: rgba(255, 255, 255, 0.95); height: 38px; }
        .notebook-sheet-foot {
            margin-top: 1rem; padding-top: 0.5rem;
            border-top: 1px solid #e2e8f0; text-align: center; font-size: 0.68rem; color: var(--muted); font-weight: 600;
        }

        .auth-feedback {
            margin-top: 0.55rem;
            padding: 0.42rem 0.6rem;
            border-radius: 8px;
            font-size: 0.76rem;
            font-weight: 700;
            text-align: center;
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .teacher-classes-picker {
            display: flex; flex-wrap: wrap; gap: 0.3rem; max-height: 110px; overflow-y: auto;
            padding: 0.4rem; background: rgba(255, 255, 255, 0.92); border: 1px solid #cbd5e1; border-radius: 8px;
        }
        .class-check-chip {
            display: inline-flex; align-items: center; gap: 0.25rem; font-size: 0.69rem; font-weight: 700;
            background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 14px; padding: 0.12rem 0.48rem; cursor: pointer; user-select: none;
        }
        .class-check-chip input { width: auto; height: auto; margin: 0; cursor: pointer; }

        .tags { display: flex; gap: 0.25rem; flex-wrap: wrap; align-items: center; }
        .tag { padding: 0.06rem 0.42rem; border-radius: 12px; font-size: 0.65rem; font-weight: 700; }
        .tag-blue { background: #e0f2fe; color: #0369a1; }
        .tag-gray { background: #f0f2f5; color: #334155; }
        .tag-red { background: #fee2e2; color: #991b1b; }
        .tag-teacher { background: #fef3c7; color: #92400e; }

        .task-subject { font-size: 0.88rem; font-weight: 800; color: var(--text); margin-bottom: 0.22rem; }
        .task-body { font-size: 0.8rem; color: #1f2937; white-space: pre-line; margin-bottom: 0.42rem; background: rgba(255,255,255,0.72); padding: 0.36rem 0.52rem; border-radius: 6px; }
        .task-img { max-width: 100%; max-height: 165px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 0.35rem; display: block; }
        .task-footer {
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.3rem;
            padding-top: 0.32rem; border-top: 1px solid rgba(0,0,0,0.06); font-size: 0.68rem; color: var(--muted);
        }
        .task-btns { display: flex; gap: 0.25rem; flex-wrap: wrap; }
        .btn-xs {
            padding: 0.18rem 0.48rem; border-radius: 6px; font-size: 0.68rem; font-weight: 700;
            border: none; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 0.18rem;
        }
        .btn-pass { background: #fef3c7; color: #92400e; }
        .btn-views { background: #f3e8ff; color: #6b21a8; }
        .btn-done { background: #f1f5f9; color: var(--text); }
        .btn-done.is-done { background: var(--success); color: #fff; }
        .btn-del { background: #fee2e2; color: var(--danger); }
        .btn-file { background: #e0f2fe; color: #0369a1; margin-bottom: 0.3rem; }

        .viewers-box { margin-top: 0.45rem; background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 8px; padding: 0.4rem 0.55rem; }
        .viewers-title { font-size: 0.72rem; font-weight: 800; color: #6b21a8; margin-bottom: 0.25rem; }
        .viewer-item { display: flex; justify-content: space-between; align-items: center; gap: 0.3rem; padding: 0.2rem 0; border-bottom: 1px dashed #e9d5ff; font-size: 0.71rem; }
        .viewer-item:last-child { border-bottom: none; }

        .specialty-group-card {
            border: 1px solid #cbd5e1; border-right: 4px solid var(--wa-teal);
            border-radius: 9px; background: #fff; margin-bottom: 0.6rem; overflow: hidden;
        }
        .specialty-group-card.unassigned { border-right-color: var(--warning); }
        .specialty-group-head {
            background: #f8fafc; padding: 0.45rem 0.7rem; display: flex; justify-content: space-between;
            align-items: center; cursor: pointer; border-bottom: 1px solid #e2e8f0; user-select: none;
        }
        .specialty-title { font-size: 0.81rem; font-weight: 800; color: var(--text); }
        .specialty-count { background: var(--wa-teal); color: #fff; font-size: 0.66rem; font-weight: 700; padding: 0.06rem 0.45rem; border-radius: 10px; }
        .specialty-group-card.unassigned .specialty-count { background: var(--warning); color: #0f172a; }
        .specialty-group-body { padding: 0.25rem 0.5rem; }

        .compact-row {
            display: flex; justify-content: space-between; align-items: center; gap: 0.35rem;
            padding: 0.38rem 0.3rem; border-bottom: 1px solid #f1f5f9; flex-wrap: wrap;
        }
        .compact-row:last-child { border-bottom: none; }
        .compact-row.is-pending { background: #fffbeb; border-radius: 6px; padding: 0.38rem 0.5rem; }
        .row-info { display: flex; flex-direction: column; min-width: 130px; }
        .row-name { font-weight: 800; font-size: 0.79rem; color: var(--text); display: flex; align-items: center; flex-wrap: wrap; gap: 0.2rem; }
        .row-creds { font-size: 0.69rem; color: var(--muted); }
        .code-pill { font-family: monospace; background: #e2e8f0; padding: 0.05rem 0.32rem; border-radius: 4px; font-weight: 700; color: #0f172a; }
        .row-actions { display: flex; gap: 0.25rem; align-items: center; }
        .mini-select { width: auto; height: 25px; padding: 0 0.3rem; font-size: 0.69rem; border-radius: 6px; max-width: 130px; }

        .cred-result { background: #ecfdf5; border: 1px solid #a7f3d0; padding: 0.5rem; border-radius: 8px; margin-top: 0.55rem; }
        .chip { display: inline-flex; align-items: center; gap: 0.25rem; background: #f1f5f9; padding: 0.2rem 0.55rem; border-radius: 12px; font-size: 0.72rem; font-weight: 700; margin: 0.15rem; border: 1px solid #e2e8f0; }
        .chip button { border: none; background: none; color: var(--danger); font-weight: 800; cursor: pointer; font-size: 0.85rem; }
        .empty-state { text-align: center; padding: 1rem 0.5rem; color: var(--muted); font-size: 0.76rem; }
        .hidden { display: none !important; }

        .site-footer-credit {
            text-align: center; font-size: 0.68rem; color: #4b5563;
            padding: 0.25rem 0.5rem; font-weight: 700; line-height: 1.4; flex-shrink: 0;
        }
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
                        <span>📋 الاختصاصات والمنشورات</span>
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
                <span class="spiral-ring"></span><span class="spiral-ring"></span><span class="spiral-ring"></span><span class="spiral-ring"></span>
                <span class="spiral-ring"></span><span class="spiral-ring"></span><span class="spiral-ring"></span><span class="spiral-ring"></span>
            </div>

            <div class="notebook-inner-sheet" id="notebookSheet">
                <div>
                    <div class="cover-label-tag">
                        <h1>مفكرة معهد الجنوب</h1>
                        <p>دروس • فروض • إعلانات</p>
                    </div>

                    <div class="auth-switch">
                        <button type="button" class="active" id="tabLogin">تسجيل الدخول</button>
                        <button type="button" id="tabRegister">طلب حساب معلمة / أستاذ</button>
                    </div>

                    <form id="loginForm">
                        <div class="form-group"><label>اسم المستخدم</label><input type="text" name="username" placeholder="أدخل اسم المستخدم" required></div>
                        <div class="form-group"><label>كلمة المرور</label><input type="password" name="password" placeholder="••••••••" required></div>
                        <button type="submit" class="btn btn-primary" id="btnLoginSubmit">دخول</button>
                        <div id="loginErrorMsg" class="auth-feedback hidden"></div>
                    </form>

                    <form id="registerForm" class="hidden">
                        <div class="form-group"><label>الاسم الكامل للمعلمة / الأستاذ</label><input type="text" name="full_name" placeholder="مثال: أ. سارة محمد" required></div>
                        <div class="form-group"><label>اسم المستخدم</label><input type="text" name="username" placeholder="اختر اسم مستخدم" required></div>
                        <div class="form-group"><label>كلمة المرور</label><input type="password" name="password" placeholder="اختر كلمة مرور" required></div>
                        <div class="form-group">
                            <label>الصفوف / الاختصاصات التي تدرّسها (طلب للمدير)</label>
                            <div id="registerTeacherClassesPicker" class="teacher-classes-picker"></div>
                        </div>
                        <div class="form-group" id="registerTeacherSubjectsGroup">
                            <label>المواد التي تدرّسها (تظهر فوراً عند التلاميذ)</label>
                            <input type="text" id="registerTeacherSubjects" name="taught_subjects" placeholder="مثال: محاسبة، تسويق، إعلان" required>
                            <div id="registerTeacherSubjectsChips" class="suggested-subjects-row"></div>
                        </div>
                        <button type="submit" class="btn btn-primary">إرسال طلب للمدير</button>
                        <div id="registerErrorMsg" class="auth-feedback hidden"></div>
                    </form>
                </div>

                <div class="notebook-sheet-foot">
                    <div>The Programmer: Ali Hassan Nasr El Dine — Haddad TS</div>
                    <div>معهد الجنوب • The Programmer: Ali Hassan Nasr El Dine — TS Management and Marketing</div>
                </div>
            </div>
        </div>
    </div>

    <div id="agendaSection" class="hidden">
        <div id="staffWhatsAppShell" class="wa-chat-shell hidden">
            <aside class="wa-sidebar">
                <div class="wa-sidebar-head">
                    <div class="wa-sidebar-title">
                        <span>📚 الصفوف</span>
                        <span class="stats-pill" id="waTotalMsgBadge">0</span>
                    </div>
                    <input type="text" id="waChatSearchInput" placeholder="بحث في الصفوف أو المواد...">
                </div>
                <div class="wa-chat-list" id="waChatRoomsList"></div>
            </aside>

            <section class="wa-main-pane">
                <div class="wa-room-header">
                    <div class="wa-room-info">
                        <button type="button" class="wa-back-mobile" onclick="closeMobileChatRoom()">→ القائمة</button>
                        <div>
                            <div class="wa-room-title" id="waActiveRoomTitle">كل المنشورات</div>
                            <div class="wa-room-sub" id="waActiveRoomSub">منشورات الدروس والواجبات</div>
                        </div>
                    </div>
                    <div style="display:flex; gap:0.3rem; align-items:center; flex-wrap:wrap;">
                        <select id="waFilterType" style="width:auto; height:28px; font-size:0.7rem; padding:0 0.4rem;">
                            <option value="all">كل التصنيفات</option>
                        </select>
                        <button type="button" class="btn-reuse-last" onclick="fillComposerFromLastTask()">♻️ نسخ آخر منشور</button>
                    </div>
                </div>

                <div class="wa-messages-area" id="waMessagesList"></div>

                <button type="button" class="fab-compose-btn" id="fabComposeBtn" title="إضافة منشور جديد" onclick="toggleMiniComposer()">+</button>

                <div class="mini-compose-popover hidden" id="miniComposePopover">
                    <div class="mini-compose-head">
                        <span>➕ إضافة منشور / مادة جديدة</span>
                        <button type="button" class="mini-compose-close" onclick="closeMiniComposer()">✕</button>
                    </div>
                    <form id="waComposerForm" enctype="multipart/form-data">
                        <div class="mini-compose-grid">
                            <select name="class_level" id="waComposerClass" required></select>
                            <select name="task_type" id="waComposerType" required></select>
                        </div>
                        <div class="mini-compose-grid">
                            <input type="text" name="subject_name" id="waComposerSubject" list="commonSubjectsDatalist" placeholder="المادة (إعلان، محاسبة...)" required>
                            <input type="date" name="due_date" id="waComposerDate" title="تاريخ التسليم" required>
                        </div>
                        <div class="suggested-subjects-row" id="waSuggestedChips" style="margin-bottom:0.35rem;"></div>
                        <textarea name="description" id="waComposerDesc" rows="2" placeholder="اكتب تفاصيل الدرس أو الواجب..." required></textarea>
                        <div class="mini-compose-grid" style="margin-top:0.35rem; margin-bottom:0;">
                            <label class="file-picker-box" id="waFileBox" for="waFileInput">
                                <span class="file-picker-label" id="waFileLabel">مرفق</span>
                                <span class="file-picker-tag">📎</span>
                            </label>
                            <input type="file" name="task_file" id="waFileInput" class="hidden-file-input">
                            <input type="url" name="attachment_url" id="waComposerUrl" dir="ltr" placeholder="رابط (اختياري)">
                        </div>
                        <div id="waPdfScanBox" class="hidden" style="margin-top:0.4rem; background:#f8fafc; border:1px solid #cbd5e1; border-radius:8px; padding:0.4rem;">
                            <div style="display:flex; justify-content:space-between; align-items:center; font-size:0.71rem; font-weight:800; margin-bottom:0.25rem;">
                                <span>🔎 فحص أسامي PDF</span>
                                <span class="stats-pill" id="waPdfNamesCount">0 اسم</span>
                            </div>
                            <select id="waPdfTargetClass" style="height:28px; font-size:0.7rem; margin-bottom:0.25rem;"></select>
                            <select id="waPdfActionMode" style="height:28px; font-size:0.7rem; margin-bottom:0.25rem;">
                                <option value="attach_to_post">إرفاق الأسامي بنص المنشور</option>
                                <option value="create_students">توليد حسابات تلاميذ لهذا الصف</option>
                            </select>
                            <div id="waPdfNamesList" style="max-height:110px; overflow-y:auto;"></div>
                        </div>
                        <div class="mini-compose-actions">
                            <button type="button" class="btn-mini" onclick="closeMiniComposer()">إلغاء</button>
                            <button type="submit" class="btn-gen-sm" id="waSendBtn">إرسال ➤</button>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        <div id="studentAgendaCard" class="wa-chat-shell student-chat-only hidden">
            <section class="wa-main-pane">
                <div class="wa-room-header">
                    <div class="wa-room-info">
                        <div>
                            <div class="wa-room-title" id="listHeading">📋 منشورات الصف • <span id="studentClassBadgeText"></span></div>
                            <div class="wa-room-sub" id="tasksCounterBadge">0 منشور</div>
                        </div>
                    </div>
                </div>

                <div id="studentChooseClassBox" class="card hidden" style="background:#fffbeb; border-color:#fde68a; text-align:center; margin:0.6rem;">
                    <p style="font-weight:700; color:#92400e; margin-bottom:0.45rem; font-size:0.8rem;">🎓 اختر اختصاصك / صفك الدراسي لعرض دروسك:</p>
                    <div style="max-width:260px; margin:0 auto; display:flex; gap:0.35rem;">
                        <select id="studentFirstClassSelect"></select>
                        <button type="button" class="btn-compact btn-primary" onclick="confirmStudentOwnClass()">تثبيت</button>
                    </div>
                </div>

                <div class="student-chat-toolbar" id="studentChatToolbar">
                    <div id="studentNewAlertBanner" class="student-notif-banner hidden">
                        <span id="studentNewAlertText">🔔 وصلك منشورات جديدة!</span>
                        <button type="button" class="btn-mark-all-read" onclick="markAllStudentTasksRead()">تم الاطلاع</button>
                    </div>
                    <div id="studentSubjectsBar" class="subject-categories-bar hidden"></div>
                    <div class="filters-compact" id="studentFiltersRow">
                        <select id="filterType"><option value="all">كل التصنيفات</option></select>
                        <input type="text" onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" id="filterDate" placeholder="📅 التاريخ">
                        <input type="text" id="filterSubject" style="grid-column: span 2;" placeholder="🔍 ابحث باسم المادة أو الإعلان...">
                    </div>
                </div>

                <div class="wa-messages-area" id="taskList" style="padding-bottom:1.2rem;"></div>
            </section>
        </div>
    </div>

    <div id="publishSection" class="hidden">
        <div class="card">
            <div class="card-header">
                <span class="card-title">➕ نشر درس أو واجب جديد</span>
                <button type="button" class="btn-reuse-last" id="btnReuseLastTask" onclick="fillFromLastTeacherTask()">♻️ نسخ آخر منشور</button>
            </div>
            <form id="taskForm" enctype="multipart/form-data">
                <div class="form-grid">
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
                <div class="form-grid">
                    <div class="form-group">
                        <label>المادة</label>
                        <input type="text" name="subject_name" id="publishSubjectInput" list="commonSubjectsDatalist" placeholder="مثال: فرنسي، إعلان، محاسبة..." required>
                        <datalist id="commonSubjectsDatalist"></datalist>
                        <div class="suggested-subjects-row" id="suggestedSubjectsChips"></div>
                    </div>
                    <div class="form-group">
                        <label>تاريخ التسليم</label>
                        <input type="date" name="due_date" id="publishDueDateInput" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>تفاصيل المطلوب</label>
                    <textarea name="description" id="publishDescInput" rows="3" placeholder="اكتب تفاصيل الواجب أو الدرس أو الملاحظات هنا..." required></textarea>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>مرفق (صورة / ملف PDF)</label>
                        <label class="file-picker-box" id="taskFileBox" for="taskFileInput">
                            <span class="file-picker-label" id="taskFileLabel">اختياري</span>
                            <span class="file-picker-tag">📎 ملف</span>
                        </label>
                        <input type="file" name="task_file" id="taskFileInput" class="hidden-file-input">
                    </div>
                    <div class="form-group">
                        <label>رابط خارجي (اختياري)</label>
                        <input type="url" name="attachment_url" id="publishUrlInput" dir="ltr" placeholder="https://...">
                    </div>
                </div>

                <div id="teacherPdfScanBox" class="card hidden" style="background:#f8fafc; border-color:#cbd5e1; margin-bottom:0.65rem;">
                    <div class="card-header" style="margin-bottom:0.45rem; padding-bottom:0.3rem;">
                        <span class="card-title">🔎 فحص الأسامي من ملف PDF</span>
                        <span class="stats-pill" id="teacherPdfNamesCount">0 اسم</span>
                    </div>
                    <div class="form-grid" style="margin-bottom:0.45rem;">
                        <div class="form-group" style="margin-bottom:0;">
                            <label>الصف الذي يتعلم هذه الأسامي</label>
                            <select id="teacherPdfTargetClass"></select>
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>إجراء بعد الفحص</label>
                            <select id="teacherPdfActionMode">
                                <option value="attach_to_post">إرفاق الأسامي بنص المنشور</option>
                                <option value="create_students">توليد حسابات تلاميذ لهذا الصف</option>
                            </select>
                        </div>
                    </div>
                    <div id="teacherPdfNamesList" style="max-height:190px; overflow-y:auto; display:flex; flex-direction:column; gap:0.25rem;"></div>
                </div>

                <button type="submit" class="btn btn-primary" id="btnPublish">🚀 نشر في المفكرة</button>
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
                <input type="text" id="singleStudentNumber" placeholder="رقم التلميذ" style="text-align:center; font-weight:800;">
                <input type="text" id="singleStudentName" class="gen-name-input" placeholder="اسم التلميذ (مثال: علي نصر الدين)" required>
                <select id="singleStudentClass" class="gen-spec-select"><option value="none">اختر الاختصاص...</option></select>
                <button type="submit" class="btn-gen-sm" id="btnSingleGen">+ توليد</button>
            </form>
            <form id="bulkStudentForm" class="hidden" style="margin-top:0.4rem;">
                <div class="form-grid" style="margin-bottom:0.4rem;">
                    <select id="bulkStudentClass"><option value="none">— بدون تحديد اختصاص —</option></select>
                    <textarea id="bulkStudentNames" rows="2" placeholder="اكتب كل اسم في سطر مستقل..."></textarea>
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
        <div class="card" id="bulkDocImporterCard">
            <div class="card-header">
                <span class="card-title">📄 استيراد أسامي وصفوف (PDF / Word / كتابة يدوية)</span>
                <span class="stats-pill" id="importedNamesCountBadge">0 حساب</span>
            </div>

            <div class="form-grid" style="margin-bottom:0.5rem;">
                <div class="form-group" style="margin-bottom:0;">
                    <label>اختر ملف PDF أو Word (.docx / .txt / .csv)</label>
                    <label class="file-picker-box" id="docImportBox" for="docImportFileInput">
                        <span class="file-picker-label" id="docImportFileLabel">اختر ملف PDF أو DOCX...</span>
                        <span class="file-picker-tag">📤 رفع</span>
                    </label>
                    <input type="file" id="docImportFileInput" class="hidden-file-input" accept=".pdf,.docx,.txt,.csv">
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label>الصف / الاختصاص الافتراضي (إذا لم يُذكر بالملف)</label>
                    <select id="docImportClassSelect">
                        <option value="none">— بدون تحديد اختصاص —</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label>تعيين الافتراضي للمستخرجين</label>
                    <select id="docImportDefaultRole">
                        <option value="student">🎓 تلاميذ</option>
                        <option value="teacher">👩‍🏫 معلمات / أساتذة</option>
                    </select>
                </div>
            </div>

            <div style="display:flex; gap:0.35rem; flex-wrap:wrap; margin-bottom:0.5rem;">
                <button type="button" class="btn-gen-sm" id="btnExtractDocNames">🔍 استخراج الأسامي والصفوف</button>
                <button type="button" class="btn-compact btn-dark" id="btnSaveImportedAccounts">💾 حفظ الكل في النظام</button>
                <button type="button" class="btn-mini" id="btnCopyAllImported">📋 نسخ الكل</button>
            </div>

            <div id="docImportStatusText" style="font-size:0.72rem; font-weight:700; color:var(--muted); margin-bottom:0.4rem;"></div>

            <div id="docManualFallbackBox" class="form-group">
                <label>إضافة / لصق الأسامي والصفوف يدوياً (كل سطر: الاسم — الصف):</label>
                <textarea id="docManualTextFallback" rows="4" placeholder="مثال:&#10;أ. مريم حسن — إدارة وتسويق (TS2)&#10;علي نصر الدين - كهرباء (BT1)&#10;فاطمة علي"></textarea>
                <div style="margin-top:0.35rem;">
                    <button type="button" class="btn-gen-sm" id="btnParseManualFallback">⚡ توليد من النص المكتوب</button>
                </div>
            </div>

            <div id="importedAccountsPreview" class="cred-result hidden"></div>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">🏷️ إدارة الاختصاصات والصفوف (للمدير فقط)</span>
                <button type="button" class="btn-xs btn-file" style="margin:0;" onclick="seedInstituteSpecialties()">⚡ إضافة كل اختصاصات المعاهد</button>
            </div>
            <form id="addSpecialtyDirectForm" class="input-row" style="margin-bottom:0.75rem;">
                <input type="text" id="newSpecialtyInput" placeholder="اكتب اسم اختصاص جديد (مثال: إدارة وتسويق TS2)..." required>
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
            <div class="card-header"><span class="card-title">⚙️ إعدادات حساب المدير</span></div>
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

<footer id="mainFooterCredit" class="site-footer-credit hidden">
    <span>The Programmer: Ali Hassan Nasr El Dine — Haddad TS</span> • <span>معهد الجنوب • TS Management and Marketing</span>
</footer>

<script>
    const ALLOW_TEACHERS_CHANGE_PASS = false;
    const DEFAULT_SUBJECT_SUGGESTIONS = ["إعلان", "محاسبة", "تسويق", "فرنسي", "إنكليزي", "رياضيات", "معلوماتية", "تمريض"];
    const TEACHER_CLASSES_MAP_KEY = 'instituteTeacherAssignedClassesMap';
    const PENDING_TEACHER_REQUESTS_KEY = 'institutePendingTeacherRequests';
    const CLASS_SUBJECTS_MAP_KEY = 'instituteClassSubjectsMap';
    const ALL_SECTIONS = ['agendaSection', 'publishSection', 'studentsSection', 'teachersSection', 'specialtiesSection', 'adminSettingsSection'];

    const INSTITUTE_SPECIALTIES = [
        "إدارة وتسويق (TS2)", "إدارة وتسويق (TS1)",
        "كهرباء (BP)", "كهرباء (BT1)", "كهرباء (BT2)", "كهرباء (BT3)", "كهرباء (TS1)", "كهرباء (TS2)",
        "تمريض (BP)", "تمريض (BT1)", "تمريض (BT2)", "تمريض (BT3)", "تمريض (TS1)", "تمريض (TS2)",
        "معلوماتية إدارية (BT1)", "معلوماتية إدارية (BT2)", "معلوماتية إدارية (BT3)", "معلوماتية إدارية (TS1)", "معلوماتية إدارية (TS2)",
        "محاسبة ومعلوماتية (BT1)", "محاسبة ومعلوماتية (BT2)", "محاسبة ومعلوماتية (BT3)", "محاسبة ومعلوماتية (TS1)", "محاسبة ومعلوماتية (TS2)",
        "تربية حضانية (BT1)", "تربية حضانية (BT2)", "تربية حضانية (BT3)", "تربية حضانية (TS1)", "تربية حضانية (TS2)",
        "ميكانيك سيارات (BP)", "ميكانيك سيارات (BT1)", "ميكانيك سيارات (BT2)", "ميكانيك سيارات (BT3)",
        "فندقية وسياحة (BT1)", "فندقية وسياحة (BT2)", "فندقية وسياحة (BT3)",
        "إلكترونيك (BT1)", "إلكترونيك (BT2)", "إلكترونيك (BT3)"
    ];

    let currentUser = null;
    let tasksData = [];
    let allUsersData = [];
    let filtersData = { classes: [], types: [] };
    let completedIds = JSON.parse(localStorage.getItem('instituteCompletedTasks')) || [];
    let recordedTaskViews = JSON.parse(localStorage.getItem('instituteRecordedTaskViews')) || [];
    let openViewersTaskIds = {};
    let selectedStudentCategory = 'all';
    let selectedWaRoom = 'all';
    let expandedStaffClasses = {};
    let studentPollTimer = null;
    let autoSeenObserver = null;
    let pendingSeenTimers = {};

    let scannedPdfNamesPublish = [];
    let scannedPdfNamesWa = [];

    function setAuthFeedback(elId, message) {
        const el = document.getElementById(elId);
        if (!el) return;
        if (!message) {
            el.textContent = '';
            el.classList.add('hidden');
            return;
        }
        el.textContent = message;
        el.classList.remove('hidden');
    }

    async function safeJsonFetch(url, options = {}) {
        const res = await fetch(url, { credentials: 'same-origin', ...options });
        const raw = await res.text();
        let data = null;
        try {
            data = JSON.parse(raw);
        } catch (_) {
            throw new Error(`رد غير JSON (${res.status}): ${raw.trim().slice(0, 140) || 'استجابة فارغة'}`);
        }
        if (!res.ok && (!data || !data.message)) {
            throw new Error(`خطأ من الخادم (${res.status})`);
        }
        return data;
    }

    function joinBrokenArabicName(str) {
        return String(str || '')
            .replace(/[\u064B-\u065F\u0670]/g, '')
            .replace(/(?:^|\s)([\u0600-\u06FF])(?=\s[\u0600-\u06FF](?:\s|$))/g, '$1')
            .replace(/([\u0600-\u06FF])\s+(?=[\u0600-\u06FF](?:\s|$))/g, '$1')
            .replace(/\s{2,}/g, ' ')
            .trim();
    }

    function fixBrokenArabicPdfText(rawText) {
        return String(rawText || '')
            .split(/\r?\n/)
            .map(line => {
                let s = line.trim();
                if (!s) return '';
                if (/^page\s+\d+(\s+of\s+\d+)?$/i.test(s)) return '';

                s = joinBrokenArabicName(s);

                const arabicChars = (s.match(/[\u0600-\u06FF]/g) || []).length;
                const compact = s.replace(/\s+/g, '');
                const looksReversed =
                    arabicChars >= 3 &&
                    (
                        /(ةملعم|ذاتسأ|ذيم|بيل|بلاط|ةرادإ|قيوست|ةءارق|ةبساحم)/.test(compact) ||
                        /[\u0600-\u06FF]\s*[\)\]]/.test(s) ||
                        /[\(\[]\s*[\u0600-\u06FF]/.test(s)
                    );

                if (looksReversed) {
                    s = [...s].reverse().join('');
                    s = joinBrokenArabicName(s);
                    s = s.replace(/\(([^)]*)\)/g, (_, inner) => `(${inner})`).replace(/\[([^\]]*)\]/g, (_, inner) => `[${inner}]`);
                }

                s = s.replace(/إدارة\s*تسويق/g, 'إدارة وتسويق');
                s = s.replace(/(^|\s)([أد])\s*\.\s*/g, '$1$2. ');

                return s.replace(/\s{2,}/g, ' ').trim();
            })
            .filter(Boolean)
            .join('\n');
    }

    async function extractPdfLinesInBrowser(file) {
        if (!window.pdfjsLib) return '';
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        const pdf = await pdfjsLib.getDocument({ data: await file.arrayBuffer() }).promise;
        const lines = [];
        for (let p = 1; p <= pdf.numPages; p++) {
            const page = await pdf.getPage(p);
            const content = await page.getTextContent();
            const rows = {};
            for (const item of content.items) {
                const y = Math.round(item.transform[5] / 4) * 4;
                (rows[y] = rows[y] || []).push({ str: item.str, x: item.transform[4] });
            }
            Object.keys(rows).sort((a, b) => Number(b) - Number(a)).forEach(y => {
                const sorted = rows[y].sort((a, b) => b.x - a.x);
                const line = sorted.map(it => it.str).join(' ').replace(/\s+/g, ' ').trim();
                if (line) lines.push(line);
            });
        }
        return lines.join('\n');
    }

    function extractNamesFromPdfText(rawText) {
        const cleaned = fixBrokenArabicPdfText(rawText);
        const seen = new Set();
        const names = [];
        cleaned.split(/\r?\n/).forEach(line => {
            let s = line.trim();
            if (!s || s.length < 3) return;
            if (/^(صفحة|page|معهد|إدارة|تسويق|محاسبة|كهرباء|تمريض)/i.test(s)) return;
            s = s.replace(/^[\d\-\.\)\(\[\]#•*]+/, '').trim();
            const arabicOnly = joinBrokenArabicName((s.match(/[\u0600-\u06FF\s]/g) || []).join(''));
            const words = arabicOnly.split(' ').filter(w => w.length >= 2);
            if (words.length >= 2 && words.length <= 5) {
                const key = arabicOnly.toLowerCase();
                if (!seen.has(key)) {
                    seen.add(key);
                    const exists = allUsersData.some(u => String(u.full_name || '').includes(arabicOnly));
                    names.push({ name: arabicOnly, checked: true, exists });
                }
            }
        });
        return names;
    }

    function renderPdfScanUI(targetPrefix, namesArr) {
        const box = document.getElementById(`${targetPrefix}PdfScanBox`);
        const listEl = document.getElementById(`${targetPrefix}PdfNamesList`);
        const countEl = document.getElementById(`${targetPrefix}PdfNamesCount`);
        const targetSel = document.getElementById(`${targetPrefix}PdfTargetClass`);
        const sourceSel = document.getElementById(targetPrefix === 'teacher' ? 'teacherClassSelect' : 'waComposerClass');
        if (!box || !listEl) return;

        if (!namesArr.length) {
            box.classList.add('hidden');
            listEl.innerHTML = '';
            return;
        }
        box.classList.remove('hidden');
        if (targetSel && sourceSel) {
            targetSel.innerHTML = sourceSel.innerHTML;
            targetSel.value = sourceSel.value;
        }
        const checkedCount = namesArr.filter(n => n.checked).length;
        if (countEl) countEl.textContent = `${checkedCount} / ${namesArr.length} اسم`;

        listEl.innerHTML = namesArr.map((item, i) => `
            <label class="compact-row" style="background:#fff; border-radius:6px; padding:0.25rem 0.42rem; cursor:pointer;">
                <span style="display:flex; align-items:center; gap:0.35rem; font-weight:700; font-size:0.74rem;" dir="auto">
                    <input type="checkbox" style="width:auto; height:auto;" ${item.checked ? 'checked' : ''} onchange="toggleScannedPdfName('${targetPrefix}', ${i}, this.checked)">
                    <span>${item.name}</span>
                </span>
                <span class="tag ${item.exists ? 'tag-blue' : 'tag-gray'}">${item.exists ? 'موجود' : 'جديد'}</span>
            </label>
        `).join('');
    }

    window.toggleScannedPdfName = function(targetPrefix, idx, checked) {
        const arr = targetPrefix === 'teacher' ? scannedPdfNamesPublish : scannedPdfNamesWa;
        if (arr[idx]) arr[idx].checked = checked;
        renderPdfScanUI(targetPrefix, arr);
    };

    async function applyPdfScanAction(targetPrefix, formEl, submitBtn, defaultLabel) {
        const arr = targetPrefix === 'teacher' ? scannedPdfNamesPublish : scannedPdfNamesWa;
        const selectedNames = arr.filter(n => n.checked).map(n => n.name);
        if (!selectedNames.length) return;

        const targetClass = document.getElementById(`${targetPrefix}PdfTargetClass`)?.value;
        const classSel = formEl.querySelector('select[name="class_level"]');
        if (targetClass && classSel) classSel.value = targetClass;

        const mode = document.getElementById(`${targetPrefix}PdfActionMode`)?.value;
        const descEl = formEl.querySelector('textarea[name="description"]');
        if (mode === 'attach_to_post' && descEl) {
            descEl.value = (descEl.value.trim() ? descEl.value.trim() + '\n\n' : '') + 'الأسامي المعنية:\n- ' + selectedNames.join('\n- ');
        } else if (mode === 'create_students') {
            let startNum = getNextStudentNumber();
            await generateStudentsBatch(
                selectedNames.map((name, i) => ({ studentNum: String(startNum + i), name })),
                targetClass || (classSel ? classSel.value : 'none'),
                submitBtn,
                defaultLabel
            );
        }
    }

    function parseSubjectsList(raw) {
        return Array.from(new Set(String(raw || '').split(/[,،\r\n]+/).map(s => s.trim()).filter(Boolean)));
    }
    function getClassSubjectsMap() {
        try { return JSON.parse(localStorage.getItem(CLASS_SUBJECTS_MAP_KEY)) || {}; } catch (e) { return {}; }
    }
    function registerSubjectsForClasses(classesArr, subjectsArr) {
        if (!Array.isArray(classesArr) || !Array.isArray(subjectsArr)) return;
        const map = getClassSubjectsMap();
        classesArr.forEach(cls => {
            const cleanCls = String(cls || '').trim();
            if (!cleanCls || cleanCls === 'none') return;
            const existing = Array.isArray(map[cleanCls]) ? map[cleanCls] : [];
            map[cleanCls] = Array.from(new Set([...existing, ...subjectsArr.map(s => String(s || '').trim()).filter(Boolean)]));
        });
        localStorage.setItem(CLASS_SUBJECTS_MAP_KEY, JSON.stringify(map));
    }
    function getSubjectsForClass(className) {
        const cleanCls = String(className || '').trim();
        if (!cleanCls || cleanCls === 'none') return [];
        const map = getClassSubjectsMap();
        return Array.isArray(map[cleanCls]) ? map[cleanCls] : [];
    }
    function renderRegisterTeacherSubjectsChips() {
        const box = document.getElementById('registerTeacherSubjectsChips');
        if (!box) return;
        box.innerHTML = DEFAULT_SUBJECT_SUGGESTIONS.map(sub =>
            `<button type="button" class="subj-quick-chip" onclick="addQuickSubjectToRegister('${sub.replace(/'/g, "\\'")}')">+ ${sub}</button>`
        ).join('');
    }
    window.addQuickSubjectToRegister = function(sub) {
        const inp = document.getElementById('registerTeacherSubjects');
        if (!inp) return;
        const list = parseSubjectsList(inp.value);
        if (!list.includes(sub)) list.push(sub);
        inp.value = list.join('، ');
        inp.focus();
    };
    function getTeacherClassesMap() {
        try { return JSON.parse(localStorage.getItem(TEACHER_CLASSES_MAP_KEY)) || {}; } catch (e) { return {}; }
    }
    function saveTeacherClassesForUsername(username, classesArr) {
        if (!username) return;
        const map = getTeacherClassesMap();
        map[String(username).trim().toLowerCase()] = Array.from(new Set((classesArr || []).map(c => String(c).trim()).filter(Boolean)));
        localStorage.setItem(TEACHER_CLASSES_MAP_KEY, JSON.stringify(map));
    }
    function getAssignedClassesForTeacher(teacherObj) {
        if (!teacherObj) return [];
        const map = getTeacherClassesMap();
        const uname = String(teacherObj.username || '').trim().toLowerCase();
        if (uname && Array.isArray(map[uname])) return map[uname];
        if (Array.isArray(teacherObj.assigned_classes)) return teacherObj.assigned_classes;
        if (typeof teacherObj.assigned_classes === 'string' && teacherObj.assigned_classes.trim()) return teacherObj.assigned_classes.split(',').map(s => s.trim()).filter(Boolean);
        if (teacherObj.class_level && teacherObj.class_level !== 'none') return [String(teacherObj.class_level).trim()];
        return [];
    }
    function getStoredTeacherRequests() {
        try { return JSON.parse(localStorage.getItem(PENDING_TEACHER_REQUESTS_KEY)) || []; } catch (e) { return []; }
    }
    function saveStoredTeacherRequest(reqObj) {
        const list = getStoredTeacherRequests();
        const idx = list.findIndex(x => String(x.username || '').toLowerCase() === String(reqObj.username || '').toLowerCase());
        if (idx >= 0) list[idx] = { ...list[idx], ...reqObj };
        else list.push(reqObj);
        localStorage.setItem(PENDING_TEACHER_REQUESTS_KEY, JSON.stringify(list));
    }
    function removeStoredTeacherRequest(username) {
        const list = getStoredTeacherRequests().filter(x => String(x.username || '').toLowerCase() !== String(username || '').toLowerCase());
        localStorage.setItem(PENDING_TEACHER_REQUESTS_KEY, JSON.stringify(list));
    }

    function renderRegisterTeacherClassesPicker() {
        const box = document.getElementById('registerTeacherClassesPicker');
        if (!box) return;
        const sourceClasses = filtersData.classes.length ? filtersData.classes.map(c => c.filter_value) : INSTITUTE_SPECIALTIES;
        box.innerHTML = sourceClasses.map(cls => `
            <label class="class-check-chip">
                <input type="checkbox" class="reg-teacher-class-cb" value="${String(cls).replace(/"/g, '&quot;')}">
                <span>${cls}</span>
            </label>
        `).join('');
        renderRegisterTeacherSubjectsChips();
    }

    window.editTeacherClassesByAdmin = async function(userId, username, fullName) {
        if (!currentUser || currentUser.role !== 'admin') return;
        const teacherObj = allUsersData.find(u => String(u.id) === String(userId) || String(u.username || '').toLowerCase() === String(username || '').toLowerCase()) || { id: userId, username, full_name: fullName };
        const currentAssigned = getAssignedClassesForTeacher(teacherObj);
        const rawInput = prompt(`أدخل الصفوف التي يدرّسها (${fullName}) مفصولة بفاصلة (,):`, currentAssigned.join(', '));
        if (rawInput === null) return;
        const chosen = rawInput.split(/[,،]/).map(s => s.trim()).filter(Boolean);
        saveTeacherClassesForUsername(username, chosen);
        if (!String(userId).startsWith('req_')) {
            const fd = new FormData();
            fd.append('action', 'set_student_class');
            fd.append('user_id', userId);
            fd.append('class_level', chosen[0] || 'none');
            try { await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' }); } catch (e) {}
        }
        await loadUsersList();
        renderWhatsAppChat();
    };

    window.toggleMiniComposer = function() {
        const pop = document.getElementById('miniComposePopover');
        const btn = document.getElementById('fabComposeBtn');
        const willOpen = pop.classList.contains('hidden');
        pop.classList.toggle('hidden', !willOpen);
        btn.classList.toggle('open', willOpen);
    };
    window.closeMiniComposer = function() {
        document.getElementById('miniComposePopover').classList.add('hidden');
        document.getElementById('fabComposeBtn').classList.remove('open');
    };

    function getStudentStorageKey(prefix) { return `${prefix}_${currentUser ? (currentUser.id || currentUser.username || 'guest') : 'guest'}`; }
    function getTeacherStorageKey(prefix) { return `${prefix}_${currentUser ? (currentUser.id || currentUser.username || 'teacher') : 'teacher'}`; }
    function getTaskRoomKey(task) {
        const cls = (task.class_level || 'عام').trim();
        const subj = (task.subject_name || '').trim();
        return subj ? `${cls} • ${subj}` : cls;
    }
    function getTeacherAllowedClasses() {
        if (!currentUser || currentUser.role !== 'teacher') return [];
        const assigned = getAssignedClassesForTeacher(currentUser);
        if (assigned.length) return assigned;
        return Array.from(new Set(tasksData.filter(t => t.teacher_name === currentUser.full_name).map(t => (t.class_level || '').trim()).filter(Boolean)));
    }
    function getTeacherUnlockedRooms() {
        if (!currentUser || currentUser.role !== 'teacher') return [];
        const allowedClasses = getTeacherAllowedClasses();
        const fromTasks = tasksData.filter(t => t.teacher_name === currentUser.full_name && (!allowedClasses.length || allowedClasses.includes((t.class_level || '').trim()))).map(t => getTaskRoomKey(t)).filter(Boolean);
        let saved = [];
        try { saved = JSON.parse(localStorage.getItem(getTeacherStorageKey('instituteTeacherRooms'))) || []; } catch (e) {}
        const filteredSaved = allowedClasses.length ? saved.filter(r => allowedClasses.includes((r.split(' • ')[0] || '').trim())) : saved;
        const merged = Array.from(new Set([...fromTasks, ...filteredSaved]));
        localStorage.setItem(getTeacherStorageKey('instituteTeacherRooms'), JSON.stringify(merged));
        return merged;
    }
    function unlockTeacherRoom(className, subjectName) {
        if (!currentUser || currentUser.role !== 'teacher') return;
        const roomKey = (className && subjectName) ? `${className.trim()} • ${subjectName.trim()}` : (className || '').trim();
        if (!roomKey) return;
        const current = getTeacherUnlockedRooms();
        if (!current.includes(roomKey)) {
            current.push(roomKey);
            localStorage.setItem(getTeacherStorageKey('instituteTeacherRooms'), JSON.stringify(current));
        }
    }
    function getSavedStudentSubjects() {
        try { return JSON.parse(localStorage.getItem(getStudentStorageKey('instituteStudentSubjects'))) || []; } catch (e) { return []; }
    }
    function saveStudentSubjects(list) {
        localStorage.setItem(getStudentStorageKey('instituteStudentSubjects'), JSON.stringify(list));
    }
    function isTaskUnread(task) {
        if (typeof task.is_unread !== 'undefined' && task.is_unread !== null) return Number(task.is_unread) === 1;
        return !recordedTaskViews.includes(`${currentUser ? (currentUser.id || currentUser.username) : 'guest'}_${task.id}`);
    }
    function clearUnreadBadgeDomOnly(taskId) {
        const target = tasksData.find(t => String(t.id) === String(taskId));
        if (target) target.is_unread = 0;
        const bubble = document.querySelector(`.wa-bubble[data-task-id="${taskId}"]`);
        if (bubble) {
            bubble.classList.remove('is-unread-bubble');
            const badge = bubble.querySelector('.tag-new-alert');
            if (badge) badge.remove();
        }
        if (currentUser && currentUser.role === 'student') renderStudentCategoriesBar();
    }
    function setupAutoSeenOnViewport(containerEl) {
        if (autoSeenObserver) { autoSeenObserver.disconnect(); autoSeenObserver = null; }
        Object.keys(pendingSeenTimers).forEach(k => clearTimeout(pendingSeenTimers[k]));
        pendingSeenTimers = {};
        if (!currentUser || !containerEl) return;

        autoSeenObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                const taskId = entry.target.dataset.taskId;
                if (!taskId) return;
                if (entry.isIntersecting && entry.intersectionRatio >= 0.45) {
                    if (!pendingSeenTimers[taskId]) {
                        pendingSeenTimers[taskId] = setTimeout(async () => {
                            delete pendingSeenTimers[taskId];
                            const target = tasksData.find(t => String(t.id) === String(taskId));
                            if (target && isTaskUnread(target)) {
                                clearUnreadBadgeDomOnly(taskId);
                                await recordUserView(taskId);
                            }
                            if (autoSeenObserver) autoSeenObserver.unobserve(entry.target);
                        }, 350);
                    }
                } else if (pendingSeenTimers[taskId]) {
                    clearTimeout(pendingSeenTimers[taskId]);
                    delete pendingSeenTimers[taskId];
                }
            });
        }, { root: containerEl, threshold: [0.45] });
        containerEl.querySelectorAll('.wa-bubble[data-unread="1"]').forEach(el => autoSeenObserver.observe(el));
    }
    function syncStudentSubjectsAndNotifications(tasks) {
        if (!currentUser || currentUser.role !== 'student') return;
        const subjectSet = new Set([...getSavedStudentSubjects(), ...getSubjectsForClass(currentUser.class_level)]);
        tasks.forEach(t => { const subj = (t.subject_name || '').trim(); if (subj) subjectSet.add(subj); });
        saveStudentSubjects(Array.from(subjectSet));
    }
    function renderTeacherSubjectSuggestions() {
        const datalist = document.getElementById('commonSubjectsDatalist');
        const chipsBox = document.getElementById('suggestedSubjectsChips');
        const waChipsBox = document.getElementById('waSuggestedChips');
        const combined = Array.from(new Set([...tasksData.map(t => (t.subject_name || '').trim()).filter(Boolean), ...DEFAULT_SUBJECT_SUGGESTIONS])).slice(0, 10);
        if (datalist) datalist.innerHTML = combined.map(s => `<option value="${s}">`).join('');
        const chipsHtml = combined.slice(0, 6).map(s => `<button type="button" class="subj-quick-chip" onclick="applySuggestedSubject('${s.replace(/'/g, "\\'")}')">${s}</button>`).join('');
        if (chipsBox) chipsBox.innerHTML = chipsHtml;
        if (waChipsBox) waChipsBox.innerHTML = chipsHtml;
    }
    window.applySuggestedSubject = function(subjName) {
        const waInp = document.getElementById('waComposerSubject');
        const pubInp = document.getElementById('publishSubjectInput');
        if (waInp && !document.getElementById('miniComposePopover').classList.contains('hidden')) { waInp.value = subjName; waInp.focus(); }
        else if (pubInp) { pubInp.value = subjName; pubInp.focus(); }
    };
    function getStaffVisibleTasks() {
        if (!currentUser) return [];
        if (currentUser.role === 'admin') return tasksData;
        const allowedClasses = getTeacherAllowedClasses();
        return tasksData.filter(t => t.teacher_name === currentUser.full_name || allowedClasses.includes((t.class_level || '').trim()));
    }
    function getSourceTaskForReuse() {
        if (!currentUser) return null;
        if (selectedWaRoom !== 'all' && !selectedWaRoom.startsWith('class:')) {
            const roomMatch = tasksData.find(t => getTaskRoomKey(t) === selectedWaRoom);
            if (roomMatch) return roomMatch;
        }
        const visible = getStaffVisibleTasks();
        return visible.find(t => t.teacher_name === currentUser.full_name) || visible[0] || null;
    }
    window.fillFromLastTeacherTask = function() {
        const src = getSourceTaskForReuse();
        if (!src) return alert('لا يوجد منشور سابق لنسخه حالياً.');
        document.getElementById('teacherClassSelect').value = src.class_level || '';
        document.getElementById('teacherTypeSelect').value = src.task_type || '';
        document.getElementById('publishSubjectInput').value = src.subject_name || '';
        document.getElementById('publishDescInput').value = src.description || '';
        if (src.attachment_url) document.getElementById('publishUrlInput').value = src.attachment_url;
    };
    window.fillComposerFromLastTask = function() {
        const src = getSourceTaskForReuse();
        if (!src) return alert('لا يوجد منشور سابق لنسخه حالياً.');
        document.getElementById('miniComposePopover').classList.remove('hidden');
        document.getElementById('fabComposeBtn').classList.add('open');
        document.getElementById('waComposerClass').value = src.class_level || '';
        document.getElementById('waComposerType').value = src.task_type || '';
        document.getElementById('waComposerSubject').value = src.subject_name || '';
        document.getElementById('waComposerDesc').value = src.description || '';
        if (src.attachment_url) document.getElementById('waComposerUrl').value = src.attachment_url;
    };
    window.toggleStaffClassExpand = function(className) {
        expandedStaffClasses[className] = !expandedStaffClasses[className];
        if (selectedWaRoom.startsWith('class:')) selectedWaRoom = 'all';
        renderWhatsAppChat();
    };
    window.selectWaRoom = function(roomKey) {
        selectedWaRoom = roomKey;
        document.getElementById('staffWhatsAppShell').classList.add('mobile-room-open');
        renderWhatsAppChat();
    };
    window.closeMobileChatRoom = function() {
        document.getElementById('staffWhatsAppShell').classList.remove('mobile-room-open');
    };
    function matchesTaskRoomFilter(task, roomKey) {
        if (roomKey === 'all') return true;
        if (roomKey.startsWith('class:')) return false;
        return getTaskRoomKey(task) === roomKey;
    }

    function renderWhatsAppChat() {
        if (!currentUser || (currentUser.role !== 'admin' && currentUser.role !== 'teacher')) return;
        const isTeacher = currentUser.role === 'teacher';
        const isAdmin = currentUser.role === 'admin';
        const searchQ = (document.getElementById('waChatSearchInput').value || '').trim().toLowerCase();
        const fType = document.getElementById('waFilterType').value;
        populateFilterSelects();
        const visibleTasks = getStaffVisibleTasks();
        const allowedClasses = isTeacher ? getTeacherAllowedClasses() : filtersData.classes.map(c => c.filter_value);
        const unreadCount = visibleTasks.filter(t => isTaskUnread(t)).length;
        document.getElementById('waTotalMsgBadge').textContent = unreadCount > 0 ? `${visibleTasks.length} (${unreadCount} جديد)` : `${visibleTasks.length} منشور`;

        const roomsListEl = document.getElementById('waChatRoomsList');
        const classMap = {};
        (isAdmin ? filtersData.classes.map(c => c.filter_value) : allowedClasses).forEach(clsName => {
            if (clsName) classMap[clsName] = { className: clsName, subjects: {}, total: 0, unread: 0 };
        });
        visibleTasks.forEach(t => {
            const clsName = (t.class_level || 'عام').trim();
            const subjName = (t.subject_name || 'عام').trim();
            if (!classMap[clsName]) classMap[clsName] = { className: clsName, subjects: {}, total: 0, unread: 0 };
            if (!classMap[clsName].subjects[subjName]) classMap[clsName].subjects[subjName] = { name: subjName, roomKey: `${clsName} • ${subjName}`, tasks: [], unread: 0 };
            classMap[clsName].subjects[subjName].tasks.push(t);
            classMap[clsName].total += 1;
            if (isTaskUnread(t)) { classMap[clsName].unread += 1; classMap[clsName].subjects[subjName].unread += 1; }
        });

        const allBtnHtml = `<div class="wa-chat-item ${selectedWaRoom === 'all' ? 'active' : ''}" onclick="selectWaRoom('all')"><div class="wa-avatar">الكل</div><div class="wa-chat-meta"><div class="wa-chat-top"><span class="wa-chat-name">${isTeacher ? 'صفوفي المعتمدة' : 'كل الصفوف'}</span><span class="wa-unread-pill">${unreadCount > 0 ? `🔔 ${unreadCount}` : visibleTasks.length}</span></div></div></div>`;
        const classEntries = Object.values(classMap).filter(entry => !searchQ || entry.className.toLowerCase().includes(searchQ) || Object.values(entry.subjects).some(s => s.name.toLowerCase().includes(searchQ)));
        const classesHtml = classEntries.map(entry => {
            const isExpanded = !!expandedStaffClasses[entry.className] || Object.values(entry.subjects).some(s => s.roomKey === selectedWaRoom);
            const subItemsHtml = Object.values(entry.subjects).map(subj => `<div class="class-subj-item ${selectedWaRoom === subj.roomKey ? 'active' : ''}" onclick="event.stopPropagation(); selectWaRoom('${subj.roomKey.replace(/'/g, "\\'")}')"><span style="font-size:0.73rem; font-weight:800;">• ${subj.name}</span><span class="wa-unread-pill">${subj.unread > 0 ? `🔔 ${subj.unread}` : subj.tasks.length}</span></div>`).join('');
            return `<div><div class="class-group-head" onclick="toggleStaffClassExpand('${entry.className.replace(/'/g, "\\'")}')"><span>🎓 ${entry.className}</span><span style="display:flex; align-items:center; gap:0.3rem;">${entry.unread > 0 ? `<span class="cat-alert-badge">🔔 ${entry.unread}</span>` : ''}<span class="badge-count">${entry.total}</span><span>${isExpanded ? '▾' : '▸'}</span></span></div><div class="${isExpanded ? '' : 'hidden'}">${subItemsHtml}</div></div>`;
        }).join('');
        roomsListEl.innerHTML = allBtnHtml + (classesHtml || '<div class="empty-state">لا توجد صفوف مطابقة</div>');

        document.getElementById('waActiveRoomTitle').textContent = (selectedWaRoom !== 'all' && !selectedWaRoom.startsWith('class:')) ? selectedWaRoom : (isTeacher ? 'صفوفي المعتمدة' : 'كل المنشورات');
        const roomMessages = visibleTasks.filter(t => matchesTaskRoomFilter(t, selectedWaRoom) && (fType === 'all' || t.task_type === fType) && (!searchQ || (t.subject_name || '').toLowerCase().includes(searchQ) || (t.description || '').toLowerCase().includes(searchQ)));
        document.getElementById('waActiveRoomSub').textContent = `${roomMessages.length} منشور`;

        const msgBox = document.getElementById('waMessagesList');
        if (!roomMessages.length) {
            msgBox.innerHTML = '<div class="empty-state" style="background:rgba(255,255,255,0.8); border-radius:10px;">لا توجد منشورات هنا بعد.</div>';
            return;
        }
        msgBox.innerHTML = [...roomMessages].reverse().map(task => {
            const isOwn = task.teacher_name === currentUser.full_name;
            const isExam = (task.task_type || '').includes('امتحان');
            const isUnread = isTaskUnread(task);
            const hasImg = task.file_path && /\.(jpg|jpeg|png|webp|gif)$/i.test(task.file_path);
            const viewersArr = getTaskViewersList(task);
            const viewsCount = typeof task.views_count === 'number' ? task.views_count : viewersArr.length;
            const viewersHtml = openViewersTaskIds[task.id] ? `<div class="viewers-box"><div class="viewers-title">👁️ التلاميذ الذين شاهدوا (${viewsCount}):</div>${viewersArr.map(v => `<div class="viewer-item"><span>${v.full_name || 'تلميذ'}</span><span>${(v.seen_at || '').slice(0, 16)}</span></div>`).join('') || '<div style="font-size:0.7rem;">لا يوجد مشاهدات بعد.</div>'}</div>` : '';
            return `<div class="wa-bubble ${isOwn ? 'own-msg' : ''} ${isExam ? 'is-exam' : ''} ${isUnread ? 'is-unread-bubble' : ''}" data-task-id="${task.id}" data-unread="${isUnread ? '1' : '0'}"><div class="wa-bubble-sender"><span>${isAdmin ? `📚 ${task.subject_name}` : `👩‍🏫 ${task.teacher_name}`}</span><div class="tags">${isUnread ? '<span class="tag tag-new-alert">🔔 جديد</span>' : ''}<span class="tag ${isExam ? 'tag-red' : 'tag-blue'}">${task.task_type}</span><span class="tag tag-gray">${task.class_level} • ${task.subject_name}</span></div></div><div class="task-subject">${task.task_type} • ${task.subject_name} • 📅 ${task.due_date}</div><div class="task-body">${task.description}</div>${task.file_path ? (hasImg ? `<a href="${task.file_path}" target="_blank"><img src="${task.file_path}" class="task-img"></a>` : `<a href="${task.file_path}" target="_blank" class="btn-xs btn-file">📄 ${task.file_name || 'تحميل المرفق'}</a>`) : ''}<div class="task-footer"><span>🕒 ${(task.created_at || '').slice(0, 16)}</span><div class="task-btns"><button type="button" class="btn-xs btn-views" onclick="toggleTaskViewers(${task.id})">👁️ (${viewsCount})</button><button type="button" class="btn-xs btn-del" onclick="deleteTask(${task.id})">حذف</button></div></div>${viewersHtml}</div>`;
        }).join('');
        msgBox.scrollTop = msgBox.scrollHeight;
        setupAutoSeenOnViewport(msgBox);
    }

    document.getElementById('waChatSearchInput').addEventListener('input', renderWhatsAppChat);
    document.getElementById('waFilterType').addEventListener('change', renderWhatsAppChat);

    document.getElementById('waFileInput').addEventListener('change', async () => {
        const inp = document.getElementById('waFileInput');
        const file = inp.files?.[0];
        document.getElementById('waFileLabel').textContent = file ? file.name : 'مرفق';
        document.getElementById('waFileBox').classList.toggle('has-file', !!file);
        if (file && file.name.toLowerCase().endsWith('.pdf')) {
            const txt = await extractPdfLinesInBrowser(file);
            scannedPdfNamesWa = extractNamesFromPdfText(txt);
            renderPdfScanUI('wa', scannedPdfNamesWa);
        } else {
            scannedPdfNamesWa = [];
            renderPdfScanUI('wa', scannedPdfNamesWa);
        }
    });

    document.getElementById('waComposerForm').addEventListener('submit', async e => {
        e.preventDefault();
        const sendBtn = document.getElementById('waSendBtn');
        await applyPdfScanAction('wa', e.target, sendBtn, 'إرسال ➤');
        const fd = new FormData(e.target); fd.append('action', 'add_task');
        const data = await safeJsonFetch('api.php', { method: 'POST', body: fd });
        if (data.status === 'success') {
            unlockTeacherRoom(document.getElementById('waComposerClass').value, document.getElementById('waComposerSubject').value);
            e.target.reset();
            scannedPdfNamesWa = [];
            renderPdfScanUI('wa', scannedPdfNamesWa);
            closeMiniComposer();
            await loadDynamicFilters();
            await loadTasks(true);
        } else alert(data.message || 'تعذر نشر المنشور.');
    });

    window.selectStudentSubjectCategory = function(subjName) { selectedStudentCategory = subjName; renderStudentCategoriesBar(); renderTasks(); };
    window.markAllStudentTasksRead = async function() {
        const unread = tasksData.filter(t => String(t.class_level || '').trim() === String(currentUser.class_level || '').trim() && isTaskUnread(t));
        unread.forEach(t => clearUnreadBadgeDomOnly(t.id));
        for (const t of unread) await recordUserView(t.id);
    };
    function renderStudentCategoriesBar() {
        const bar = document.getElementById('studentSubjectsBar');
        const banner = document.getElementById('studentNewAlertBanner');
        if (!currentUser || currentUser.role !== 'student') return;
        const subjects = getSavedStudentSubjects();
        const classTasks = tasksData.filter(t => !currentUser.class_level || currentUser.class_level === 'none' || String(t.class_level || '').trim() === String(currentUser.class_level || '').trim());
        const unreadTasks = classTasks.filter(t => isTaskUnread(t));
        banner.classList.toggle('hidden', unreadTasks.length === 0);
        if (unreadTasks.length) document.getElementById('studentNewAlertText').textContent = `🔔 وصلك ${unreadTasks.length} منشور جديد!`;
        if (!subjects.length) { bar.classList.add('hidden'); return; }
        bar.classList.remove('hidden');
        bar.innerHTML = `<button type="button" class="subject-cat-btn ${selectedStudentCategory === 'all' ? 'active' : ''}" onclick="selectStudentSubjectCategory('all')">📚 كل المواد (${classTasks.length})</button>` +
            subjects.map(subj => `<button type="button" class="subject-cat-btn ${selectedStudentCategory === subj ? 'active' : ''}" onclick="selectStudentSubjectCategory('${subj.replace(/'/g, "\\'")}')">${subj}</button>`).join('');
    }
    function startStudentLivePolling() {
        if (studentPollTimer) clearInterval(studentPollTimer);
        studentPollTimer = setInterval(() => { if (currentUser && currentUser.role === 'student' && !document.hidden) loadTasks(true); }, 25000);
    }
    function stopStudentLivePolling() { if (studentPollTimer) { clearInterval(studentPollTimer); studentPollTimer = null; } }

    document.getElementById('taskFileInput').addEventListener('change', async () => {
        const inp = document.getElementById('taskFileInput');
        const file = inp.files?.[0];
        document.getElementById('taskFileLabel').textContent = file ? file.name : 'اختياري';
        document.getElementById('taskFileBox').classList.toggle('has-file', !!file);
        if (file && file.name.toLowerCase().endsWith('.pdf')) {
            const txt = await extractPdfLinesInBrowser(file);
            scannedPdfNamesPublish = extractNamesFromPdfText(txt);
            renderPdfScanUI('teacher', scannedPdfNamesPublish);
        } else {
            scannedPdfNamesPublish = [];
            renderPdfScanUI('teacher', scannedPdfNamesPublish);
        }
    });

    function canChangePasswords() { return currentUser && (currentUser.role === 'admin' || (ALLOW_TEACHERS_CHANGE_PASS && currentUser.role === 'teacher')); }

    const btnBurger = document.getElementById('btnBurgerMenu');
    const burgerDropdown = document.getElementById('burgerDropdown');
    btnBurger.addEventListener('click', e => { e.stopPropagation(); burgerDropdown.classList.toggle('hidden'); btnBurger.classList.toggle('open'); });
    document.addEventListener('click', e => {
        if (!burgerDropdown.contains(e.target) && e.target !== btnBurger) { burgerDropdown.classList.add('hidden'); btnBurger.classList.remove('open'); }
        const pop = document.getElementById('miniComposePopover');
        const fab = document.getElementById('fabComposeBtn');
        if (pop && fab && !pop.classList.contains('hidden') && !pop.contains(e.target) && !fab.contains(e.target)) closeMiniComposer();
    });

    document.getElementById('toggleBulkGenBtn').addEventListener('click', function() {
        const singleF = document.getElementById('singleStudentForm');
        const bulkF = document.getElementById('bulkStudentForm');
        bulkF.classList.toggle('hidden'); singleF.classList.toggle('hidden');
        this.textContent = bulkF.classList.contains('hidden') ? '📋 عدة أسماء' : '👤 تلميذ واحد';
    });
    window.toggleAccordion = id => document.getElementById(id)?.classList.toggle('hidden');
    window.changeUserPassword = async function(userId, displayName, currentPass = '') {
        if (!canChangePasswords()) return;
        const newPass = prompt(`أدخل كلمة المرور الجديدة لـ (${displayName}):`, currentPass || String(Math.floor(100000 + Math.random() * 900000)));
        if (!newPass || newPass.trim().length < 3) return;
        const fd = new FormData(); fd.append('action', 'change_user_password'); fd.append('user_id', userId); fd.append('new_password', newPass.trim());
        const data = await safeJsonFetch('api.php', { method: 'POST', body: fd });
        alert(data.message);
        if (data.status === 'success') await loadUsersList();
    };
    function switchSection(tabId) {
        if ((tabId === 'specialtiesSection' || tabId === 'adminSettingsSection') && (!currentUser || currentUser.role !== 'admin')) tabId = 'agendaSection';
        document.querySelectorAll('#staffMenuItems .menu-item[data-tab]').forEach(b => b.classList.toggle('active', b.dataset.tab === tabId));
        ALL_SECTIONS.forEach(id => document.getElementById(id)?.classList.add('hidden'));
        document.getElementById(tabId)?.classList.remove('hidden');
        burgerDropdown.classList.add('hidden'); btnBurger.classList.remove('open');
    }
    document.querySelectorAll('#staffMenuItems .menu-item[data-tab]').forEach(btn => btn.addEventListener('click', () => switchSection(btn.dataset.tab)));

    function parseStudentIdentity(rawFullName, fallbackIndex = null) {
        const match = String(rawFullName || '').trim().match(/^\[([^\]]+)\]\s*(.+)$/);
        return match ? { number: match[1].trim(), cleanName: match[2].trim() } : { number: fallbackIndex !== null ? String(fallbackIndex) : '', cleanName: String(rawFullName || '').trim() };
    }
    function getNextStudentNumber() {
        let maxNum = 0;
        allUsersData.forEach(u => {
            if (u.role === 'student') {
                const p = parseStudentIdentity(u.full_name);
                if (p.number && /^\d+$/.test(p.number)) maxNum = Math.max(maxNum, parseInt(p.number, 10));
            }
        });
        return Math.max(maxNum + 1, allUsersData.filter(u => u.role === 'student').length + 1);
    }
    function getNextSequentialUsernameNum() {
        let maxNum = 1000;
        allUsersData.forEach(u => { const m = String(u.username || '').match(/^st(\d+)$/i); if (m) maxNum = Math.max(maxNum, parseInt(m[1], 10)); });
        return maxNum + 1;
    }

    async function loadDynamicFilters(selectAfterAdd = null) {
        try {
            const data = await safeJsonFetch('api.php?action=get_filters');
            if (data.status === 'success') filtersData = data;
        } catch (e) {}
        populateFilterSelects(selectAfterAdd);
    }
    function populateFilterSelects(selectAfterAdd = null) {
        renderRegisterTeacherClassesPicker();
        const allClassList = filtersData.classes.map(c => c.filter_value);
        const teacherClasses = (currentUser && currentUser.role === 'teacher') ? getTeacherAllowedClasses() : allClassList;
        const effectiveTeacherClasses = teacherClasses.length ? teacherClasses : allClassList;
        const classOpts = effectiveTeacherClasses.map(v => `<option value="${v}">${v}</option>`).join('');
        const allClassOpts = allClassList.map(v => `<option value="${v}">${v}</option>`).join('');

        document.getElementById('teacherClassSelect').innerHTML = classOpts;
        document.getElementById('waComposerClass').innerHTML = classOpts;
        document.getElementById('singleStudentClass').innerHTML = '<option value="none">اختر الاختصاص...</option>' + allClassOpts;
        document.getElementById('bulkStudentClass').innerHTML = '<option value="none">— بدون تحديد اختصاص —</option>' + allClassOpts;
        document.getElementById('studentFirstClassSelect').innerHTML = allClassOpts;
        document.getElementById('filterStudentClass').innerHTML = '<option value="all">كل خانات الاختصاصات</option><option value="none">📌 غير محدد الاختصاص</option>' + allClassOpts;
        const docClassSel = document.getElementById('docImportClassSelect');
        if (docClassSel) docClassSel.innerHTML = '<option value="none">— بدون تحديد اختصاص —</option>' + allClassOpts;

        const typeOpts = filtersData.types.map(t => `<option value="${t.filter_value}">${t.filter_value}</option>`).join('');
        document.getElementById('teacherTypeSelect').innerHTML = typeOpts;
        document.getElementById('waComposerType').innerHTML = typeOpts;
        document.getElementById('filterType').innerHTML = '<option value="all">كل التصنيفات</option>' + typeOpts;
        document.getElementById('waFilterType').innerHTML = '<option value="all">كل التصنيفات</option>' + typeOpts;

        document.getElementById('adminClassChips').innerHTML = filtersData.classes.map(c => `<span class="chip">${c.filter_value} <button type="button" onclick="deleteFilter(${c.id}, '${c.filter_value}')">×</button></span>`).join('');
        document.getElementById('adminTypeChips').innerHTML = filtersData.types.map(t => `<span class="chip">${t.filter_value} <button type="button" onclick="deleteFilter(${t.id}, '${t.filter_value}')">×</button></span>`).join('');
    }

    document.getElementById('addSpecialtyDirectForm').addEventListener('submit', async e => {
        e.preventDefault();
        const inp = document.getElementById('newSpecialtyInput');
        if (!inp.value.trim()) return;
        const fd = new FormData(); fd.append('action', 'add_filter'); fd.append('filter_category', 'class_level'); fd.append('filter_value', inp.value.trim());
        const data = await safeJsonFetch('api.php', { method: 'POST', body: fd });
        alert(data.message);
        if (data.status === 'success') { inp.value = ''; await loadDynamicFilters(); renderUsersLists(); renderWhatsAppChat(); }
    });
    window.seedInstituteSpecialties = async function() {
        if (!confirm("هل تريد إضافة جميع اختصاصات المعاهد المهنية؟")) return;
        const existing = new Set(filtersData.classes.map(c => c.filter_value));
        let added = 0;
        for (const spec of INSTITUTE_SPECIALTIES) {
            if (!existing.has(spec)) {
                const fd = new FormData(); fd.append('action', 'add_filter'); fd.append('filter_category', 'class_level'); fd.append('filter_value', spec);
                const data = await safeJsonFetch('api.php', { method: 'POST', body: fd });
                if (data.status === 'success') added++;
            }
        }
        await loadDynamicFilters(); renderUsersLists(); renderWhatsAppChat();
        alert(`تمت إضافة ${added} اختصاص جديد بنجاح ✅`);
    };
    window.addCustomFilter = async function(category) {
        const val = prompt(category === 'class_level' ? "اسم الاختصاص الجديد:" : "اسم التصنيف الجديد:");
        if (!val || !val.trim()) return;
        const fd = new FormData(); fd.append('action', 'add_filter'); fd.append('filter_category', category); fd.append('filter_value', val.trim());
        const data = await safeJsonFetch('api.php', { method: 'POST', body: fd });
        alert(data.message);
        if (data.status === 'success') await loadDynamicFilters({ category, value: data.value });
    };
    window.deleteFilter = async function(id, name) {
        if (!confirm(`حذف (${name})؟`)) return;
        const fd = new FormData(); fd.append('action', 'delete_filter'); fd.append('filter_id', id);
        const data = await safeJsonFetch('api.php', { method: 'POST', body: fd });
        if (data.status === 'success') { await loadDynamicFilters(); renderUsersLists(); }
    };

    async function checkSession() {
        await loadDynamicFilters();
        try {
            const data = await safeJsonFetch('api.php?action=check_session');
            currentUser = (data.status === 'logged_in' && data.user && data.user.role) ? data.user : null;
        } catch (e) { currentUser = null; }
        routeUserByRole();
    }
    function routeUserByRole() {
        const authBox = document.getElementById('authBox');
        const loggedUserBar = document.getElementById('loggedUserBar');
        const staffMenuItems = document.getElementById('staffMenuItems');
        const footerCredit = document.getElementById('mainFooterCredit');
        stopStudentLivePolling();
        if (!currentUser) {
            authBox.classList.remove('hidden'); loggedUserBar.classList.add('hidden'); staffMenuItems.classList.add('hidden'); footerCredit.classList.add('hidden');
            ALL_SECTIONS.forEach(id => document.getElementById(id)?.classList.add('hidden'));
            renderRegisterTeacherClassesPicker();
            return;
        }
        setAuthFeedback('loginErrorMsg', '');
        setAuthFeedback('registerErrorMsg', '');
        authBox.classList.add('hidden'); loggedUserBar.classList.remove('hidden'); footerCredit.classList.remove('hidden');
        switchSection('agendaSection');
        if (currentUser.role === 'admin' || currentUser.role === 'teacher') {
            staffMenuItems.classList.remove('hidden');
            document.getElementById('staffWhatsAppShell').classList.remove('hidden');
            document.getElementById('studentAgendaCard').classList.add('hidden');
            document.getElementById('adminOnlyMenuItems').classList.toggle('hidden', currentUser.role !== 'admin');
            document.getElementById('headerRoleBadge').textContent = (currentUser.role === 'admin' ? '👑 ' : '👩‍🏫 ') + (currentUser.full_name || currentUser.username || 'حساب');
            if (currentUser.role === 'admin') {
                document.getElementById('adminNewName').value = currentUser.full_name || '';
                document.getElementById('adminNewUser').value = currentUser.username || '';
            }
            populateFilterSelects(); loadUsersList(); loadTasks();
        } else {
            staffMenuItems.classList.add('hidden');
            document.getElementById('staffWhatsAppShell').classList.add('hidden');
            document.getElementById('studentAgendaCard').classList.remove('hidden');
            document.getElementById('headerRoleBadge').textContent = '🎓 ' + (currentUser.full_name || currentUser.username || 'تلميذ');
            if (currentUser.class_level && currentUser.class_level !== 'none') {
                document.getElementById('studentChooseClassBox').classList.add('hidden');
                document.getElementById('studentChatToolbar').classList.remove('hidden');
                document.getElementById('studentClassBadgeText').textContent = currentUser.class_level;
                loadTasks(); startStudentLivePolling();
            } else {
                document.getElementById('studentChooseClassBox').classList.remove('hidden');
                document.getElementById('studentChatToolbar').classList.add('hidden');
            }
        }
    }
    window.confirmStudentOwnClass = async function() {
        const cls = document.getElementById('studentFirstClassSelect').value;
        const fd = new FormData(); fd.append('action', 'set_student_class'); fd.append('class_level', cls);
        const data = await safeJsonFetch('api.php', { method: 'POST', body: fd });
        if (data.status === 'success') { currentUser.class_level = data.class_level; routeUserByRole(); }
    };
    window.updateStudentClassByStaff = async function(userId, newClass) {
        const fd = new FormData(); fd.append('action', 'set_student_class'); fd.append('user_id', userId); fd.append('class_level', newClass);
        const data = await safeJsonFetch('api.php', { method: 'POST', body: fd });
        if (data.status === 'success') loadUsersList();
    };

    async function generateStudentsBatch(itemsArray, classLevel, triggerBtn, defaultBtnLabel) {
        triggerBtn.disabled = true; triggerBtn.textContent = "...";
        let nextUserNum = getNextSequentialUsernameNum();
        const createdList = [];
        try {
            for (const item of itemsArray) {
                const fd = new FormData();
                fd.append('action', 'quick_add_students');
                fd.append('student_names', `[${item.studentNum}] ${item.name}`);
                fd.append('class_level', classLevel);
                fd.append('custom_username', 'st' + nextUserNum);
                const data = await safeJsonFetch('api.php', { method: 'POST', body: fd });
                if (data.status === 'success' && data.created?.[0]) {
                    createdList.push({ ...data.created[0], studentNum: item.studentNum, cleanName: item.name });
                    nextUserNum++;
                }
            }
            if (createdList.length) {
                const box = document.getElementById('generatedStudentsResult');
                box.classList.remove('hidden');
                box.innerHTML = createdList.map(st => `<div class="compact-row" style="background:#fff; border-radius:6px; margin-bottom:0.25rem; padding:0.3rem 0.5rem;"><span>#${st.studentNum} ${st.cleanName} — <span class="code-pill">${st.username}</span> / <span class="code-pill">${st.password}</span></span></div>`).join('');
                await loadUsersList();
            }
        } finally { triggerBtn.disabled = false; triggerBtn.textContent = defaultBtnLabel; }
    }
    document.getElementById('singleStudentForm').addEventListener('submit', async e => {
        e.preventDefault();
        const name = document.getElementById('singleStudentName').value.trim();
        const studentNum = document.getElementById('singleStudentNumber').value.trim() || String(getNextStudentNumber());
        await generateStudentsBatch([{ studentNum, name }], document.getElementById('singleStudentClass').value, document.getElementById('btnSingleGen'), '+ توليد');
        document.getElementById('singleStudentName').value = '';
    });
    document.getElementById('bulkStudentForm').addEventListener('submit', async e => {
        e.preventDefault();
        const names = document.getElementById('bulkStudentNames').value.split('\n').map(s => s.trim()).filter(Boolean);
        let startNum = getNextStudentNumber();
        await generateStudentsBatch(names.map((name, idx) => ({ studentNum: String(startNum + idx), name })), document.getElementById('bulkStudentClass').value, document.getElementById('btnBulkGen'), '⚡ توليد للجميع');
        document.getElementById('bulkStudentNames').value = '';
    });

    document.getElementById('tabLogin').addEventListener('click', () => {
        document.getElementById('tabLogin').classList.add('active');
        document.getElementById('tabRegister').classList.remove('active');
        document.getElementById('loginForm').classList.remove('hidden');
        document.getElementById('registerForm').classList.add('hidden');
        setAuthFeedback('registerErrorMsg', '');
    });
    document.getElementById('tabRegister').addEventListener('click', () => {
        document.getElementById('tabRegister').classList.add('active');
        document.getElementById('tabLogin').classList.remove('active');
        document.getElementById('registerForm').classList.remove('hidden');
        document.getElementById('loginForm').classList.add('hidden');
        setAuthFeedback('loginErrorMsg', '');
        renderRegisterTeacherClassesPicker();
    });

    document.getElementById('loginForm').addEventListener('submit', async e => {
        e.preventDefault();
        const form = e.target;
        const btn = document.getElementById('btnLoginSubmit');
        const oldText = btn ? btn.textContent : 'دخول';
        setAuthFeedback('loginErrorMsg', '');
        if (btn) { btn.disabled = true; btn.textContent = 'جاري الدخول...'; }

        try {
            const fd = new FormData(form);
            fd.append('action', 'login');
            const data = await safeJsonFetch('api.php', { method: 'POST', body: fd });
            if (data.status === 'success' && data.user) {
                currentUser = data.user;
                form.reset();
                routeUserByRole();
            } else {
                setAuthFeedback('loginErrorMsg', data.message || 'اسم المستخدم أو كلمة المرور غير صحيحة.');
            }
        } catch (err) {
            setAuthFeedback('loginErrorMsg', 'تعذر الدخول: ' + (err.message || 'خطأ في الاتصال'));
        } finally {
            if (btn) { btn.disabled = false; btn.textContent = oldText; }
        }
    });

    document.getElementById('registerForm').addEventListener('submit', async e => {
        e.preventDefault();
        setAuthFeedback('registerErrorMsg', '');
        const selectedClasses = Array.from(document.querySelectorAll('.reg-teacher-class-cb:checked')).map(cb => cb.value);
        const taughtSubjects = parseSubjectsList(document.getElementById('registerTeacherSubjects').value);
        if (!selectedClasses.length || !taughtSubjects.length) {
            setAuthFeedback('registerErrorMsg', 'اختر الصفوف والمواد أولاً.');
            return;
        }
        registerSubjectsForClasses(selectedClasses, taughtSubjects);
        saveTeacherClassesForUsername(e.target.username.value.trim(), selectedClasses);
        saveStoredTeacherRequest({ id: 'req_' + Date.now(), full_name: e.target.full_name.value.trim(), username: e.target.username.value.trim(), role: 'teacher', status: 'pending', assigned_classes: selectedClasses, taught_subjects: taughtSubjects, from_local_fallback: true });
        const fd = new FormData(e.target); fd.append('action', 'register_teacher'); fd.append('requested_classes', JSON.stringify(selectedClasses)); fd.append('taught_subjects', JSON.stringify(taughtSubjects));
        try {
            const data = await safeJsonFetch('api.php', { method: 'POST', body: fd });
            alert(data.message || 'تم إرسال الطلب.');
        } catch (err) {
            alert('تم حفظ الطلب محلياً.');
        }
        e.target.reset(); document.getElementById('tabLogin').click();
    });

    document.getElementById('btnGlobalLogout').addEventListener('click', async () => {
        stopStudentLivePolling();
        try { await fetch('api.php?action=logout', { credentials: 'same-origin' }); } catch (e) {}
        currentUser = null; tasksData = []; routeUserByRole();
    });

    async function loadUsersList() {
        let serverUsers = [];
        try {
            const data = await safeJsonFetch('api.php?action=get_users');
            if (data.status === 'success') serverUsers = data.users || [];
        } catch (e) {}
        const storedReqs = getStoredTeacherRequests();
        const merged = [...serverUsers];
        storedReqs.forEach(req => { if (!merged.some(u => String(u.username || '').toLowerCase() === String(req.username || '').toLowerCase())) merged.push(req); else removeStoredTeacherRequest(req.username); });
        allUsersData = merged;
        document.getElementById('nextSeqBadge').textContent = `رقم التلميذ التالي: #${getNextStudentNumber()}`;
        document.getElementById('singleStudentNumber').value = getNextStudentNumber();
        renderUsersLists();
    }
    function renderUsersLists() {
        const isAdmin = currentUser && currentUser.role === 'admin';
        const allowPassBtn = canChangePasswords();
        const teachers = allUsersData.filter(u => u.role === 'teacher');
        const students = allUsersData.filter(u => u.role === 'student');
        document.getElementById('menuStudentsCount').textContent = students.length;
        document.getElementById('menuTeachersCount').textContent = teachers.length;
        const pendingTeachers = teachers.filter(u => u.status === 'pending');
        document.getElementById('pendingNotifDot').classList.toggle('hidden', !(pendingTeachers.length && isAdmin));
        document.getElementById('teachersPendingPill').classList.toggle('hidden', !(pendingTeachers.length && isAdmin));
        document.getElementById('teachersPendingPill').textContent = `${pendingTeachers.length} بانتظار التفعيل`;
        document.getElementById('teachersCountLabel').textContent = teachers.length;

        document.getElementById('teachersListContainer').innerHTML = teachers.length ? teachers.map((u, idx) => `
            <div class="compact-row ${u.status === 'pending' ? 'is-pending' : ''}">
                <div class="row-info" style="flex:1;">
                    <span class="row-name">${idx + 1}. ${u.full_name} ${u.status === 'pending' ? '<span class="tag tag-red">⏳ جديد</span>' : ''}</span>
                    <span class="row-creds">اليوزر: <span class="code-pill">${u.username}</span>${isAdmin && u.plain_pass ? ` | الباس: <span class="code-pill">${u.plain_pass}</span>` : ''}</span>
                </div>
                <div class="row-actions">
                    ${isAdmin ? `<button type="button" class="btn-xs btn-file" onclick="editTeacherClassesByAdmin('${u.id}','${u.username}','${u.full_name}')">📚 الصفوف</button>` : ''}
                    ${allowPassBtn && !u.from_local_fallback ? `<button type="button" class="btn-xs btn-pass" onclick="changeUserPassword(${u.id},'${u.full_name}','${u.plain_pass || ''}')">🔑 باس</button>` : ''}
                    ${u.status === 'pending' && isAdmin ? `<button class="btn-xs btn-done is-done" onclick="approveUser('${u.id}','${u.username}')">✔️ تفعيل</button>` : ''}
                    <button class="btn-xs btn-del" onclick="deleteUser('${u.id}','${u.full_name}','${u.username}')">حذف</button>
                </div>
            </div>`).join('') : '<div class="empty-state">لا يوجد معلمات أو أساتذة.</div>';

        const searchQ = (document.getElementById('searchStudentInput').value || '').trim().toLowerCase();
        const classQ = document.getElementById('filterStudentClass').value;
        const filteredStudents = students.filter(s => (!searchQ || s.full_name.toLowerCase().includes(searchQ) || s.username.toLowerCase().includes(searchQ)) && (classQ === 'all' || (s.class_level || 'none') === classQ));
        document.getElementById('studentsCountLabel').textContent = `${filteredStudents.length} تلميذ`;
        const groupsMap = {};
        filteredStudents.forEach(st => { const k = (st.class_level && st.class_level !== 'none') ? st.class_level : 'unassigned'; (groupsMap[k] = groupsMap[k] || []).push(st); });
        document.getElementById('studentsGroupedContainer').innerHTML = Object.keys(groupsMap).map((key, gIdx) => `
            <div class="specialty-group-card ${key === 'unassigned' ? 'unassigned' : ''}">
                <div class="specialty-group-head" onclick="toggleAccordion('specGroupBody_${gIdx}')"><span class="specialty-title">${key === 'unassigned' ? '📌 غير محدد الاختصاص' : `⚡ ${key}`}</span><span class="specialty-count">${groupsMap[key].length} تلميذ</span></div>
                <div class="specialty-group-body" id="specGroupBody_${gIdx}">${groupsMap[key].map((u, idx) => {
                    const p = parseStudentIdentity(u.full_name, idx + 1);
                    return `<div class="compact-row"><div class="row-info"><span class="row-name"><span class="student-num-badge">#${p.number}</span> ${p.cleanName}</span><span class="row-creds">اليوزر: <span class="code-pill">${u.username}</span>${isAdmin && u.plain_pass ? ` | الباس: <span class="code-pill">${u.plain_pass}</span>` : ''}</span></div><div class="row-actions"><select class="mini-select" onchange="updateStudentClassByStaff(${u.id}, this.value)"><option value="none">بدون اختصاص</option>${filtersData.classes.map(c => `<option value="${c.filter_value}" ${u.class_level === c.filter_value ? 'selected' : ''}>${c.filter_value}</option>`).join('')}</select><button class="btn-xs btn-del" onclick="deleteUser(${u.id},'${p.cleanName}')">حذف</button></div></div>`;
                }).join('')}</div>
            </div>`).join('') || '<div class="empty-state">لا يوجد تلاميذ.</div>';
    }
    document.getElementById('searchStudentInput').addEventListener('input', renderUsersLists);
    document.getElementById('filterStudentClass').addEventListener('change', renderUsersLists);
    window.approveUser = async (id, username = '') => {
        if (String(id).startsWith('req_')) {
            const list = getStoredTeacherRequests().map(item => String(item.id) === String(id) ? { ...item, status: 'active' } : item);
            localStorage.setItem(PENDING_TEACHER_REQUESTS_KEY, JSON.stringify(list)); loadUsersList(); return;
        }
        const fd = new FormData(); fd.append('action', 'approve_user'); fd.append('user_id', id);
        const data = await safeJsonFetch('api.php', { method: 'POST', body: fd }); alert(data.message);
        if (username) removeStoredTeacherRequest(username); loadUsersList();
    };
    window.deleteUser = async (id, name, username = '') => {
        if (!confirm(`حذف (${name})؟`)) return;
        if (String(id).startsWith('req_')) { removeStoredTeacherRequest(username); loadUsersList(); return; }
        const fd = new FormData(); fd.append('action', 'delete_user'); fd.append('user_id', id);
        const data = await safeJsonFetch('api.php', { method: 'POST', body: fd }); alert(data.message);
        if (username) removeStoredTeacherRequest(username); loadUsersList(); loadTasks();
    };
    document.getElementById('adminSettingsForm').addEventListener('submit', async e => {
        e.preventDefault(); const fd = new FormData(e.target); fd.append('action', 'update_admin_credentials');
        const data = await safeJsonFetch('api.php', { method: 'POST', body: fd });
        alert(data.message); if (data.status === 'success') checkSession();
    });

    document.getElementById('taskForm').addEventListener('submit', async e => {
        e.preventDefault();
        const pubBtn = document.getElementById('btnPublish');
        await applyPdfScanAction('teacher', e.target, pubBtn, '🚀 نشر في المفكرة');
        const fd = new FormData(e.target); fd.append('action', 'add_task');
        const data = await safeJsonFetch('api.php', { method: 'POST', body: fd });
        alert(data.message);
        if (data.status === 'success') {
            unlockTeacherRoom(document.getElementById('teacherClassSelect').value, document.getElementById('publishSubjectInput').value);
            e.target.reset();
            scannedPdfNamesPublish = [];
            renderPdfScanUI('teacher', scannedPdfNamesPublish);
            await loadDynamicFilters();
            loadTasks();
            switchSection('agendaSection');
        }
    });

    async function recordUserView(taskId) {
        if (!currentUser) return;
        const key = `${currentUser.id || currentUser.username}_${taskId}`;
        if (!recordedTaskViews.includes(key)) { recordedTaskViews.push(key); localStorage.setItem('instituteRecordedTaskViews', JSON.stringify(recordedTaskViews)); }
        try { const fd = new FormData(); fd.append('action', 'mark_task_seen'); fd.append('task_id', taskId); await fetch('api.php', { method: 'POST', body: fd, credentials: 'same-origin' }); } catch (e) {}
    }
    window.toggleTaskViewers = function(taskId) { openViewersTaskIds[taskId] = !openViewersTaskIds[taskId]; renderWhatsAppChat(); };
    function getTaskViewersList(task) { return task.seen_by || task.viewers || task.views || []; }
    async function loadTasks(silent = false) {
        try {
            const data = await safeJsonFetch('api.php?action=get_tasks');
            if (data.status === 'success') {
                tasksData = data.tasks; renderTeacherSubjectSuggestions();
                if (currentUser.role === 'student') { syncStudentSubjectsAndNotifications(tasksData); renderStudentCategoriesBar(); renderTasks(); }
                else renderWhatsAppChat();
            }
        } catch (e) {}
    }
    ['filterType', 'filterDate'].forEach(id => document.getElementById(id).addEventListener('change', renderTasks));
    document.getElementById('filterSubject').addEventListener('input', renderTasks);
    window.toggleComplete = id => { const s = String(id); completedIds = completedIds.includes(s) ? completedIds.filter(x => x !== s) : [...completedIds, s]; localStorage.setItem('instituteCompletedTasks', JSON.stringify(completedIds)); renderTasks(); };
    window.deleteTask = async id => { if (!confirm("حذف هذا المنشور؟")) return; const fd = new FormData(); fd.append('action', 'delete_task'); fd.append('task_id', id); const data = await safeJsonFetch('api.php', { method: 'POST', body: fd }); if (data.status === 'success') loadTasks(true); };
    function renderTasks() {
        if (!currentUser || currentUser.role !== 'student') return;
        const list = document.getElementById('taskList');
        const fClass = String(currentUser.class_level || '').trim();
        const fType = document.getElementById('filterType').value;
        const fSub = document.getElementById('filterSubject').value.trim().toLowerCase();
        const fDate = document.getElementById('filterDate').value;
        const filtered = tasksData.filter(t => (!fClass || fClass === 'none' || String(t.class_level || '').trim() === fClass) && (selectedStudentCategory === 'all' || (t.subject_name || '').trim() === selectedStudentCategory) && (fType === 'all' || t.task_type === fType) && (!fSub || (t.subject_name || '').toLowerCase().includes(fSub) || (t.description || '').toLowerCase().includes(fSub)) && (!fDate || t.due_date === fDate));
        document.getElementById('tasksCounterBadge').textContent = `${filtered.length} منشور`;
        list.innerHTML = filtered.length ? [...filtered].reverse().map(task => `<div class="wa-bubble ${completedIds.includes(String(task.id)) ? 'completed-bubble' : ''} ${isTaskUnread(task) ? 'is-unread-bubble' : ''}" data-task-id="${task.id}" data-unread="${isTaskUnread(task) ? '1' : '0'}"><div class="wa-bubble-sender"><span>👩‍🏫 ${task.teacher_name}</span><div class="tags">${isTaskUnread(task) ? '<span class="tag tag-new-alert">🔔 جديد</span>' : ''}<span class="tag tag-blue">${task.task_type}</span><span class="tag tag-gray">${task.class_level} • ${task.subject_name}</span></div></div><div class="task-subject">${task.task_type} • ${task.subject_name} • 📅 ${task.due_date}</div><div class="task-body">${task.description}</div><div class="task-footer"><span>🕒 ${(task.created_at || '').slice(0, 16)}</span><button class="btn-xs btn-done ${completedIds.includes(String(task.id)) ? 'is-done' : ''}" onclick="toggleComplete(${task.id})">${completedIds.includes(String(task.id)) ? '✔️ منجز' : '⬜ إنجاز'}</button></div></div>`).join('') : '<div class="empty-state">لا توجد منشورات.</div>';
        list.scrollTop = list.scrollHeight; setupAutoSeenOnViewport(list);
    }

    (function initDocBulkImporter() {
        const fileInput = document.getElementById('docImportFileInput');
        const fileLabel = document.getElementById('docImportFileLabel');
        const fileBox = document.getElementById('docImportBox');
        const classSelect = document.getElementById('docImportClassSelect');
        const roleSelect = document.getElementById('docImportDefaultRole');
        const extractBtn = document.getElementById('btnExtractDocNames');
        const saveBtn = document.getElementById('btnSaveImportedAccounts');
        const copyBtn = document.getElementById('btnCopyAllImported');
        const statusEl = document.getElementById('docImportStatusText');
        const fallbackBox = document.getElementById('docManualFallbackBox');
        const fallbackText = document.getElementById('docManualTextFallback');
        const fallbackBtn = document.getElementById('btnParseManualFallback');
        const previewBox = document.getElementById('importedAccountsPreview');
        const countBadge = document.getElementById('importedNamesCountBadge');
        if (!fileInput || !extractBtn) return;

        let generatedDrafts = [];

        fileInput.addEventListener('change', () => {
            const f = fileInput.files?.[0];
            fileLabel.textContent = f ? f.name : 'اختر ملف PDF أو DOCX...';
            fileBox.classList.toggle('has-file', !!f);
            fallbackBox.classList.remove('hidden');
            statusEl.textContent = '';
        });

        function generateCleanPassword(length = 6) {
            const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
            return Array.from({ length }, () => chars.charAt(Math.floor(Math.random() * chars.length))).join('');
        }

        function detectClassFromLine(line, fallbackClass) {
            const raw = String(line || '').trim();
            const norm = raw.toLowerCase();
            const known = [...(filtersData.classes || []).map(c => c.filter_value), ...INSTITUTE_SPECIALTIES];
            for (const spec of known) {
                if (spec && norm.includes(String(spec).toLowerCase())) return spec;
            }
            const codeMatch = raw.match(/\b(BP|BT[1-3]|TS[1-2])\b/i);
            const code = codeMatch ? codeMatch[1].toUpperCase() : '';
            if (/(إدارة|تسويق|ادارة)/.test(raw) && code) {
                const match = known.find(s => /(إدارة|تسويق|ادارة)/.test(s) && s.toUpperCase().includes(code));
                if (match) return match;
            }
            return fallbackClass;
        }

        function detectRoleFromLine(line, fallbackRole) {
            if (/(معلمة|معلم|أستاذ|استاذ|مدرسة|مدرس|(^|\s)[أد]\.)/i.test(line)) return 'teacher';
            if (/(تلميذ|تلميذة|طالب|طالبة)/i.test(line)) return 'student';
            return fallbackRole;
        }

        function cleanPersonName(rawLine, detectedClass) {
            let s = String(rawLine || '');
            if (detectedClass && detectedClass !== 'none') {
                const escaped = detectedClass.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                s = s.replace(new RegExp(escaped, 'gi'), ' ');
            }
            return joinBrokenArabicName(
                s.replace(/\b(BP|BT[1-3]|TS[1-2])\b/gi, ' ')
                 .replace(/[\(\)\[\]—–\-|]+/g, ' ')
                 .replace(/^[\s•*#\d\.]+/, '')
            );
        }

        function parseLinesToAccounts(rawText, defaultRole, fallbackClass) {
            const normalized = fixBrokenArabicPdfText(rawText);
            const lines = normalized.split(/\r?\n/).map(l => l.trim()).filter(l => l.length >= 2);
            let stSeq = getNextSequentialUsernameNum();
            let trSeq = 101;
            let stNum = getNextStudentNumber();
            const usedUsernames = new Set(allUsersData.map(u => String(u.username || '').toLowerCase()));
            const drafts = [];

            lines.forEach(line => {
                const role = detectRoleFromLine(line, defaultRole);
                const detectedClass = role === 'student' ? detectClassFromLine(line, fallbackClass) : 'none';
                const cleanName = cleanPersonName(line, detectedClass);
                if (!cleanName || cleanName.length < 2) return;
                let username = '';
                if (role === 'teacher') { do { username = 'tr' + trSeq++; } while (usedUsernames.has(username)); }
                else { do { username = 'st' + stSeq++; } while (usedUsernames.has(username)); }
                usedUsernames.add(username);
                drafts.push({ raw_name: cleanName, full_name: role === 'student' ? `[${stNum++}] ${cleanName}` : cleanName, username, password: generateCleanPassword(6), role, class_level: detectedClass });
            });
            return drafts;
        }

        function renderDraftsPreview() {
            countBadge.textContent = `${generatedDrafts.length} حساب`;
            if (!generatedDrafts.length) { previewBox.classList.add('hidden'); previewBox.innerHTML = ''; return; }
            previewBox.classList.remove('hidden');
            previewBox.innerHTML = generatedDrafts.map((item, idx) => `
                <div class="compact-row" style="background:#fff; border-radius:6px; margin-bottom:0.25rem; padding:0.35rem 0.5rem;">
                    <div class="row-info">
                        <span class="row-name" dir="auto"><span class="tag ${item.role === 'teacher' ? 'tag-teacher' : 'tag-blue'}">${item.role === 'teacher' ? '👩‍🏫 معلمة/أستاذ' : '🎓 تلميذ'}</span> ${item.full_name}</span>
                        <span class="row-creds">اليوزر: <span class="code-pill">${item.username}</span> | الباس: <span class="code-pill">${item.password}</span>${item.class_level && item.class_level !== 'none' ? ` | الصف: <strong>${item.class_level}</strong>` : ''}</span>
                    </div>
                    <div class="row-actions">
                        <button type="button" class="btn-xs btn-file" style="margin:0;" onclick="window.__editImportedName(${idx})">✏️ تعديل</button>
                        <select class="mini-select" onchange="window.__updateImportedRole(${idx}, this.value)">
                            <option value="student" ${item.role === 'student' ? 'selected' : ''}>تلميذ</option>
                            <option value="teacher" ${item.role === 'teacher' ? 'selected' : ''}>معلمة/أستاذ</option>
                        </select>
                        <button type="button" class="btn-xs btn-del" onclick="window.__removeImportedRow(${idx})">✕</button>
                    </div>
                </div>`).join('');
        }

        window.__editImportedName = function(idx) {
            const item = generatedDrafts[idx];
            if (!item) return;

            const currentClean = String(item.full_name || '').replace(/^\[[^\]]+\]\s*/, '').trim();
            const updated = prompt('تعديل الاسم قبل الحفظ:', currentClean);
            if (updated === null) return;

            const cleanName = joinBrokenArabicName(updated);
            if (!cleanName) return alert('الاسم لا يمكن أن يكون فارغاً.');

            const numMatch = String(item.full_name || '').match(/^(\[[^\]]+\])\s*/);
            item.raw_name = cleanName;
            item.full_name = (item.role === 'student' && numMatch) ? `${numMatch[1]} ${cleanName}` : cleanName;
            renderDraftsPreview();
        };

        window.__updateImportedRole = function(idx, newRole) {
            if (!generatedDrafts[idx]) return;
            generatedDrafts[idx].role = newRole;
            generatedDrafts[idx].class_level = newRole === 'student' ? classSelect.value : 'none';
            renderDraftsPreview();
        };
        window.__removeImportedRow = function(idx) { generatedDrafts.splice(idx, 1); renderDraftsPreview(); };

        extractBtn.addEventListener('click', async () => {
            const file = fileInput.files?.[0];
            if (!file) return alert('يرجى اختيار ملف PDF أو Word أولاً.');
            extractBtn.disabled = true; extractBtn.textContent = '⏳ جاري الاستخراج...';
            const lowerName = file.name.toLowerCase();
            let extractedText = '';
            try {
                if (lowerName.endsWith('.pdf')) extractedText = await extractPdfLinesInBrowser(file);
                if (!extractedText.trim() && (lowerName.endsWith('.txt') || lowerName.endsWith('.csv'))) extractedText = await file.text();
                if (!extractedText.trim()) { fallbackBox.classList.remove('hidden'); statusEl.textContent = 'تعذر استخراج النص تلقائياً — يمكنك الكتابة أو اللصق في الصندوق بالأسفل.'; return; }
                generatedDrafts = parseLinesToAccounts(extractedText, roleSelect.value, classSelect.value);
                statusEl.textContent = `تم استخراج ${generatedDrafts.length} حساب.`;
                renderDraftsPreview();
            } finally { extractBtn.disabled = false; extractBtn.textContent = '🔍 استخراج الأسامي والصفوف'; }
        });

        fallbackBtn.addEventListener('click', () => {
            const txt = fallbackText.value.trim();
            if (!txt) return alert('اكتب أو الصق الأسامي أولاً.');
            generatedDrafts = parseLinesToAccounts(txt, roleSelect.value, classSelect.value);
            statusEl.textContent = `تم توليد ${generatedDrafts.length} حساب من النص المكتوب.`;
            renderDraftsPreview();
        });

        saveBtn.addEventListener('click', async () => {
            if (!generatedDrafts.length) return alert('لا توجد حسابات مولّدة لحفظها.');
            saveBtn.disabled = true; saveBtn.textContent = '⏳ جاري الحفظ...';
            let savedCount = 0;
            try {
                for (const acc of generatedDrafts) {
                    const fd = new FormData();
                    fd.append('action', 'quick_add_students');
                    fd.append('student_names', acc.full_name);
                    fd.append('class_level', acc.class_level || 'none');
                    fd.append('custom_username', acc.username);
                    fd.append('custom_password', acc.password);
                    fd.append('role', acc.role);
                    const data = await safeJsonFetch('api.php', { method: 'POST', body: fd });
                    if (data.status === 'success') savedCount++;
                }
                alert(`تم حفظ ${savedCount} حساب بنجاح ✅`);
                await loadUsersList();
            } finally { saveBtn.disabled = false; saveBtn.textContent = '💾 حفظ الكل في النظام'; }
        });

        copyBtn.addEventListener('click', () => {
            if (!generatedDrafts.length) return alert('لا يوجد شيء لنسخه.');
            navigator.clipboard.writeText(generatedDrafts.map(d => `${d.full_name} | ${d.username} | ${d.password}`).join('\n'));
            const old = copyBtn.textContent; copyBtn.textContent = '✔️ تم النسخ'; setTimeout(() => copyBtn.textContent = old, 1300);
        });
    })();

    (async function safeBoot() {
        try { renderRegisterTeacherClassesPicker(); await checkSession(); }
        catch (e) { document.getElementById('authBox')?.classList.remove('hidden'); renderRegisterTeacherClassesPicker(); }
    })();
</script>
</body>
</html>
