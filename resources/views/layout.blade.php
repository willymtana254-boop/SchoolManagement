<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#17203a">
  <title>@yield('title', 'School Manager')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="{{ auth()->check() ? 'app-shell' : 'guest-shell' }}">
@auth
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="{{ route('dashboard') }}" aria-label="School Manager dashboard">
      <span class="brand-mark">SM</span>
      <span>School Manager</span>
    </a>
    <nav class="nav" aria-label="Primary navigation">
      @foreach([
        'dashboard' => ['Dashboard','M3 3h18v18H3z'],
        'students.index' => ['Students','M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75'],
        'teachers.index' => ['Teachers','M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z'],
        'classes.index' => ['Classes','M3 3h18v18H3zM3 9h18M9 21V9'],
        'expenses.index' => ['Expenses','M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6'],
        'notices.index' => ['Notices','M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 0 1-3.46 0'],
        'events.index' => ['Events','M3 4h18v18H3zM16 2v4M8 2v4M3 10h18']
      ] as $name => [$label, $icon])
        @if(\Illuminate\Support\Facades\Route::has($name))
          <a href="{{ route($name) }}" @class(['nav-link', 'active' => request()->routeIs($name)])>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icon }}"/></svg>
            <span>{{ $label }}</span>
          </a>
        @endif
      @endforeach
    </nav>
  </aside>
@endauth

<div class="page">
  @auth
    <header class="topbar">
      <button class="menu-button" type="button" aria-controls="sidebar" aria-expanded="false" aria-label="Toggle navigation">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
      <div class="topbar-user">
        <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <div>
          <strong>{{ auth()->user()->name }}</strong>
          <span>Administrator</span>
        </div>
        <form method="post" action="{{ route('logout') }}">
          @csrf
          <button class="icon-button" type="submit" title="Log out" aria-label="Log out">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3M15 3h6v18h-6"/></svg>
          </button>
        </form>
      </div>
    </header>
  @endauth

  <main>
    @if(session('ok'))
      <div class="alert alert-success" role="status">{{ session('ok') }}</div>
    @endif
    @foreach($errors->all() as $error)
      <div class="alert alert-error" role="alert">{{ $error }}</div>
    @endforeach
    @yield('content')
  </main>
</div>
</body>
</html>