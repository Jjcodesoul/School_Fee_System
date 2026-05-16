@extends('layouts.app')

@section('content')

<h2 class="page-title">Balance Overview</h2>

<div class="custom-card p-4">

<table class="table">

    <thead>
        <tr>
            <th>Student</th>
            <th>Grade</th>
            <th>Total Paid</th>
            <th>Balance</th>
        </tr>
    </thead>

    <tbody>

    @foreach($students as $student)

        <tr>

            <td>{{ $student->full_name }}</td>

            <td>{{ $student->grade_level }}</td>

            <td>
                ₱{{ number_format($student->payments->sum('amount_paid'), 2) }}
            </td>

            <td>
                ₱{{ number_format($student->balance(), 2) }}
            </td>

        </tr>

    @endforeach

    </tbody>

</table>

</div>

@endsection