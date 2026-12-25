@extends('layout')
@section('title', 'User accounts - School Manager')
@section('content')
<div class="page-heading">
  <div><h1>User accounts</h1><p>Create and review administrator, teacher, and parent access.</p></div>
</div>
<div class="detail-grid">
  <div class="card">
    <div class="card-header"><h2>Create account</h2></div>
    <div class="card-body">
      <form class="form-grid" method="post" action="{{ route('users.store') }}">
        @csrf
        <div class="field-group"><label for="name">Full name</label><input class="field" id="name" name="name" value="{{ old('name') }}" required></div>
        <div class="field-group"><label for="email">Email address</label><input class="field" id="email" type="email" name="email" value="{{ old('email') }}" required></div>
        <div class="field-group"><label for="password">Password</label><input class="field" id="password" type="password" name="password" autocomplete="new-password" minlength="8" required></div>
        <div class="field-group"><label for="role">Role</label><select class="field" id="role" name="role"><option value="teacher">Teacher</option><option value="parent">Parent</option><option value="admin">Admin</option></select></div>
        <div class="field-group"><label for="phone">Phone (parents)</label><input class="field" id="phone" name="phone" value="{{ old('phone') }}" placeholder="0712 345 678"></div>
        <div class="form-actions"><button class="primary-button" type="submit">Create account</button></div>
      </form>
    </div>
  </div>
  <div class="card table-wrap">
    <table>
      <thead><tr><th>Name</th><th>Email</th><th>Role</th></tr></thead>
      <tbody>
        @foreach($users as $u)
          <tr><td><strong>{{ $u->name }}</strong></td><td>{{ $u->email }}</td><td><span class="badge">{{ ucfirst($u->role) }}</span></td></tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection