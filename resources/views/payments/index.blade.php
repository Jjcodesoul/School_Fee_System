@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-4">
            <div class="card-box">
                <h5 class="fw-bold mb-4"><i class="fa-solid fa-file-invoice text-primary me-2"></i>Process Payment</h5>
                
                <form action="{{ route('payments.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-muted">Select Student</label>
                        <select name="student_id" class="form-select form-select-lg" required>
                            <option value="">Choose student...</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->full_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">Fee Component</label>
                        <select name="fee_id" class="form-select form-select-lg" required>
                            <option value="">Select fee...</option>
                            @foreach($fees as $fee)
                                <option value="{{ $fee->id }}">{{ $fee->fee_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">Amount Paid (PHP)</label>
                        <input type="number" name="amount_paid" class="form-control form-control-lg" placeholder="0.00" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted">Payment Method</label>
                        <select name="payment_method" class="form-select form-select-lg" required>
                            <option value="Cash">Cash</option>
                            <option value="GCash">GCash</option>
                            <option value="Bank">Bank</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3">
                        <i class="fa-solid fa-paper-plane me-2"></i>Post Payment
                    </button>

                    
<button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-lg w-100 rounded-3">
    <i class="fa-solid fa-print me-2"></i>Print Last Receipt
</button>

                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-box">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0"><i class="fa-solid fa-list-check text-success me-2"></i>Today's Transactions</h5>
                    <span class="badge bg-dark text-success border border-success px-3 py-2 rounded-pill">
                        <i class="fa-solid fa-circle-dot fa-fade me-2"></i>Live Shift Terminal
                    </span>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Fee</th>
                                <th>Amount</th>
                                <th>Method</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                            <tr>
                                <td>{{ $payment->student->full_name ?? 'N/A' }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $payment->fee->fee_name ?? 'N/A' }}</span></td>
                                <td class="fw-bold text-success">₱{{ number_format($payment->amount_paid, 2) }}</td>
                                <td><span class="badge bg-info text-dark">{{ $payment->payment_method }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection