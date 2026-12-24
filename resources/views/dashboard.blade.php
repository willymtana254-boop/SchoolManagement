@extends('layout')
@section('title', 'Dashboard - School Manager')
@section('content')
<div class="page-heading">
  <div>
    <h1>Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}</h1>
    <p>Here is what is happening at your school today.</p>
  </div>
  <a class="primary-button" href="{{ route('students.create') }}">+ Add student</a>
</div>

@php $tones = ['', 'orange', 'green', 'pink']; @endphp
<div class="metric-grid">
  @foreach($cards as $label => $value)
    <div class="card metric-card">
      <div class="metric-icon {{ $tones[$loop->index] }}">
        @if($loop->index === 0)
          <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        @elseif($loop->index === 1)
          <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8M2 5l10-3 10 3-10 3z"/></svg>
        @elseif($loop->index === 2)
          <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8M21 8v6M18 11h6"/></svg>
        @else
          <svg viewBox="0 0 24 24"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        @endif
      </div>
      <div><small>{{ $label }}</small><strong>{{ $value }}</strong></div>
    </div>
  @endforeach
</div>

<div class="dashboard-grid">
  <div class="card wide">
    <div class="card-header"><h2>Fees and expenses</h2></div>
    <div class="bars" aria-label="Fees and expenses by month">
      @foreach($months as $m)
        <div class="bar-group">
          <div class="bar-pair">
            <i {!! 'style="height:' . ($m['fees'] / $max * 100) . '%"' !!} title="Fees: KES {{ number_format($m['fees']) }}"></i>
            <i class="expense" {!! 'style="height:' . ($m['expenses'] / $max * 100) . '%"' !!} title="Expenses: KES {{ number_format($m['expenses']) }}"></i>
          </div>
          <span>{{ $m['label'] }}</span>
        </div>
      @endforeach
    </div>
    <div class="chart-summary"><span>Fees</span><span class="expenses">Expenses</span></div>
  </div>

  <div class="card side">
    <div class="card-header"><h2>Students by gender</h2></div>
    @php
      $share = $male + $female ? $female / ($male + $female) * 100 : 0;
      $ring = $male + $female ? "conic-gradient(#5069d8 0 {$share}%, #f59d32 0)" : '#e8ebf0';
    @endphp
    <div class="donut-wrap">
      <div class="donut" style="background: {{ $ring }}"></div>
      <div class="donut-label"><span>Female {{ $female }}</span><span>Male {{ $male }}</span></div>
    </div>
  </div>

  <div class="card wide">
    <div class="card-header"><h2>Upcoming events</h2><a class="link" href="{{ route('events.index') }}">View all</a></div>
    <div class="board-list">
    @forelse($events as $e)
      <div class="board-item">
        <div class="board-date">{{ date('d', strtotime($e->event_date)) }}<small>{{ date('M', strtotime($e->event_date)) }}</small></div>
        <div><strong>{{ $e->title }}</strong><span>{{ date('l, d M Y', strtotime($e->event_date)) }}</span></div>
      </div>
    @empty
      <div class="empty-state">No upcoming events.</div>
    @endforelse
    </div>
  </div>

  <div class="card side">
    <div class="card-header"><h2>Notice board</h2><a class="link" href="{{ route('notices.index') }}">View all</a></div>
    <div class="board-list">
    @forelse($notices as $n)
      <div class="board-item">
        <div class="board-date">{{ $n->created_at->format('d') }}<small>{{ $n->created_at->format('M') }}</small></div>
        <div><strong>{{ $n->title }}</strong><span>{{ $n->created_at->format('d M Y') }}</span></div>
      </div>
    @empty
      <div class="empty-state">No notices yet.</div>
    @endforelse
    </div>
  </div>
</div>
@endsection