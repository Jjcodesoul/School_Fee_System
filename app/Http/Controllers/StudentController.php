<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $students = Student::when($search, function ($query) use ($search) {

            $query->where('full_name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%")
                  ->orWhere('grade_level', 'like', "%{$search}%");

        })->latest()->paginate(10);

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'student_id' => 'required|unique:students',
            'full_name' => 'required',
            'grade_level' => 'required',
            'section' => 'required',
            'guardian_name' => 'required',
            'contact_number' => 'required'
        ]);

        Student::create($request->all());

        return redirect()
            ->route('students.index')
            ->with('success', 'Student added successfully.');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([

            'student_id' => 'required|unique:students,student_id,' . $student->id,
            'full_name' => 'required',
            'grade_level' => 'required',
            'section' => 'required',
            'guardian_name' => 'required',
            'contact_number' => 'required'
        ]);

        $student->update($request->all());

        return redirect()
            ->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}