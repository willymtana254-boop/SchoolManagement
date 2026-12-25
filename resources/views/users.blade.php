@extends('layout')
section('content')
<h1>User accounts</h1>
<form method="post" action="{{ route('users.store') }}">
  @csrf 
  <input name="name" placeholder="Name" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password"  name="password" placeholder="Password, 8+ characters"autocomplete="new password" required>
  <select name="role"><option value="teacher">Teacher</option><option value="parent">Parent</option><option value="admin">Admin</option></select>
  <input name="phone" placeholder="phone(needed for parents)">
  <button>Create account</button>
</form>
<table>
  @foreach(users as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->role }}</td></tr>@endforeach
</table>
@endsection