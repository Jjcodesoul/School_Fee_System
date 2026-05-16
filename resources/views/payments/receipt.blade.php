<!DOCTYPE html>
<html>
<head>

    <title>Receipt</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container py-5">

    <div class="card p-5">

        <h2 class="text-center mb-4">
            SCHOOL PAYMENT RECEIPT
        </h2>

        <hr>

        <p>
            <strong>Student:</strong>

            {{ $payment->student->full_name }}
        </p>

        <p>
            <strong>Student ID:</strong>

            {{ $payment->student->student_id }}
        </p>

        <p>
            <strong>Fee Type:</strong>

            {{ $payment->fee->fee_name }}
        </p>

        <p>
            <strong>Amount Paid:</strong>

            ₱{{ number_format($payment->amount_paid, 2) }}
        </p>

        <p>
            <strong>Payment Method:</strong>

            {{ $payment->payment_method }}
        </p>

        <p>
            <strong>Payment Date:</strong>

            {{ $payment->payment_date }}
        </p>

        <hr>

        <h4 class="text-end">

            Remaining Balance:
            ₱{{ number_format($payment->student->balance(), 2) }}

        </h4>

        <div class="mt-4 text-center">

            <button onclick="window.print()"
                    class="btn btn-primary">

                Print Receipt

            </button>

        </div>

    </div>

</div>

</body>
</html>