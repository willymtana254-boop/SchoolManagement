<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'School Manager')</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="{{ auth()->check() ? '' : 'guest-shell' }}">
@auth
<div class="app-shell">
  <aside class="sidebar">
    <div class="brand"><span class="brand-mark">SM</span><span>School Manager</span></div>
    <nav class="nav" aria-label="Main navigation">
      @if(auth()->user()->role === 'admin')
        @foreach([
          'dashboard' => ['Dashboard', 'M3 3h18v18H3z M3 9h18 M9 21V9'],
          'students.index' => ['Students', 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M22 21v-2a4 4 0 0 0-3-3.87'],
          'teachers.index' => ['Teachers', 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M2 5l10-3 10 3-10 3z'],
          'classes.index' => ['Classes', 'M4 19.5A2.5 2.5 0 0 1 6.5 17H20V4H6.5A2.5 2.5 0 0 0 4 6.5z M8 7h8 M8 11h6'],
          'expenses.index' => ['Expenses', 'M12 1v22 M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6'],
          'notices.index' => ['Notices', 'M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9 M13.73 21a2 2 0 0 1-3.46 0'],
          'events.index' => ['Events', 'M3 4h18v18H3z M16 2v4 M8 2v4 M3 10h18'],
          'users.index' => ['Users', 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M22 21v-2a4 4 0 0 0-3-3.87']
        ] as $name => [$label, $icon])
          <a href="{{ route($name) }}" class="nav-link {{ request()->routeIs($name) ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icon }}"/></svg>
            <span>{{ $label }}</span>
          </a>
        @endforeach
      @elseif(auth()->user()->role === 'teacher')
        <a href="{{ route('classwork') }}" class="nav-link {{ request()->routeIs('classwork') ? 'active' : '' }}">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V4H6.5A2.5 2.5 0 0 0 4 6.5z M8 7h8 M8 11h6"/></svg>
          <span>Attendance & marks</span>
        </a>
      @else
        <a href="{{ route('children') }}" class="nav-link {{ request()->routeIs('children') ? 'active' : '' }}">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M22 21v-2a4 4 0 0 0-3-3.87"/></svg>
          <span>My children</span>
        </a>
      @endif
    </nav>
  </aside>
@endauth
<div class="page">
  @auth
  <header class="topbar">
    <button class="menu-button" type="button" aria-label="Toggle navigation" aria-expanded="false">
      <svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
    <div class="topbar-user">
      <div><strong>{{ auth()->user()->name }}</strong><span class="role-label">{{ ucfirst(auth()->user()->role) }}</span></div>
      <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
      <form method="post" action="{{ route('logout') }}">
        @csrf
        <button class="icon-button" type="submit" aria-label="Log out" title="Log out">
          <svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5M15 12H3M21 3v18"/></svg>
        </button>
      </form>
    </div>
  </header>
  @endauth
  <main>
    @if(session('ok'))<p class="alert alert-success">{{ session('ok') }}</p>@endif
    @foreach($errors->all() as $error)<p class="alert alert-error">{{ $error }}</p>@endforeach
    @yield('content')
  </main>
</div>
@auth
</div>
@endauth
</body>
</html>