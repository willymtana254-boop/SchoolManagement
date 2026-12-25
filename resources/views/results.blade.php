@extends('layout')
@section('content')
<style>@media print {aside,header,form,button { display:none !important; } .page{ margin:0; } }</style>
<h1>class results {{$class ? '- ' .$class->name : '' }} </h1>
<form>
  <select name="class" required onchange="this.form.submit()">
    <option value="">Choose class</option>
    @foreach($classes as $c)<option value={{ $c->id }}" @selected($class?->id === $c->id)>{{$c->name }}</option>@endforeach   
  </select>
    @if($exams->isNotEmpty())
        <select name="exam">
        @foreach($exams as $e)<option @selected($e === $exams)>{{ $e }}</option>@endforeach
        </select>
    @endif
    <button>Show</button>
</form>

@if($rows->isNotEmpty())
  <h2>{{ $exam }}</h2>
  <div style="overflow-x:auto">
  <table>
    <tr><th>Position</th><th>Name</th>@foreach($subjects as $sub)<th>{{ $sub }}</th>@endforeach<th>Total</th><th>Average</th></tr>
    @php $Position = 0; $last = null; @endphp
    @foreach( $rows as $s)
        @php 
        $total = $s->marks->sum('score');
        if ($total !== $last) { $position = $loop->iteration; $last = $total; }
        @endphp
        <tr>
        <td>{{ $position }}</td>
        <td>{{ $s->name }}</td>
        @foreach($subjects as $sub)<td>{{ $s->marks->firstwhere('subject', $sub)?->'-' }}</td>@endforeach
        <td>{{ $total }}</td>
        <td>{{ round($s->marks->avg('score'), 1) }}</td>
        </tr>
    @endforeach
  </table>
  </div>
  <button onclick="window.print()">Print</button>
@elseif($class)
  <p>No marks entered for this class yet.</p>
@endif
@endsection
  