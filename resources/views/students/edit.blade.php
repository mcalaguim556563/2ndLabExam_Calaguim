@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
  <h2 style="margin:0 0 12px;">Edit</h2>

  @if ($errors->any())
    <div class="errors">
      <ul style="margin:0; padding-left:18px;">
        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('students.update', $student) }}">
    @csrf
    @method('PUT')

    <div class="form-grid">
      <div class="field">
        <label>Student Number</label>
        <input name="student_number" value="{{ old('student_number', $student->student_number) }}">
      </div>

      <div class="field">
        <label>Course</label>
        <input name="course" value="{{ old('course', $student->course) }}">
      </div>

      <div class="field">
        <label>Name</label>
        <input name="name" value="{{ old('name', $student->name) }}">
      </div>

      <div class="field">
        <label>Age</label>
        <input type="number" name="age" value="{{ old('age', $student->age) }}">
      </div>

      <div class="field" style="grid-column:1 / -1;">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $student->email) }}">
      </div>
    </div>

    <div class="actions" style="margin-top:14px;">
      <button class="btn success" type="submit">Update</button>
      <a class="btn" href="{{ route('students.index') }}">Cancel</a>
    </div>
  </form>
@endsection