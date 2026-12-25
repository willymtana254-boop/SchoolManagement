@extends ('layout')
@section ('content')
<h1>My children</h1>
@forelse($students as $s)
  <p><a href="{{ route('students.report', $s) }}">{{ $s->name }}, {{ $s->schoolclass->Class->name }}</a></p>
@empty
  <p>No student is linked to your phone number . Contact the school office.</p>
@endforelse
@endsection
