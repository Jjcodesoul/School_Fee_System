@extends('layouts.app')

@section('content')

<h2 class="page-title mb-4">
    Edit Fee
</h2>

<div class="custom-card p-4">

<form action="{{ route('fees.update', $fee) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="row">

        <div class="col-md-6 mb-3">

            <label>Fee Type</label>

            <input type="text"
                   name="fee_name"
                   value="{{ $fee->fee_name }}"
                   class="form-control"
                   required>

        </div>

        <div class="col-md-6 mb-3">

            <label>Amount</label>

            <input type="number"
                   step="0.01"
                   name="amount"
                   value="{{ $fee->amount }}"
                   class="form-control"
                   required>

        </div>

        <div class="col-md-6 mb-3">

            <label>Grade Level</label>

            <input type="text"
                   name="grade_level"
                   value="{{ $fee->grade_level }}"
                   class="form-control"
                   required>

        </div>

        <div class="col-md-6 mb-3">

            <label>School Year</label>

            <input type="text"
                   name="school_year"
                   value="{{ $fee->school_year }}"
                   class="form-control"
                   required>

        </div>

        <div class="col-md-6 mb-3">

            <label>Semester</label>

            <select name="semester"
                    class="form-control">

                <option value="1st Semester"
                    {{ $fee->semester == '1st Semester' ? 'selected' : '' }}>

                    1st Semester

                </option>

                <option value="2nd Semester"
                    {{ $fee->semester == '2nd Semester' ? 'selected' : '' }}>

                    2nd Semester

                </option>

            </select>

        </div>

        <div class="col-md-6 mb-3">

            <label>Category</label>

            <select name="category"
                    class="form-control">

                <option value="Mandatory"
                    {{ $fee->category == 'Mandatory' ? 'selected' : '' }}>

                    Mandatory

                </option>

                <option value="Optional"
                    {{ $fee->category == 'Optional' ? 'selected' : '' }}>

                    Optional

                </option>

            </select>

        </div>

    </div>

    <button class="btn btn-success">
        Update Fee
    </button>

</form>

</div>

@endsection