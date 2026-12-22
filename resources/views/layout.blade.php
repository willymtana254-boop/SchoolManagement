<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>School Management</title>
<style>
body{margin:0;font:16px/1.5 system-ui,sans-serif;background:#f3f6f4;color:#17241f}
nav{background:#14513d;padding:12px 16px;display:flex;gap:16px;flex-wrap:wrap;align-items:center}
nav a,nav button{color:#fff;background:none;border:0;padding:0;font:inherit;text-decoration:none;cursor:pointer}
main{max-width:800px;margin:auto;padding:16px}
table{width:100%;border-collapse:collapse;background:#fff;display:block;overflow-x:auto}
th,td{padding:8px;border-bottom:1px solid #d5ded9;text-align:left;white-space:nowrap}
input,select,main button{font:inherit;padding:8px;margin:4px 0;border:1px solid #9aaba3;border-radius:4px}
main button{background:#14513d;color:#fff;cursor:pointer}
.ok{color:#14513d} .err{color:#a31d1d}
</style>
</head>
<body>
@auth
<nav> 
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route( 'students.index') }}">Student</a>
    <a href="{{ route( 'classes.index') }}">Classes</a>
    <form method="post" action="{{ route('logout') }}">@csrf<button>Log out</button></form>
</nav>
@endauth
<main>
  @if(session('ok'))<p class = "ok">{{session('ok') }}</p>@endif
  @foreach($errors->all() as $error)<p class="err">{{ $error }}</p>@endforeach
  @yield('content')
</main>
</body>
</html>