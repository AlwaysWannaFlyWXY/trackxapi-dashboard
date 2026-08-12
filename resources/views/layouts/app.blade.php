<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TrackX CMS</title>
    <style>
        :root { color-scheme: dark; font-family: Inter, ui-sans-serif, system-ui, sans-serif; background: #111827; color: #e5e7eb; }
        body { margin: 0; } main { max-width: 1180px; margin: 0 auto; padding: 32px 20px; }
        nav { display:flex; justify-content:space-between; align-items:center; padding:18px 20px; background:#0f172a; border-bottom:1px solid #334155; }
        .brand { font-weight:800; letter-spacing:.04em; } .muted { color:#94a3b8; } .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:16px; }
        .card { background:#1e293b; border:1px solid #334155; border-radius:12px; padding:18px; } .count { font-size:2rem; font-weight:800; margin:8px 0; }
        table { width:100%; border-collapse:collapse; } th,td { text-align:left; padding:10px 0; border-bottom:1px solid #334155; } th { color:#94a3b8; font-size:.8rem; text-transform:uppercase; }
        input { width:100%; box-sizing:border-box; margin:6px 0 14px; padding:10px; border-radius:7px; border:1px solid #475569; background:#0f172a; color:inherit; }
        button,.button { background:#38bdf8; border:0; border-radius:7px; padding:10px 14px; font-weight:700; color:#082f49; cursor:pointer; text-decoration:none; display:inline-block; } .danger { background:transparent; color:#cbd5e1; }
        .error { color:#fca5a5; } .ok { color:#86efac; } .warning { color:#fcd34d; }
        .sidebar { display:flex; gap:12px; flex-wrap:wrap; margin:0 0 24px; } .sidebar a { color:#bae6fd; text-decoration:none; font-size:.88rem; } .actions { display:flex; gap:8px; } .small { padding:6px 8px; font-size:.8rem; } textarea,select { width:100%; min-height:42px; box-sizing:border-box; padding:10px; border-radius:7px; border:1px solid #475569; background:#0f172a; color:inherit; } textarea { min-height:100px; }
    </style>
</head>
<body>
    <nav><span class="brand">TRACKX · CMS</span>@if(session('cms_user'))<span class="muted">{{ data_get(session('cms_user'), 'Name') }} <form style="display:inline" method="post" action="{{ route('cms.logout') }}">@csrf <button class="danger">Sign out</button></form></span>@endif</nav>
    <main>@if(session('cms_user'))<div class="sidebar"><a href="{{ route('dashboard') }}">Overview</a>@foreach(config('trackx.resources') as $key => $resource)<a href="{{ route('resources.index', $key) }}">{{ $resource['title'] }}</a>@endforeach</div>@endif
    @if(session('success'))<p class="ok">{{ session('success') }}</p>@endif @if(session('error'))<p class="error">{{ session('error') }}</p>@endif @yield('content')</main>
</body>
</html>
