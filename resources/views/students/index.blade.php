@extends('layout')
@section('title', 'Students - School Manager')
@section('content')
<div class="page-heading">
  <div><h1>Students</h1><p>Manage admissions and student records.</p></div>
  <a class="primary-button" href="{{ route('students.create') }}">+ Add student</a>
</div>

<div class="toolbar">
  <form class="search-form" method="get" action="{{ route('students.index') }}">
    <input class="search-field" name="q" value="{{ $q }}" placeholder="Search name or admission no." aria-label="Search students">
    <button class="search-button" type="submit" aria-label="Search">
      <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
    </button>
  </form>
</div>

<div class="card table-wrap">
  <table>
    <thead><tr><th>Admission no.</th><th>Name</th><th>Class</th><th>Guardian</th><th></th></tr></thead>
    <tbody>
      @forelse($students as $s)
        <tr>
          <td><span class="badge">{{ $s->admission_no }}</span></td>
          <td><div class="table-name"><span class="table-avatar">{{ strtoupper(substr($s->name, 0, 1)) }}</span><strong>{{ $s->name }}</strong></div></td>
          <td>{{ $s->schoolClass->name }}</td>
          <td>{{ $s->guardian_phone }}</td>
          <td><a class="link" href="{{ route('students.show',$s) }}">View</a></td>
        </tr>
      @empty
        <tr><td colspan="5"><div class="empty-state">No students found.</div></td></tr>
      @endforelse
    </tbody>
  </table>
  @if($students->hasPages())
    <div class="pagination">{{ $students->links('pagination::simple-tailwind') }}</div>
  @endif
</div>
@endsection
