@extends('layout')
@section('content')
<h1>Attendance and marks</h1>
<form
    <select name="class" required>
      <option value="">Choose class</option>
      @foreach($classes as $c)<option value="{{ $c->id }}" @selected($class?->id === $c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <input type="date" name="date" value="{{ $date }}">
    <button>Open</button>
</form>
@if($class)
 <h2>Attandance (tick who is present)</h2>
 <form method="post"action="{{ route('classwork.attendance', $class) }}"style="display:block">
    @csrf <input type="hidden"name="date" value="{{ $date }}">
    @foreach($students as $s)
      <p><label><input type="checkbox" name="present[{{ $s->id }}]" @checked($present[$->id] ?? true)> {{ $s->name}}</label></p>
    @endforeach
    <button>Save attendance</button>
 </form>
 <h2>Enter marks</h2>
 <form method="post" action="{{ route( 'classwork.marks', $class) }}" style="display:block">
   @csrf 
   <input name="exam" placeholder="Exam" required> <input name="subject" placeholder="Subject" required>
   @foreach($students as $s)
     <P>{{ $s->name }} <input type="number" name="score[{{ $s->id }}]" min="0" max="100"></P>
   @endforeach
   <button>Save marks</button>
 </form>
@endif
@endsection