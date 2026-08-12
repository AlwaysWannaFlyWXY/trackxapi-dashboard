<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TrackX CMS</title>
    <style>
        :root {
            color-scheme: dark;
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
            background: #111827;
            color: #e5e7eb;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #0b1120;
        }

        main {
            max-width: 1180px;
            margin: 0;
            padding: 32px 36px;
            flex: 1;
            min-width: 0;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 20px;
            background: #0f172a;
            border-bottom: 1px solid #334155;
            min-height: 30px;
        }

        .brand {
            font-weight: 800;
            letter-spacing: .04em;
        }

        .muted {
            color: #94a3b8;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }

        .card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
            padding: 18px;
        }

        .count {
            font-size: 2rem;
            font-weight: 800;
            margin: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            text-align: left;
            padding: 10px 0;
            border-bottom: 1px solid #334155;
        }

        th {
            color: #94a3b8;
            font-size: .8rem;
            text-transform: uppercase;
        }

        input {
            width: 100%;
            box-sizing: border-box;
            margin: 6px 0 14px;
            padding: 10px;
            border-radius: 7px;
            border: 1px solid #475569;
            background: #0f172a;
            color: inherit;
        }

        button,
        .button {
            background: #38bdf8;
            border: 0;
            border-radius: 7px;
            padding: 10px 14px;
            font-weight: 700;
            color: #082f49;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .danger {
            background: transparent;
            color: #cbd5e1;
        }

        .error {
            color: #fca5a5;
        }

        .ok {
            color: #86efac;
        }

        .warning {
            color: #fcd34d;
        }

        .sidebar {
            width: 238px;
            flex: 0 0 238px;
            min-height: calc(100vh - 67px);
            margin: 0;
            padding: 26px 14px;
            box-sizing: border-box;
            background: #0f172a;
            border-right: 1px solid #1e293b;
        }

        .sidebar a {
            color: #94a3b8;
            text-decoration: none;
            font-size: .88rem;
            display: block;
            padding: 11px 14px;
            border-radius: 8px;
            margin: 3px 0;
        }

        .sidebar a:hover, .sidebar a.active {
            color: #e0f2fe;
            background: #164e63;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .small {
            padding: 6px 8px;
            font-size: .8rem;
        }

        textarea,
        select {
            width: 100%;
            min-height: 42px;
            box-sizing: border-box;
            padding: 10px;
            border-radius: 7px;
            border: 1px solid #475569;
            background: #0f172a;
            color: inherit;
        }

        textarea {
            min-height: 100px;
        }

        .app-shell { display: flex; align-items: stretch; }
        .nav-label { color: #64748b; font-size: .72rem; letter-spacing: .12em; text-transform: uppercase; padding: 14px 14px 7px; }
        .hero { display:flex; justify-content:space-between; gap:20px; align-items:flex-end; margin-bottom:28px; }
        .hero h1 { margin:0 0 8px; font-size:2rem; }
        .stat-card { position:relative; overflow:hidden; }
        .stat-card::after { content:""; position:absolute; width:90px; height:90px; right:-28px; bottom:-38px; border-radius:50%; background:rgba(56,189,248,.12); }
        .stat-label { color:#94a3b8; font-size:.84rem; } .stat-icon { color:#38bdf8; font-size:1.3rem; }
        .chart-grid { display:grid; grid-template-columns:1.4fr 1fr; gap:18px; margin-top:18px; } .chart-card { min-height:310px; } .chart-wrap { height:245px; position:relative; }
        @media (max-width: 800px) { .sidebar { width:100%; min-height:0; display:flex; overflow:auto; padding:10px; border-right:0; border-bottom:1px solid #1e293b; } .sidebar a { white-space:nowrap; } .nav-label { display:none; } .app-shell { display:block; } main { padding:24px 16px; } .chart-grid { grid-template-columns:1fr; } .hero { display:block; } }
    </style>
</head>

<body>
    <nav><span class="brand">TRACKX · CMS DASHBOARD</span>
        @if (session('cms_user'))
            <span class="muted">{{ data_get(session('cms_user'), 'Name') }} <form style="display:inline" method="post"
                    action="{{ route('cms.logout') }}">@csrf <button class="danger">Sign out</button></form></span>
        @endif
    </nav>
    <div class="app-shell">
        @if (session('cms_user'))
            <aside class="sidebar"><div class="nav-label">Workspace</div><a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Overview</a>
                @foreach (config('trackx.resources') as $key => $resource)
                    <a class="{{ request()->route('resource') === $key ? 'active' : '' }}" href="{{ route('resources.index', $key) }}">{{ $resource['title'] }}</a>
                @endforeach
            </aside>
        @endif
        <main>
        @if (session('success'))
            <p class="ok">{{ session('success') }}</p>
            @endif @if (session('error'))
                <p class="error">{{ session('error') }}</p>
            @endif @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>

</html>
