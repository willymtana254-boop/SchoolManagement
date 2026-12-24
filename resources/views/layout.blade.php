<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>School Management</title>
<style>
  * { box-sizing:border-box; }
  body { margin:0; font:15px/1.5 "Segoe UI",system-ui,sans-serif; background:#f0f1f3; color:#14213d; }
  a { color:#0b4a8f; }
  aside { position:fixed; top:0; bottom:0; left:0; width:230px; background:#042954; overflow-y:auto; }
  .brand { background:#ffa901; color:#fff; font-size:1.2rem; font-weight:700; padding:16px 20px; }
  aside a { display:block; padding:12px 20px; color:#c5d0e0; text-decoration:none; border-bottom:1px solid #ffffff12; }
  aside a:hover, aside a.active { background:#0a3a70; color:#ffa901; }
  .page { margin-left:230px; }
  header { display:flex; justify-content:flex-end; align-items:center; gap:16px; background:#fff; padding:10px 24px; }
  header form { margin:0; padding:0; }
  main { padding:24px; }
  .guest .page { margin:8vh auto 0; max-width:400px; }
  h1 { margin:0 0 16px; font-size:1.5rem; }
  h2 { margin:0 0 8px; font-size:1.1rem; }
  form { display:flex; flex-wrap:wrap; gap:10px; background:#fff; padding:16px; margin-bottom:16px; border-radius:8px; }
  input, select { flex:1 1 180px; min-width:0; padding:10px 12px; font:inherit; border:1px solid #cfd6e0; border-radius:6px; }
  button { background:#042954; color:#fff; border:0; border-radius:6px; padding:9px 18px; font:inherit; cursor:pointer; }
  button:hover { background:#ffa901; }
  table { width:100%; border-collapse:collapse; background:#fff; margin-bottom:16px; }
  th, td { padding:12px 16px; text-align:left; border-bottom:1px solid #e8ebf0; }
  .ok, .err { padding:10px 14px; border-radius:6px; }
  .ok { background:#dcf3e6; color:#0b5039; }
  .err { background:#fde5e5; color:#9b1c1c; }
  .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:20px; margin-bottom:20px; }
  .grid.cards { grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); }
  .card { background:#fff; border-radius:8px; padding:20px; }
  .cards strong { display:block; font-size:1.6rem; }
  .bars { display:flex; justify-content:space-around; text-align:center; }
  .pair { display:flex; align-items:flex-end; gap:6px; height:180px; }
  .pair i { width:28px; background:#417dfc; }
  .pair i.o { background:#ffa901; }
  .donut { width:180px; height:180px; margin:auto; border-radius:50%; -webkit-mask:radial-gradient(circle,#0000 55px,#000 56px); mask:radial-gradient(circle,#0000 55px,#000 56px); }
  @media (max-width:700px) { aside { position:static; width:auto; } .page { margin-left:0; } }
</style>
</head>
<body class="{{ auth()->check() ? '' : 'guest' }}">
@auth
<aside>
  <div class="brand">School Manager</div>
  @foreach(['dashboard' => 'Dashboard', 'students.index' => 'Students', 'teachers.index' => 'Teachers',
            'classes.index' => 'Classes', 'expenses.index' => 'Expenses',
            'notices.index' => 'Notices', 'events.index' => 'Events'] as $name => $label)
    <a href="{{ route($name) }}" @class(['active' => request()->routeIs($name)])>{{ $label }}</a>
  @endforeach
</aside>
@endauth
<div class="page">
  @auth
  <header>
    <span>{{ auth()->user()->name }}</span>
    <form method="post" action="{{ route('logout') }}">@csrf<button>Log out</button></form>
  </header>
  @endauth
  <main>
    @if(session('ok'))<p class="ok">{{ session('ok') }}</p>@endif
    @foreach($errors->all() as $error)<p class="err">{{ $error }}</p>@endforeach
    @yield('content')
  </main>
</div>
</body>
</html>