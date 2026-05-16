<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Payment;
use App\Models\Fee;

class DashboardController extends Controller
{
    public function index()
    {
        $students = Student::count();
        $totalCollected = Payment::sum('amount_paid');
        $totalFees = Fee::sum('amount');

        $receivables = Student::all()->sum(function ($student) {
            return $student->balance();
        });

        $recentPayments = Payment::with(['student', 'fee'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'students',
            'totalCollected',
            'totalFees',
            'receivables',
            'recentPayments'
        ));
    }
}