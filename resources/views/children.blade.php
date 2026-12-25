@extends ('layout')
@section ('content')
<h1>My children</h1>
@forelse($students as $s)
  <div class="card table-card">
    <a class="child-link" href="{{ route('students.report', $s) }}">
      <span class="table-avatar">{{ strtoupper(substr($s->name, 0, 1)) }}</span>
      <span><strong>{{ $s->name }}</strong><small>{{ $s->schoolClass->name }} · {{ $s->admission_no }}</small></span>
    </a>
  </div>
@empty
  <p>No student is linked to your phone number . Contact the school office.</p>
@endforelse
@endsection
