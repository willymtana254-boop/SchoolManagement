@extends('layout')
@section('content')
<h1>{{ $student->exists ? 'Edit student':'Admit a student' }}</h1>
<form method="post" action="{{ $student->exists ? route('students.update',$student) : route('students.store') }}">
    @csrf 
    @if($student->exists) @method('PUT') @endif
    <input name="admission_no" value="{{ old('admission_no',$student->admission_no) }}" placeholder="Admission no." required>
    <input name="name" value = "{{ old('name',$student-name) }}" placeholder="Full name" required>
    <select name="school_class_id" required>
        @foreach($classes as $c)
        <option value="{{ $c->id }}" @selected(old('school_class_id', $student->school_class_id) == $c->id)>{{ $c->name }}</option>
        @endforeach
    </select>
    <input name="guardian_phone" value="{{ old('guardian_phone',$student->guardian_phone) }}" placeholder="Guardian phone, 07..." required>
    <button>Save student</button>
</form>
@endsection
