@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark m-0">System Overview</h2>
            <p class="text-muted m-0">Welcome back! Here is your running operational snapshot for today.</p>
        </div>
        <div>
            <span class="badge bg-primary px-3 py-2 rounded-pill">Active Session: Account</span>
        </div>
    </div>

    <div class="row g-4 mb-5">
        
        <div class="col-12 col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon bg-blue">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="stat-title text-uppercase fw-bold">Total Enrolled Pupils</div>
                <div class="stat-value text-dark">{{ $totalStudents ?? 0 }}</div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon bg-green">
                    <i class="fa-solid fa-money-bill-trend-up"></i>
                </div>
                <div class="stat-title text-uppercase fw-bold">Gross Capital Collected</div>
                <div class="stat-value text-dark">₱{{ number_format($totalCollected ?? 0, 2) }}</div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon bg-yellow">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
                <div class="stat-title text-uppercase fw-bold">Assigned Ledger Value</div>
                <div class="stat-value text-dark">₱{{ number_format($totalFees ?? 0, 2) }}</div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon bg-red">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
                <div class="stat-title text-uppercase fw-bold">Total Receivables Gap</div>
                <div class="stat-value text-dark">₱{{ number_format($totalReceivables ?? 0, 2) }}</div>
            </div>
        </div>

    </div>

    <div class="row g-4">
        
        <div class="col-12 col-lg-8">
            <div class="card-box p-0 overflow-hidden" style="border-radius: 20px; box-shadow: 0 8px 24px rgba(0,0,0,0.05);">
                <div class="d-flex justify-content-between align-items-center p-4 bg-white border-bottom">
                    <h5 class="fw-bold text-dark m-0">Recent Transacted Collections Activity</h5>
                    <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View Terminal Workspace</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle m-0">
                        <thead>
                            <tr>
                                <th>Trans Ref</th>
                                <th>Student Identity</th>
                                <th>Collected Categorization</th>
                                <th class="text-end">Value Tendered</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPayments ?? [] as $log)
                                <tr>
                                    <td class="fw-bold text-secondary">#TRN-00{{ $log->id }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $log->student->full_name ?? $log->full_name }}</div>
                                        <span class="text-muted small">{{ $log->student->student_id ?? $log->official_id }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-2 py-1.5 rounded-2">
                                            {{ $log->fee->fee_name ?? $log->fee_name }}
                                        </span>
                                    </td>
                                    <td class="text-end fw-bold text-success">
                                        ₱{{ number_format($log->amount_paid, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5 bg-white">
                                        No recent collection processing logs found in this module shift frame cycle.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card-box">
                <h5 class="fw-bold text-dark mb-4">Your Role Action Profile</h5>
                
                <div class="p-3 rounded-3" style="background-color: #fffbeb; border: 1px solid #fef3c7;">
                    <div class="d-flex gap-2 text-warning mb-2">
                        <i class="fa-solid fa-cash-register mt-1"></i>
                        <strong class="text-dark">Front Terminal Operator Profile</strong>
                    </div>
                    <p class="text-secondary m-0 small" style="line-height: 1.6; text-align: justify;">
                        Your profile environment parameters limit application execution exclusively toward over-the-counter workflow utilities. Proceed to use the processing grid workspace to look up active accounts, input payments adjustments entries actions, inspect outstanding balances sheets datasets and print official compliance receipts documents clearances instantly.
                    </p>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection