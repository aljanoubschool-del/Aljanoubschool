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
            justify-content:
