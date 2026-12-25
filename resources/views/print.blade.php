<!doctype html>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $card ? 'ID card' : 'Report card' }} - {{ $student->name }}</title>
<style>
  body { font:14px "Segoe UI", sans-serif; margin:24px; }
  .box { border:2px solid #042954; border-radius:10px; padding:16px; max-width: {{ $card ? '320px' : '700px' }} ;}
  h2 { background:#042954; color:#fff; padding:8px; margin:0 0 12px; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
  img { width:100px; height:125px; object-fit:cover; }
  table { width:100%; border-collapse:collapse; } td,th {border:1px solid #ccc; padding:6px;text-align:left; }
  @media print { button { display:none; } }
</style>
<button onclick="window.print()">print</button>
<div class="box">
    <h2>School Manager: {{ $card ? 'Student ID' : 'Report card' }}</h2>
    @if($student->photo)<img src="{{ route('photos.show', ['file' => basename($student->photo)]) }}" alt="{{ $student->name }} photo">@endif
    <p><b>{{ $student->name }}</b><br>Adm no: {{ $student->admission_no }}<br>Class: {{ $student->schoolClass->name }}</p>
    @unless($card)
      @foreach($student->marks->groupBy('exam') as $exam=> $marks )
        <h3>{{ $exam }} (average {{ round($marks->avg('score'), 1) }})</h3>
        <table>@foreach($marks as $m)<tr><td>{{ $m->subject }}</td><td>{{ $m->score }}</td></tr>@endforeach</table>
      @endforeach
      <p>Attendance: {{ $attended }} of {{ $total }} days<br>Fee balance:KES {{ number_format($student->balance()) }}</p>
    @endunless
</div>
