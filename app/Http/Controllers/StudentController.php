<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
   public function index() {
    return view('students.index', ['students' => Student::all()]);
}
public function create() {
    return view('students.create');
}
public function store(Request $request) {
    $data = $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:students',
        'course' => 'required',
    ]);
    Student::create($data);
    return redirect()->route('students.index')->with('success', 'Student added.');
}
public function edit(Student $student) {
    return view('students.edit', compact('student'));
}
public function update(Request $request, Student $student) {
    $data = $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:students,email,' . $student->id,
        'course' => 'required',
    ]);
    $student->update($data);
    return redirect()->route('students.index')->with('success', 'Student updated.');
}
public function destroy(Student $student) {
    $student->delete();
    return redirect()->route('students.index')->with('success', 'Student deleted.');
}
}
