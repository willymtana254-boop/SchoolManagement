@extends('layout')
@section('content')
<h1>Classes</h1>
<form method="post" action="{{ route('classes.store') }}">
    @csrf
    <input name ="name" placeholder="Class name" required>
    <input type ="number" name ="fee" placeholder="Annual fee (KES)" min="0" required>
    <button>Add class</button>
</form>
<table>
    <tr><th>Class</th><th>Annual fee</th><th>Students</th></tr>
    @foreach($classes as $class)
    <tr><td>{{ $class->name }}</td><td>{{ number_format($class->fee) }}</td><td>{{$class->students_count }}</td></tr>
    @endforeach
</table>
@endsection
