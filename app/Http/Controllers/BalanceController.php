<?php

namespace App\Http\Controllers;

use App\Models\Student;

class BalanceController extends Controller
{
    public function index()
    {
        $students = Student::with('payments')->get();

        return view('balances.index', compact('students'));
    }

    public function delinquent()
    {
        $students = Student::all()->filter(function ($student) {
            return $student->balance() > 0;
        });

        return view('balances.delinquent', compact('students'));
    }

    public function fullyPaid()
    {
        $students = Student::all()->filter(function ($student) {
            return $student->balance() == 0;
        });

        return view('balances.paid', compact('students'));
    }
}