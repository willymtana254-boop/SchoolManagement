@extends('layout')
@section('content')
<style>
  .metric-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:20px; margin-bottom:20px; }
  .card { background:#fff; border-radius:10px; padding:20px; }
  .metric-card { display:flex; align-items:center; gap:14px; }
  .metric-card small { display:block; color:#667; }
  .metric-card strong { font-size:1.4rem; }
  .metric-icon { display:grid; place-items:center; width:52px; height:52px; border-radius:50%; background:#e7ecfd; color:#5069d8; font-weight:700; }
  .metric-icon.orange { background:#fff0de; color:#f59d32; }
  .metric-icon.green { background:#def5e8; color:#168a55; }
  .metric-icon.pink { background:#fde5ef; color:#d63a75; }
  .dashboard-grid { display:grid; grid-template-columns:2fr 1fr; gap:20px; }
  .bars { display:flex; justify-content:space-around; text-align:center; }
  .bar-pair { display:flex; align-items:flex-end; gap:6px; height:180px; }
  .bar-pair i { width:28px; background:#5069d8; }
  .bar-pair i.expense { background:#f59d32; }
  .donut { width:180px; height:180px; margin:12px auto; border-radius:50%; -webkit-mask:radial-gradient(circle,#0000 55px,#000 56px); mask:radial-gradient(circle,#0000 55px,#000 56px); }
  .item { padding:10px 0; border-bottom:1px solid #e8ebf0; }
  .item span { display:block; color:#667; }
  @media (max-width:800px) { .dashboard-grid { grid-template-columns:1fr; } }
</style>

<h1>Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}</h1>

@php $tones = ['', 'orange', 'green', 'pink']; @endphp
<div class="metric-grid">
  @foreach($cards as $label => $value)
    <div class="card metric-card">
      <div class="metric-icon {{ $tones[$loop->index] }}">{{ substr($label, 0, 1) }}</div>
      <div><small>{{ $label }}</small><strong>{{ $value }}</strong></div>
    </div>
  @endforeach
</div>

<div class="dashboard-grid">
  <div class="card">
    <h2>Fees (blue) and expenses (orange)</h2>
    <div class="bars">
      @foreach($months as $m)
        <div>
          <div class="bar-pair">
            <i {!! 'style="height:' . ($m['fees'] / $max * 100) . '%"' !!} title="Fees: KES {{ number_format($m['fees']) }}"></i>
            <i class="expense" {!! 'style="height:' . ($m['expenses'] / $max * 100) . '%"' !!} title="Expenses: KES {{ number_format($m['expenses']) }}"></i>
          </div>
          {{ $m['label'] }}
        </div>
      @endforeach
    </div>
  </div>

  <div class="card">
    <h2>Students</h2>
    @php
      $share = $male + $female ? $female / ($male + $female) * 100 : 0;
      $ring = $male + $female ? "conic-gradient(#5069d8 0 {$share}%, #f59d32 0)" : '#e8ebf0';
    @endphp
    <div class="donut" style="background: {{ $ring }}"></div>
    <p>Female (blue): {{ $female }} &nbsp; Male (orange): {{ $male }}</p>
  </div>

  <div class="card">
    <h2>Upcoming events</h2>
    <a href="{{ route('events.index') }}">View all</a>
    @forelse($events as $e)
      <div class="item"><strong>{{ $e->title }}</strong><span>{{ date('l, d M Y', strtotime($e->event_date)) }}</span></div>
    @empty
      <p>No upcoming events.</p>
    @endforelse
  </div>

  <div class="card">
    <h2>Notice board</h2>
    <a href="{{ route('notices.index') }}">View all</a>
    @forelse($notices as $n)
      <div class="item"><strong>{{ $n->title }}</strong><span>{{ $n->created_at->format('d M Y') }}</span></div>
    @empty
      <p>No notices yet.</p>
    @endforelse
  </div>
</div>
@endsection