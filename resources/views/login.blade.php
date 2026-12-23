@extends('layout')
@section('title', 'Sign in - School Manager')
@section('content')
<div class="card login-card">
  <div class="login-brand"><span class="brand-mark">SM</span><span>School Manager</span></div>
  <h1>Welcome back</h1>
  <p class="login-subtitle">Sign in to manage your school.</p>
  <form method="post" action="{{ route('login') }}">
    @csrf
    <div class="field-group">
      <label for="email">Email address</label>
      <input class="field" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="admin@school.test" required autofocus>
    </div>
    <div class="field-group">
      <label for="password">Password</label>
      <input class="field" id="password" type="password" name="password" placeholder="Enter your password" required>
    </div>
    <button class="primary-button" type="submit">Sign in</button>
  </form>
</div>
@endsection
