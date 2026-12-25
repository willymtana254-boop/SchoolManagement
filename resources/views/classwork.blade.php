@extends('layout')
@section('title', 'Attendance and marks - School Manager')
@section('content')
<div class="page-heading">
  <div><h1>Attendance and marks</h1><p>Record daily attendance and class assessment scores.</p></div>
</div>
<div class="card" style="margin-bottom:16px">
  <div class="card-body">
    <form class="toolbar" method="get" action="{{ route('classwork') }}">
      <div class="field-group" style="min-width:220px"><label for="class">Class</label><select class="field" id="class" name="class" required><option value="">Choose class</option>@foreach($classes as $c)<option value="{{ $c->id }}" @selected($class?->id === $c->id)>{{ $c->name }}</option>@endforeach</select></div>
      <div class="field-group" style="min-width:180px"><label for="date">Date</label><input class="field" id="date" type="date" name="date" value="{{ $date }}" max="{{ today()->toDateString() }}"></div>
      <button class="primary-button" type="submit">Open class</button>
    </form>
  </div>
</div>
@if($class)
<div class="detail-grid">
  <div class="card">
    <div class="card-header"><h2>Attendance · {{ $date }}</h2></div>
    <form method="post" action="{{ route('classwork.attendance', $class) }}">
      @csrf
      <input type="hidden" name="date" value="{{ $date }}">
      <div class="card-body check-list">
        @forelse($students as $s)
          <label class="check-row"><input type="checkbox" name="present[{{ $s->id }}]" @checked((bool) ($present[$s->id] ?? false))><span>{{ $s->name }}</span></label>
        @empty
          <div class="empty-state">No students are enrolled in this class.</div>
        @endforelse
      </div>
      @if($students->isNotEmpty())<div class="form-actions card-body" style="border-top:1px solid var(--line);margin:0"><button class="primary-button" type="submit">Save attendance</button></div>@endif
    </form>
  </div>
  <div class="card">
    <div class="card-header"><h2>Enter marks</h2></div>
    <form method="post" action="{{ route('classwork.marks', $class) }}">
      @csrf
      <div class="card-body form-grid">
        <div class="field-group"><label for="exam">Exam</label><input class="field" id="exam" name="exam" value="{{ old('exam') }}" required></div>
        <div class="field-group"><label for="subject">Subject</label><input class="field" id="subject" name="subject" value="{{ old('subject') }}" required></div>
      </div>
      <div class="table-wrap">
        <table><thead><tr><th>Student</th><th>Score / 100</th></tr></thead><tbody>
        @forelse($students as $s)
          <tr><td>{{ $s->name }}</td><td><input class="field score-field" type="number" name="score[{{ $s->id }}]" min="0" max="100" placeholder="—"></td></tr>
        @empty
          <tr><td colspan="2"><div class="empty-state">No students are enrolled in this class.</div></td></tr>
        @endforelse
        </tbody></table>
      </div>
      @if($students->isNotEmpty())<div class="form-actions card-body" style="margin:0"><button class="primary-button" type="submit">Save marks</button></div>@endif
    </form>
  </div>
</div>
@endif
@endsection