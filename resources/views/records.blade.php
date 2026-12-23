@extends('layout')
@section('content')
<h1>{{ ucfirst($type) }}</h1>
<form method="post" action="{{ route($type.'.store') }}">
  @csrf
  @foreach($fields as $name => [ $label,$input ])
    <input type="{{ $input }}" name ="{{ $name }}" value="{{ old($name) }}" placeholder="{{ $label }}"title="{{ $label }}" required>
  @endforeach
  <button>Add</button>
</form>
<table>
    <tr>@foreach($fields as [$label])<th>{{ $label }}</th>@endforeach</tr>
    @forelse($rows as $row)
      <tr>@foreach($fields as $name => $field)<td>{{ $row->$name }}</td>@endforeach</tr>
    @empty
    <tr><td colspan="{{ count($fields) }}">Nothing added yet.</td></tr>
    @endforelse
</table>
@endsection
