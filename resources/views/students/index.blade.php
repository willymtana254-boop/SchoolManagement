@extends('layout')
@section('content')
<h1>Students</h1>
<p><a href="{{ route('students.create') }}">Admit a student</a></p>
<form><input name="q" value="{{ $q }}" placeholder="Name or admission no."><button>Search</button></form>
<table>
    <tr><th>Adm no.</th><th>Name</th><th>Class</th></tr>
    @forelse($students as $s)
    <tr>
      <td>{{ $s->admission_no }}</td>
      <td><a href ="{{ route('students.show',$s) }}">{{ $s->name }}</a></td>
      <td>{{ $s->schoolClass->name }}</td>
    </tr>
    @empty
    <tr><td colspan="3">No students found.</td></tr>
    @endforelse
</table>
{{ $students->links('pagination::simple-tailwind') }}
@endsection
