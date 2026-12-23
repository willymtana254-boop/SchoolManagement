@extends('layout')
@section('title', 'Classes - School Manager')
@section('content')
<div class="page-heading">
  <div><h1>Classes</h1><p>Manage class names and annual fees.</p></div>
</div>
<div class="card" style="margin-bottom:16px">
  <div class="card-header"><h2>Add class</h2></div>
  <div class="card-body">
    <form class="inline-form" method="post" action="{{ route('classes.store') }}">
      @csrf
      <input class="field" name="name" value="{{ old('name') }}" placeholder="Class name" required>
      <input class="field" type="number" name="fee" value="{{ old('fee') }}" placeholder="Annual fee (KES)" min="0" required>
      <button class="primary-button" type="submit">Add class</button>
    </form>
  </div>
</div>
<div class="card table-wrap">
  <table>
    <thead><tr><th>Class</th><th>Annual fee</th><th>Students</th></tr></thead>
    <tbody>
      @forelse($classes as $class)
        <tr><td><strong>{{ $class->name }}</strong></td><td>KES {{ number_format($class->fee) }}</td><td><span class="badge">{{ $class->students_count }}</span></td></tr>
      @empty
        <tr><td colspan="3"><div class="empty-state">No classes have been added.</div></td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
