@extends('layout')
@section('title', $student->name . ' - School Manager')
@section('content')
@if($student->photo)
  <img src="{{ route('photos.show', ['file' => basename($student->photo)]) }}" alt="Student photo" class="profile-photo">
@endif
<div class="page-heading">
  <div class="profile-card">
    <div class="profile-avatar">{{ strtoupper(substr($student->name, 0, 1)) }}</div>
    <div><h1>{{ $student->name }}</h1><div class="profile-meta">{{ $student->admission_no }} · {{ $student->schoolClass->name }} · {{ $student->guardian_phone }}</div></div>
  </div>
  <div class="profile-actions">
    <a class="secondary-button" href="{{ route('students.edit',$student) }}">Edit profile</a>
    <a class="secondary-button" href="{{ route('students.report',$student) }}">Report card</a>
    <a class="secondary-button" href="{{ route('students.card',$student) }}">ID card</a>
  </div>
</div>

<div class="detail-grid">
  <div class="card">
    <div class="card-header"><h2>Fee balance</h2></div>
    <div class="card-body">
      <strong class="balance">KES {{ number_format($student->balance()) }}</strong>
      <form class="inline-form" style="margin-top:18px" method="post" action="{{ route('students.pay', $student) }}">
        @csrf
        <input class="field" type="number" name="amount" min="1" placeholder="Amount (KES)" required>
        <input class="field" name="reference" placeholder="M-Pesa code or receipt" required>
        <button class="primary-button" type="submit">Record payment</button>
      </form>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Date</th><th>Reference</th><th>Amount</th></tr></thead>
        <tbody>
          @forelse($student->payments as $p)
            <tr><td>{{ $p->created_at->format('d M Y') }}</td><td>{{ $p->reference }}</td><td>KES {{ number_format($p->amount) }}</td></tr>
          @empty
            <tr><td colspan="3"><div class="empty-state">No payments recorded.</div></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h2>Academic results</h2></div>
    <div class="card-body">
      <form class="inline-form" method="post" action="{{ route('students.mark',$student) }}">
        @csrf
        <input class="field" name="exam" placeholder="Exam, e.g. Term 1 2027" required>
        <input class="field" name="subject" placeholder="Subject" required>
        <input class="field" type="number" name="score" min="0" max="100" placeholder="Score" required>
        <button class="primary-button" type="submit">Save mark</button>
      </form>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Exam</th><th>Subject</th><th>Score</th></tr></thead>
        <tbody>
          @forelse($student->marks as $m)
            <tr><td>{{ $m->exam }}</td><td>{{ $m->subject }}</td><td><span class="badge">{{ $m->score }}%</span></td></tr>
          @empty
            <tr><td colspan="3"><div class="empty-state">No marks recorded.</div></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
