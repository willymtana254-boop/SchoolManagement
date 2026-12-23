@extends('layout')
@section('title', ucfirst($type) . ' - School Manager')
@section('content')
<div class="page-heading">
  <div><h1>{{ ucfirst($type) }}</h1><p>View and add {{ $type }} records.</p></div>
</div>
<div class="card" style="margin-bottom:16px">
  <div class="card-header"><h2>Add {{ rtrim(ucfirst($type), 's') }}</h2></div>
  <div class="card-body">
    <form class="inline-form" method="post" action="{{ route($type.'.store') }}">
      @csrf
      @foreach($fields as $name => [$label, $input])
        <input class="field" type="{{ $input }}" name="{{ $name }}" value="{{ old($name) }}" placeholder="{{ $label }}" title="{{ $label }}" required>
      @endforeach
      <button class="primary-button" type="submit">Add {{ rtrim(ucfirst($type), 's') }}</button>
    </form>
  </div>
</div>
<div class="card table-wrap">
  <table>
    <thead><tr>@foreach($fields as [$label])<th>{{ $label }}</th>@endforeach</tr></thead>
    <tbody>
      @forelse($rows as $row)
        <tr>@foreach($fields as $name => $field)<td>{{ $row->$name }}</td>@endforeach</tr>
      @empty
        <tr><td colspan="{{ count($fields) }}"><div class="empty-state">Nothing added yet.</div></td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
