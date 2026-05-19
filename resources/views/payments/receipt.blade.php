<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official Receipt - Trans #{{ $payment->id }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 14px;
            color: #000;
            background: #fff;
            padding: 20px;
            max-width: 400px;
            margin: 0 auto;
        }
        .text-center { text-align: center; }
        .divider { border-top: 1px dashed #000; margin: 15px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 5px 0; }
        .total-row { font-weight: bold; font-size: 16px; }
        .footer-note { font-size: 11px; margin-top: 25px; color: #555; }
        
        /* Triggers the printer window context automatically and hides page headers */
        @media print {
            body { padding: 0; margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
            🖨️ Print Receipt
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #64748b; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
            Close Window
        </button>
    </div>

    <div class="text-center">
        <h3>SCHOOL FEE MANAGEMENT SYSTEM</h3>
        <p>Official Payment Receipt</p>
    </div>

    <div class="divider"></div>

    <table>
        <tr>
            <td><strong>Date/Time:</strong></td>
            <td style="text-align: right;">{{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') }}</td>
        </tr>
        <tr>
            <td><strong>OR Number:</strong></td>
            <td style="text-align: right;">OR-000{{ $payment->id }}</td>
        </tr>
        <tr>
            <td><strong>Student ID:</strong></td>
            <td style="text-align: right;">{{ $payment->official_id }}</td>
        </tr>
        <tr>
            <td><strong>Name:</strong></td>
            <td style="text-align: right;">{{ strtoupper($payment->full_name) }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <table>
        <thead>
            <tr style="text-align: left; font-weight: bold;">
                <td>Description</td>
                <td style="text-align: right;">Amount</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $payment->fee_name }} Collection Portion</td>
                <td style="text-align: right;">₱{{ number_format($payment->amount_paid, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="divider"></div>

    <table>
        <tr class="total-row">
            <td>TOTAL AMOUNT PAID:</td>
            <td style="text-align: right;">₱{{ number_format($payment->amount_paid, 2) }}</td>
        </tr>
        <tr>
            <td style="font-size: 12px; color: #444;">Payment Mode:</td>
            <td style="text-align: right; font-size: 12px;">Over-The-Counter Cash</td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="text-center footer-note">
        <p>Thank you for your payment!</p>
        <p>Keep this document copy for enrollment clearance validation records.</p>
    </div>

    <script>
        // Auto open the printer command frame layout instantly when loaded
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>