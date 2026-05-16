@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="page-title">
        Student Management
    </h2>

    <a href="{{ route('students.create') }}"
       class="btn btn-primary">
        + Add Student
    </a>

</div>

<div class="custom-card p-4">

    <form method="GET"
          class="mb-3">

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search student...">

    </form>

    <table class="table table-hover">

        <thead>

            <tr>

                <th>Student ID</th>
                <th>Name</th>
                <th>Grade</th>
                <th>Section</th>
                <th>Guardian</th>
                <th>Contact</th>
                <th>Balance</th>
                <th width="180">Actions</th>

            </tr>

        </thead>

        <tbody>

            @forelse($students as $student)

            <tr>

                <td>{{ $student->student_id }}</td>

                <td>{{ $student->full_name }}</td>

                <td>{{ $student->grade_level }}</td>

                <td>{{ $student->section }}</td>

                <td>{{ $student->guardian_name }}</td>

                <td>{{ $student->contact_number }}</td>

                <td>
                    ₱{{ number_format($student->balance(), 2) }}
                </td>

                <td>

                    <a href="{{ route('students.edit', $student) }}"
                       class="btn btn-success btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('students.destroy', $student) }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">

                            Delete

                        </button>

                    </form>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="8"
                    class="text-center">

                    No students found.

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

    {{ $students->links() }}

</div>

@endsection