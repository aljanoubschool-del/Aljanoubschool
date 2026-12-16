<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المفكرة الإلكترونية - معهد الجنوب</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap');
        :root {
            --primary: #0f172a;
            --accent: #2563eb;
            --accent-hover: #1d4ed8;
            --bg: #f1f5f9;
            --card: #ffffff;
            --border: #e2e8f0;
            --text: #1e293b;
            --muted: #64748b;
            --success: #10b981;
            --danger: #ef4444;
            --whatsapp: #25D366;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Cairo', sans-serif; }
        body { background: var(--bg); color: var(--text); line-height: 1.6; padding-bottom: 3rem; }

        /* الهيدر النظيف */
        .topbar {
            background: var(--primary);
            color: #fff;
            padding: 1rem 1.2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .topbar-inner {
            max-width: 820px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.8rem;
        }
        .brand { display: flex; align-items: center; gap: 0.6rem; }
        .brand-logo {
            width: 38px; height: 38px;
            background: var(--accent);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; font-weight: 800;
        }
        .brand-title { font-size: 1.1rem; font-weight: 800; line-height: 1.2; }
        .brand-sub { font-size: 0.75rem; color: #94a3b8; }

        .user-controls { display: flex; align-items: center; gap: 0.6rem; }
        .user-badge {
            background: rgba(255,255,255,0.1);
            padding: 0.3rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .btn-logout {
            background: rgba(239, 68, 68, 0.15);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.3);
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
        }

        .container { max-width: 820px; margin: 1.5rem auto 0; padding: 0 1rem; }

        /* البطاقات */
        .card {
            background: var(--card);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 4px 12px rgba(0,0,0,0.03);
            border: 1px solid var(--border);
            margin-bottom: 1.2rem;
        }
        .card-title {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* شريط التبويبات للإدارة والأساتذة */
        .nav-tabs {
            display: flex;
            gap: 0.5rem;
            background: #e2e8f0;
            padding: 0.35rem;
            border-radius: 12px;
            margin-bottom: 1.2rem;
        }
        .nav-tab {
            flex: 1;
            padding: 0.65rem 0.5rem;
            border: none;
            background: transparent;
            border-radius: 9px;
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--muted);
            cursor: pointer;
            transition: 0.2s;
        }
        .nav-tab.active {
            background: #fff;
            color: var(--primary);
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }

        /* النماذج والحقول */
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 0.9rem; margin-bottom: 0.9rem; }
        .form-group { display: flex; flex-direction: column; margin-bottom: 0.85rem; }
        label { font-size: 0.85rem; font-weight: 700; color: var(--text); margin-bottom: 0.3rem; }
        input, select, textarea {
            width: 100%;
            padding: 0.7rem 0.85rem;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.92rem;
            background: #f8fafc;
            color: var(--text);
            outline: none;
            transition: 0.2s;
        }
        input:focus, select:focus, textarea:focus {
            background: #fff;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .input-row { display: flex; gap: 0.4rem; }
        .btn-mini {
            background: #e2e8f0; color: var(--primary);
            border: none; border-radius: 10px;
            padding: 0 0.85rem; font-weight: 700; font-size: 0.85rem;
            cursor: pointer; white-space: nowrap;
        }

        /* الأزرار */
        .btn {
            width: 100%;
            padding: 0.8rem 1.2rem;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-primary:hover { background: var(--accent-hover); }
        .btn-success { background: var(--success); color: #fff; }
        .btn-dark { background: var(--primary); color: #fff; }

        /* تسجيل الدخول */
        .login-wrap { max-width: 440px; margin: 2rem auto; }
        .
