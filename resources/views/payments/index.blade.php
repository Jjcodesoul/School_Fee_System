@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="page-title">
        Payment Records
    </h2>

    <a href="{{ route('payments.create') }}"
       class="btn btn-primary">

        + New Payment

    </a>

</div>

<div class="custom-card p-4">

<table class="table table-hover">

    <thead>

        <tr>

            <th>Student</th>
            <th>Fee Type</th>
            <th>Amount Paid</th>
            <th>Method</th>
            <th>Date</th>
            <th>Receipt</th>
            <th width="100">Action</th>

        </tr>

    </thead>

    <tbody>

        @forelse($payments as $payment)

        <tr>

            <td>
                {{ $payment->student->full_name }}
            </td>

            <td>
                {{ $payment->fee->fee_name }}
            </td>

            <td>
                ₱{{ number_format($payment->amount_paid, 2) }}
            </td>

            <td>
                {{ $payment->payment_method }}
            </td>

            <td>
                {{ $payment->payment_date }}
            </td>

            <td>

                <a href="{{ route('payments.show', $payment) }}"
                   class="btn btn-success btn-sm">

                    Receipt

                </a>

            </td>

            <td>

                <form action="{{ route('payments.destroy', $payment) }}"
                      method="POST">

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

            <td colspan="7"
                class="text-center">

                No payment records found.

            </td>

        </tr>

        @endforelse

    </tbody>

</table>

{{ $payments->links() }}

</div>

@endsection