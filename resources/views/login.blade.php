@extends('layout')
@section('content')
<h1>Log in</h1>
<form method="post" action="{{ route('login') }}">
    @csrf 
    <input type="email" name="email" value="{{ old('email') }}"placeholder="Email" required>
    <input type="password" name="password" placeholder="password" required>
    <button>Log in</button>
</form>
@endsection
