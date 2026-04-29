<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Student Information System' }}</title>
    <style>
        :root{
            --green:#2bb673;
            --green-2:#41c87f;
            --green-soft:#e9fbf1;
            --bg:#f3f6f5;
            --card:#ffffff;
            --text:#0f172a;
            --muted:#64748b;
            --line:#e5e7eb;
            --danger:#b91c1c;
        }
        *{box-sizing:border-box}
        body{
            margin:0;
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
            background: radial-gradient(circle at 92% 18%, rgba(43,182,115,.20) 0%, transparent 32%),
                        linear-gradient(180deg, #f7faf9 0%, var(--bg) 100%);
            color:var(--text);
        }
        a{color:inherit}
        .app{
            display:grid;
            grid-template-columns: 240px 1fr;
            min-height:100vh;
        }
        .sidebar{
            background: #f6fbf8;
            border-right:1px solid var(--line);
            padding:18px 14px;
        }
        .logo{
            font-weight:800;
            letter-spacing:.4px;
            color:var(--green);
            font-size:18px;
            margin-bottom:14px;
        }
        .profile{
            display:flex;
            align-items:center;
            gap:10px;
            background:var(--card);
            border:1px solid var(--line);
            border-radius:14px;
            padding:10px;
            margin-bottom:14px;
        }
        .avatar{
            width:38px;height:38px;border-radius:50%;
            background:linear-gradient(135deg, var(--green), var(--green-2));
            display:flex;align-items:center;justify-content:center;
            color:#fff;font-weight:800;
        }
        .p-name{font-weight:700;font-size:13px;margin:0}
        .p-role{font-size:12px;color:var(--muted);margin:2px 0 0}
        .nav{
            display:flex;flex-direction:column;gap:6px;margin-top:10px;
        }
        .nav a{
            display:flex;gap:10px;align-items:center;
            padding:10px 10px;border-radius:12px;
            color:#0f172a;text-decoration:none;font-weight:600;font-size:13px;
        }
        .nav a .icon{
            width:18px;height:18px;display:inline-flex;align-items:center;justify-content:center;
            color:var(--muted);
        }
        .nav a.active{
            background:var(--green-soft);
            color:#0b3b24;
            border:1px solid #c9f4dc;
        }
        .nav a.active .icon{color:#0b3b24}
        .nav small{color:var(--muted);font-weight:600}
        .content{
            padding:18px 20px;
        }
        .topbar{
            display:flex;justify-content:space-between;align-items:center;gap:10px;
            background:var(--card);
            border:1px solid var(--line);
            border-radius:16px;
            padding:12px 14px;
            margin-bottom:14px;
        }
        .top-left{
            display:flex;gap:14px;align-items:center;color:var(--muted);font-size:12px;
        }
        .top-actions{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
        .btn{
            border:none;border-radius:10px;
            padding:9px 12px;font-size:13px;font-weight:700;
            cursor:pointer;text-decoration:none;display:inline-block;
            transition: transform .12s ease, box-shadow .12s ease, opacity .12s ease;
        }
        .btn:hover{transform: translateY(-1px); box-shadow:0 8px 18px rgba(15,23,42,.10)}
        .btn:active{transform: translateY(0)}
        .btn-green{background:linear-gradient(135deg,var(--green),var(--green-2));color:#fff}
        .btn-outline{
            background:#fff;border:1px solid #cbd5e1;color:#0f172a;
        }
        .btn-danger{background:var(--danger);color:#fff}
        .btn-sm{padding:7px 10px; border-radius:10px; font-size:12px}
        .card{
            background:var(--card);
            border:1px solid var(--line);
            border-radius:16px;
            padding:14px;
            box-shadow:0 10px 24px rgba(15,23,42,.06);
        }
        .muted{color:var(--muted)}
        .pill{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:5px 10px;
            border-radius:999px;
            font-size:12px;
            font-weight:800;
            background:var(--green-soft);
            border:1px solid #c9f4dc;
            color:#0b3b24;
        }
        .table-wrap{
            border:1px solid var(--line);
            border-radius:14px;
            overflow:hidden;
            background:#fff;
        }
        table{width:100%; border-collapse:collapse}
        thead th{
            background:var(--green-soft);
            text-align:left;
            padding:12px 10px;
            font-size:13px;
            letter-spacing:.2px;
        }
        tbody td{
            padding:11px 10px;
            border-top:1px solid #edf2f7;
            font-size:14px;
        }
        tbody tr:hover{background:#f6fffa}
        .field, .select{
            width:100%;
            padding:9px 10px;
            border:1px solid #cfd8e3;
            border-radius:10px;
            font-size:13px;
            background:#fff;
            outline:none;
        }
        .field:focus, .select:focus{
            border-color: rgba(43,182,115,.65);
            box-shadow: 0 0 0 4px rgba(43,182,115,.12);
        }
        @media (max-width: 980px){
            .app{grid-template-columns: 1fr}
            .sidebar{border-right:none;border-bottom:1px solid var(--line)}
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="logo">SIS</div>

        @auth
            <div class="profile">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <p class="p-name">{{ auth()->user()->name }}</p>
                    <p class="p-role">{{ ucfirst(auth()->user()->role) }}</p>
                </div>
            </div>
        @endauth

        <div class="nav">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a class="{{ request()->is('admin/students*') ? 'active' : '' }}" href="/admin/students">
                        <span class="icon">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">
                                <path d="M16 11c1.66 0 2.99-1.57 2.99-3.5S17.66 4 16 4s-3 1.57-3 3.5S14.34 11 16 11zm-8 0c1.66 0 2.99-1.57 2.99-3.5S9.66 4 8 4 5 5.57 5 7.5 6.34 11 8 11zm0 2c-2.33 0-7 1.17-7 3.5V20h14v-3.5C15 14.17 10.33 13 8 13zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V20h7v-3.5c0-2.33-4.67-3.5-7-3.5z"/>
                            </svg>
                        </span>
                        Students
                    </a>
                    <small>Admin Tools</small>
                @else
                    <a class="{{ request()->is('student/dashboard') ? 'active' : '' }}" href="/student/dashboard">
                        <span class="icon">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">
                                <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                            </svg>
                        </span>
                        Overview
                    </a>
                    <small>Student</small>
                @endif

                <form method="POST" action="/logout" style="margin-top:10px;">
                    @csrf
                    <button class="btn btn-outline" type="submit" style="width:100%;">Logout</button>
                </form>
            @endauth
        </div>
    </aside>

    <main class="content">
        <div class="topbar">
            <div class="top-left">
                <span>Support</span>
                <span>Quick Actions</span>
            </div>
            <div class="top-actions">
                @stack('top-actions')
            </div>
        </div>

        @if(session('success'))
            <div class="card" style="border-color:#bde8cc; background:#eafaf1; color:#0f5132; margin-bottom:12px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="card" style="border-color:#fecdd3; background:#fff1f2; color:#9f1239; margin-bottom:12px;">
                <ul style="margin:0; padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>

