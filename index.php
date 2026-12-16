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
            border: 1px solid #
