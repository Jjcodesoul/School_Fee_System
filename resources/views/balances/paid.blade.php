@extends('layouts.app')

@section('content')

<h2 class="page-title">Fully Paid Students</h2>

<div class="custom-card p-4">

<table class="table">

    <thead>
        <tr>
            <th>Student</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>

    @foreach($students as $student)

        <tr>

            <td>{{ $student->full_name }}</td>

            <td class="text-success">
                PAID
            </td>

        </tr>

    @endforeach

    </tbody>

</table>

</div>

@endsection