<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use App\Models\Fee;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with([
            'student',
            'fee'
        ])->latest()->paginate(10);

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $students = Student::all();

        $fees = Fee::all();

        return view('payments.create', compact(
            'students',
            'fees'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([

            'student_id' => 'required',
            'fee_id' => 'required',
            'amount_paid' => 'required|numeric|min:1',
            'payment_method' => 'required',
            'payment_date' => 'required'
        ]);

        Payment::create($request->all());

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        return view('payments.receipt', compact('payment'));
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment deleted successfully.');
    }
}