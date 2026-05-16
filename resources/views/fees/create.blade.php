@extends('layouts.app')

@section('content')

<h2 class="page-title mb-4">
    Add Fee Structure
</h2>

<div class="custom-card p-4">

<form action="{{ route('fees.store') }}"
      method="POST">

    @csrf

    <div class="row">

        <div class="col-md-6 mb-3">

            <label>Fee Type</label>

            <input type="text"
                   name="fee_name"
                   class="form-control"
                   placeholder="Tuition Fee"
                   required>

        </div>

        <div class="col-md-6 mb-3">

            <label>Amount</label>

            <input type="number"
                   step="0.01"
                   name="amount"
                   class="form-control"
                   required>

        </div>

        <div class="col-md-6 mb-3">

            <label>Grade Level</label>

            <input type="text"
                   name="grade_level"
                   class="form-control"
                   placeholder="Grade 10"
                   required>

        </div>

        <div class="col-md-6 mb-3">

            <label>School Year</label>

            <input type="text"
                   name="school_year"
                   class="form-control"
                   placeholder="2025-2026"
                   required>

        </div>

        <div class="col-md-6 mb-3">

            <label>Semester</label>

            <select name="semester"
                    class="form-control"
                    required>

                <option value="">
                    Select Semester
                </option>

                <option value="1st Semester">
                    1st Semester
                </option>

                <option value="2nd Semester">
                    2nd Semester
                </option>

            </select>

        </div>

        <div class="col-md-6 mb-3">

            <label>Fee Category</label>

            <select name="category"
                    class="form-control"
                    required>

                <option value="">
                    Select Category
                </option>

                <option value="Mandatory">
                    Mandatory
                </option>

                <option value="Optional">
                    Optional
                </option>

            </select>

        </div>

    </div>

    <button class="btn btn-primary">
        Save Fee
    </button>

</form>

</div>

@endsection