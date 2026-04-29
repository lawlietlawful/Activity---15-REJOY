<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Student Portal' }}</title>
    <style>
        :root {
            --accent: #22c55e;
            --accent2: #16a34a;
            --accent-soft: #dcfce7;
            --dark: #0f172a;
            --muted: #64748b;
            --line: #e2e8f0;
            --paper: #ffffff;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
            background:
                radial-gradient(circle at 12% 85%, rgba(34, 197, 94, .12) 0%, transparent 36%),
                radial-gradient(circle at 85% 12%, rgba(34, 197, 94, .14) 0%, transparent 30%),
                linear-gradient(145deg, #f8fafc 0%, #edf7f1 100%);
            color: var(--dark);
        }
        .shell {
            width: 100%;
            max-width: 1080px;
            padding: 26px;
        }
        .panel {
            display: grid;
            grid-template-columns: 1.15fr 460px;
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(15, 23, 42, .14);
        }
        .left {
            padding: 42px;
            background:
                radial-gradient(circle at 85% 16%, rgba(34, 197, 94, .28) 0%, transparent 33%),
                linear-gradient(180deg, #0b1324 0%, #152238 100%);
            color: #e2e8f0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .brand {
            font-size: 14px;
            letter-spacing: .16em;
            font-weight: 800;
            color: #86efac;
            text-transform: uppercase;
        }
        .badge {
            display: inline-flex;
            width: max-content;
            margin-top: 14px;
            padding: 7px 12px;
            border-radius: 999px;
            background: rgba(34, 197, 94, .16);
            border: 1px solid rgba(134, 239, 172, .35);
            color: #bbf7d0;
            font-weight: 700;
            font-size: 12px;
        }
        .left h1 {
            margin: 18px 0 10px;
            font-size: 40px;
            line-height: 1.08;
            color: #fff;
            letter-spacing: -.02em;
        }
        .left p {
            margin: 0;
            color: #cbd5e1;
            line-height: 1.7;
            max-width: 460px;
            font-size: 15px;
        }
        .left small {
            color: #94a3b8;
            font-weight: 600;
            font-size: 13px;
        }
        .right {
            padding: 40px 34px;
            background: #fcfffd;
        }
        .right h2 {
            margin: 0;
            font-size: 34px;
            color: #0f172a;
            letter-spacing: -.02em;
        }
        .sub {
            margin: 7px 0 18px;
            color: var(--muted);
            font-size: 13px;
        }
        .field-group { margin-bottom: 2px; }
        .password-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0;
        }
        label {
            display: block;
            margin: 10px 0 5px;
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
        }
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-size: 14px;
            background: #fff;
            transition: .15s;
        }
        input:focus {
            outline: none;
            border-color: rgba(34, 197, 94, .8);
            box-shadow: 0 0 0 4px rgba(34, 197, 94, .12);
        }
        .btn {
            width: 100%;
            margin-top: 12px;
            padding: 11px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #fff;
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            transition: .15s;
        }
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(34, 197, 94, .28);
        }
        .meta {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 12px;
            color: var(--muted);
        }
        .meta a {
            color: #15803d;
            font-weight: 800;
            text-decoration: none;
        }
        .meta a:hover { text-decoration: underline; }
        .alert {
            margin-bottom: 12px;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
        }
        .alert-success {
            background: #eafaf1;
            border: 1px solid #bde8cc;
            color: #0f5132;
        }
        .alert-error {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #9f1239;
        }
        .message-slot { min-height: 52px; }
        .security-note {
            margin-top: 12px;
            border: 1px solid #dcfce7;
            background: var(--accent-soft);
            color: #14532d;
            border-radius: 12px;
            padding: 9px 12px;
            font-size: 12px;
            font-weight: 600;
        }
        @media (max-width: 980px) {
            .panel { grid-template-columns: 1fr; }
            .left { min-height: 280px; padding: 30px; }
            .left h1 { font-size: 32px; }
            .right { padding: 28px 22px; }
        }
    </style>
    @stack('auth-page-styles')
</head>
<body>
    <div class="shell">
        <div class="panel">
            <div class="left">
                <div>
                    <div class="brand">Student Portal</div>
                    <span class="badge">{{ $leftBadge ?? 'Secure Role-Based Access' }}</span>
                    <h1>{!! $leftTitle ?? 'Student Information<br>System' !!}</h1>
                    <p>{{ $leftDescription ?? 'Admin can manage student records with full control. Students can only view their own dashboard after verified signup.' }}</p>
                </div>
                <small>{{ $leftFooter ?? 'Student login uses Student ID as username.' }}</small>
            </div>

            <div class="right">
                <h2>{{ $formTitle ?? 'Login' }}</h2>
                <div class="sub">{{ $formSubtitle ?? 'Use admin or your Student ID to continue.' }}</div>

                @yield('form-content')
            </div>
        </div>
    </div>
</body>
</html>

