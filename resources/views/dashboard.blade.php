@extends('layout')
@section('content')
<h1>Admin Dashboard</h1>

<div class="grids cards">
  @foreach($cards as $label => $value)
    <div class="card"><small>{{ $label }}</small><strong>{{ $value }}</strong></div>
  @endforeach
</div>

<div class="grid">
  <div class="card">
    <h2>Fees (blue) and expenses (orange)</h2>
    <div class="bars">
      @foreach($months as $m)
        <div>
          <div class="pair">
            @php
              $feeHeight = $max > 0 ? $m['fees'] / $max * 100 : 0;
              $expenseHeight = $max > 0 ? $m['expenses'] / $max * 100 : 0;
            @endphp
            <i style="height: {{ $feeHeight }}%" title="KES {{ number_format($m['fees']) }}"></i>
            <i class="o" style="height: {{ $expenseHeight }}%" title="KES {{ number_format($m['expenses']) }}"></i>
          </div>
          {{ $m['label'] }}
        </div>
      @endforeach
    </div>
  </div>

  <div class="card">
    <h2>Students</h2>
    @php
      $totalStudents = $male + $female;
      $femaleShare = $totalStudents > 0 ? ($female / $totalStudents) * 100 : 0;
      $studentBackground = $totalStudents > 0
        ? "conic-gradient(#3050f8 0% {$femaleShare}%, #ffa901 {$femaleShare}% 100%)"
        : '#e8ebf0';
    @endphp
    <div class="donut" style="background: {{ $studentBackground }}"></div>
    <p>Female (blue): {{ $female }} &nbsp; Male (orange): {{ $male }}</p>
  </div>

  <div class="card">
    <h2>Upcoming events</h2>
    @forelse($events as $e)
      <p><b>{{ date('d M Y', strtotime($e->event_date)) }}</b><br>{{ $e->title }}</p>
    @empty
      <p>No upcoming events.</p>
    @endforelse
  </div>

  <div class="card">
    <h2>Notice board</h2>
    @forelse($notices as $n)
      <p><small>{{ $n->created_at->format('d M Y') }}</small><br>{{ $n->title }}</p>
    @empty
      <p>No upcoming notices yet.</p>
    @endforelse
  </div>
</div>
@endsection
