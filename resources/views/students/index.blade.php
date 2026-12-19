@extends('students.layout')
@section('content')
<h2>Students</h2>
<a href="{{ route('students.create') }}" class="btn btn-primary mb-3">Add Student</a>
<table class="table table-bordered">
    <tr><th>Name</th><th>Email</th><th>Course</th><th>Actions</th></tr>
    @foreach ($students as $s)
    <tr>
        <td>{{ $s->name }}</td>
        <td>{{ $s->email }}</td>
        <td>{{ $s->course }}</td>
        <td>
            <a href="{{ route('students.edit', $s) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('students.destroy', $s) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection