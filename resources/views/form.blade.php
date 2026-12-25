@extends('layout')
@section('title', ($student->exists ? 'Edit student' : 'Add student') . ' - School Manager')
@section('content')
<div class="page-heading">
  <div><h1>{{ $student->exists ? 'Edit student' : 'Admit a student' }}</h1><p>{{ $student->exists ? 'Update the student profile.' : 'Create a new student record.' }}</p></div>
</div>
<div class="card form-card">
  <div class="card-header"><h2>Student information</h2></div>
  <div class="card-body">
    <form method="post" enctype="multipart/form-data" action="{{ $student->exists ? route('students.update',$student) : route('students.store') }}">
      @csrf
      @if($student->exists) @method('PUT') @endif
      <div class="form-grid">
        <div class="field-group">
          <label for="admission_no">Admission number</label>
          <input class="field" id="admission_no" name="admission_no" value="{{ old('admission_no',$student->admission_no) }}" placeholder="ADM-001" required>
        </div>
        <div class="field-group">
          <label for="name">Full name</label>
          <input class="field" id="name" name="name" value="{{ old('name',$student->name) }}" placeholder="Student full name" required>
        </div>
        <div class="field-group">
          <label for="school_class_id">Class</label>
          <select class="field" id="school_class_id" name="school_class_id" required>
            <option value="">Select a class</option>
            @foreach($classes as $c)
              <option value="{{ $c->id }}" @selected(old('school_class_id', $student->school_class_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="field-group">
          <label for="guardian_phone">Guardian phone</label>
          <input class="field" id="guardian_phone" name="guardian_phone" value="{{ old('guardian_phone',$student->guardian_phone) }}" placeholder="0712 345 678" required>
          <label>ID photo (max 2MB) <input type="file" name="photo" accept="image/*"></label>
        </div>
        <div class="field-group">
          <label for="gender">Gender</label>
          <select class="field" id="gender" name="gender">
            <option value="">Not specified</option>
            <option value="male" @selected(old('gender',$student->gender) === 'male')>Male</option>
            <option value="female" @selected(old('gender',$student->gender) === 'female')>Female</option>
          </select>
        </div>
      </div>
      <div class="form-actions">
        <a class="secondary-button" href="{{ $student->exists ? route('students.show',$student) : route('students.index') }}">Cancel</a>
        <button class="primary-button" type="submit">Save student</button>
      </div>
    </form>
  </div>
</div>
@endsection
