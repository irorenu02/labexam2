@extends('students.layout')
@section('content')
<h2>Edit Student</h2>
<form action="{{ route('students.update', $student) }}" method="POST">
    @csrf @method('PUT')
    <input name="name" class="form-control mb-2" value="{{ old('name', $student->name) }}">
    <input name="email" class="form-control mb-2" value="{{ old('email', $student->email) }}">
    <input name="course" class="form-control mb-2" value="{{ old('course', $student->course) }}">
    <button class="btn btn-success">Update</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection