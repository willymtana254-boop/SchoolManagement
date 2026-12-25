@extends('layout')
@section('title', ucfirst($type) . ' - School Manager')
@section('content')
<div class="page-heading">
  <div><h1>{{ ucfirst($type) }}</h1><p>{{ $archived ? 'Archived records.' : 'Create and manage current records.' }}</p></div>
  <a class="secondary-button" href="{{ route($type.'.index', $archived ? [] : ['archived' => 1]) }}">{{ $archived ? 'View current' : 'Show archived' }}</a>
</div>
<div class="card" style="margin-bottom:16px">
  <div class="card-header"><h2>{{ $edit ? 'Edit record' : 'Add record' }}</h2></div>
  <div class="card-body">
    <form class="form-grid" method="post" enctype="multipart/form-data" action="{{ $edit ? route($type.'.update', $edit->id) : route($type.'.store') }}">
      @csrf
      @foreach($fields as $name => [$label, $input])
        <div class="field-group"><label for="{{ $name }}">{{ $label }}</label><input class="field" id="{{ $name }}" type="{{ $input }}" name="{{ $name }}" value="{{ old($name, $edit?$edit->$name:'') }}" required></div>
      @endforeach
      @if($type === 'teachers')
        <div class="field-group"><label for="photo">Photo (max 2MB)</label><input class="field" id="photo" type="file" name="photo" accept="image/*"></div>
      @endif
      <div class="form-actions"><button class="primary-button" type="submit">{{ $edit ? 'Save changes' : 'Add record' }}</button></div>
    </form>
  </div>
</div>
<div class="card table-wrap">
  <table>
    <thead><tr>@foreach($fields as [$label])<th>{{ $label }}</th>@endforeach @if($type === 'teachers')<th>Photo</th>@endif<th></th></tr></thead>
    <tbody>
      @forelse($rows as $row)
        <tr>
          @foreach($fields as $name => $field)<td>{{ $row->$name }}</td>@endforeach
          @if($type === 'teachers')<td>@if($row->photo)<img src="{{ route('photos.show', ['file' => basename($row->photo)]) }}" alt="{{ $row->name }}" style="width:60px;height:75px;object-fit:cover;border-radius:6px">@endif</td>@endif
          <td>
            @unless($archived)
              <a class="link" href="{{ route($type.'.index', ['edit' => $row->id]) }}">Edit</a>
            @endunless
            <form method="post" action="{{ route($type.'.toggle', $row->id) }}" style="display:inline">@csrf<button class="text-button" type="submit">{{ $archived ? 'Restore' : 'Archive' }}</button></form>
          </td>
        </tr>
      @empty
        <tr><td colspan="{{ count($fields) + 2 }}"><div class="empty-state">Nothing added yet.</div></td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection