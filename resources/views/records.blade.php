@extends('layout')
@section('content')
<h1>{{ ucfirst($type) }}</h1>
<p><a href="{{ url($type) }}{{ $archived ?'' : '?archived=1' }}">{{ $archived ? 'Back to current' : 'Show archived'}}</a></p>
<form method="post" enctype="multipart/form-data" action="{{ $edit? route($type.'.update', $edit->id) : route($type.'.store') }}">
  @csrf
  @foreach($fields as $name => [$label, $input])
    <input type="{{ $input }}" name="{{ $name }}" value="{{ old($name) }}" placeholder="{{ $label }}" title="{{ $label }}" required>
  @endforeach
  @if($type === 'teachers')
   <label>ID photo <input type="file" name="photo" accept="image/*"></label>
  @endif
  <button>{{ $edit ? 'Save changes' : 'Add' }}</button>
</form>
<table>
  <tr>@foreach($fields as [$label])<th>{{ $label }}</th>@endforeach</tr>
  @forelse($rows as $row)
    <tr>@foreach($fields as $name => $field)<td>{{ $row->$name }}</td>@endforeach
    @if($type === 'teachers')
      <td>
        @if($row->photo)<img src="{{ url($row->photo) }}" alt="ID photo" style="width:60px;height:75px;object-fit:cover">@endif
        <form method="post" enctype="multipart/form-data" action="{{ route('teachers.photo', $row) }}">
          @csrf 
          <input type="file" name="photo" accept="image/*" required><button>Upload</button>
        </form>
      </td>
    @endif
    </tr>
  @empty
    <tr><td colspan="{{ count($fields) }}">Nothing added yet.</td></tr>
  @endforelse
</table>
@endsection