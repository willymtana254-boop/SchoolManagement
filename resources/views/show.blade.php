@extends('layout')
@section('content')
<h1>{{ $student->name }}</h1>
<p>{{ $student->admission_no }},{{ $student->schoolClass->name }}.Guardian: {{ $student->guardian_phone }}.
  <a href="{{ route('students.edit',#student) }}">Edit</a></p>

<h2>Fees</h2>
<p>Balance: <strong>KES {{ number_format($student->balance()) }}</strong></p>
<form method="post" action="{{ route ('students.pay', $student) }}">
    @csrf 
    <input type="number" name="amount" min="1" placeholder="Amount" required>
    <input name="reference" placeholder="M-pesa code or receipt" required>
    <button>Record payment</button>
</form>
<table>
    @foreach($student->payments as $p)
    <tr><td>{{ $p->created_at->format('d M Y') }}</td><td>{{ $p->reference }}</td><td>KES {{ number_format($p->amount) }}</td></tr>
    @endforeach
</table>

<h2>Results</h2>
<form method="post" action="{{ route('students.mark',$student) }}">
    @csrf 
    <input name="exam" placeholder="Exam, e.g Term ! 2027" required>
    <input name="subject" placeholder="Subject" required>
    <input type="number" name="score" min="0" max="100" placeholder="Score" required>
    <button>Save mark</button>
</form>
<table>
    @foreach($student->marks as $m)
    <tr><td>{{ $m->exam }}</td><td>{{ $m->subject }}</td><td>{{ $m->score }}</td></tr>
    @endforeach
</table>
@endsection
