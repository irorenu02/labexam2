@extends('students.layout')
@section('content')
<h2>Add Student</h2>
<form action="{{ route('students.store') }}" method="POST">
    @csrf
    <input name="name" class="form-control mb-2" placeholder="Name" value="{{ old('name') }}">
    <input name="email" class="form-control mb-2" placeholder="Email" value="{{ old('email') }}">
    <input name="course" class="form-control mb-2" placeholder="Course" value="{{ old('course') }}">
    <button class="btn btn-success">Save</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection