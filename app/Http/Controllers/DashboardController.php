<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Payment;
use App\Models\Fee;

class DashboardController extends Controller
{
    public function index()
    {
        // General Global Statistics Count Metrics
        $totalStudents = Student::count();
        $totalCollected = Payment::sum('amount_paid');
        $totalFees = Fee::sum('amount');

        // Sum up absolute remaining outstanding systemic account balances
        $totalReceivables = Student::all()->sum(function ($student) {
            return $student->balance();
        });

        // Populates recent data grid feed logs
        $recentPayments = Payment::with(['student', 'fee'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalStudents',
            'totalCollected',
            'totalFees',
            'totalReceivables',
            'recentPayments'
        ));
    }
}