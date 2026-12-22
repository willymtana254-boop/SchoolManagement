@extends('layout')
@section('content')
<h1>Dashboard</h1>
<p>Students: <strong>{{ $students }} </strong></p>
<p>Classes:  <strong>{{ $classes }}</strong></p>
<p>Fees collected: <strong>KES {{ number_format($collected) }}</strong></p>
@endsection
