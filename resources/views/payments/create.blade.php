@extends('layouts.app')

@section('content')

<h2 class="page-title mb-4">
    Record Payment
</h2>

<div class="custom-card p-4">

<form action="{{ route('payments.store') }}"
      method="POST">

    @csrf

    <div class="row">

        <div class="col-md-6 mb-3">

            <label>Student</label>

            <select name="student_id"
                    class="form-control"
                    required>

                <option value="">
                    Select Student
                </option>

                @foreach($students as $student)

                <option value="{{ $student->id }}">

                    {{ $student->full_name }}
                    ({{ $student->student_id }})

                </option>

                @endforeach

            </select>

        </div>

        <div class="col-md-6 mb-3">

            <label>Fee Type</label>

            <select name="fee_id"
                    class="form-control"
                    required>

                <option value="">
                    Select Fee
                </option>

                @foreach($fees as $fee)

                <option value="{{ $fee->id }}">

                    {{ $fee->fee_name }}
                    - ₱{{ number_format($fee->amount, 2) }}

                </option>

                @endforeach

            </select>

        </div>

        <div class="col-md-6 mb-3">

            <label>Amount Paid</label>

            <input type="number"
                   step="0.01"
                   name="amount_paid"
                   class="form-control"
                   required>

        </div>

        <div class="col-md-6 mb-3">

            <label>Payment Method</label>

            <select name="payment_method"
                    class="form-control"
                    required>

                <option value="">
                    Select Method
                </option>

                <option value="Cash">
                    Cash
                </option>

                <option value="GCash">
                    GCash
                </option>

                <option value="Bank">
                    Bank
                </option>

            </select>

        </div>

        <div class="col-md-6 mb-3">

            <label>Payment Date</label>

            <input type="date"
                   name="payment_date"
                   class="form-control"
                   required>

        </div>

    </div>

    <button class="btn btn-primary">

        Save Payment

    </button>

</form>

</div>

@endsection