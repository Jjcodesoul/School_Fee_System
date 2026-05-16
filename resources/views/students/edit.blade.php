@extends('layouts.app')

@section('content')

<h2 class="page-title mb-4">
    Edit Student
</h2>

<div class="custom-card p-4">

<form action="{{ route('students.update', $student) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="row">

        <div class="col-md-6 mb-3">

            <label>Student ID</label>

            <input type="text"
                   name="student_id"
                   value="{{ $student->student_id }}"
                   class="form-control"
                   required>

        </div>

        <div class="col-md-6 mb-3">

            <label>Full Name</label>

            <input type="text"
                   name="full_name"
                   value="{{ $student->full_name }}"
                   class="form-control"
                   required>

        </div>

        <div class="col-md-6 mb-3">

            <label>Grade Level</label>

            <input type="text"
                   name="grade_level"
                   value="{{ $student->grade_level }}"
                   class="form-control"
                   required>

        </div>

        <div class="col-md-6 mb-3">

            <label>Section</label>

            <input type="text"
                   name="section"
                   value="{{ $student->section }}"
                   class="form-control"
                   required>

        </div>

        <div class="col-md-6 mb-3">

            <label>Guardian Name</label>

            <input type="text"
                   name="guardian_name"
                   value="{{ $student->guardian_name }}"
                   class="form-control"
                   required>

        </div>

        <div class="col-md-6 mb-3">

            <label>Contact Number</label>

            <input type="text"
                   name="contact_number"
                   value="{{ $student->contact_number }}"
                   class="form-control"
                   required>

        </div>

    </div>

    <button class="btn btn-success">
        Update Student
    </button>

</form>

</div>

@endsection