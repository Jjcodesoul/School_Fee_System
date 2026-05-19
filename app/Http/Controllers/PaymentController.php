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
        // 1. Fetch data for the form
        $students = Student::all();
        $fees = Fee::all();

        // 2. Fetch payments with the related models so you can use $payment->student->full_name
        $payments = Payment::with(['student', 'fee'])->latest()->get();

        // 3. Pass both form data and payment list
        return view('payments.index', compact('payments', 'students', 'fees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'     => 'required|exists:students,id',
            'fee_id'         => 'required|exists:fees,id',
            'amount_paid'    => 'required|numeric',
            'payment_method' => 'required|string',
        ]);

        Payment::create([
            'student_id'     => $request->student_id,
            'fee_id'         => $request->fee_id,
            'amount_paid'    => $request->amount_paid,
            'payment_method' => $request->payment_method,
            'payment_date'   => now(),
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully!');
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

    public function print($id)
{
    $payment = Payment::with(['student', 'fee'])->findOrFail($id);
    return view('payments.receipt', compact('payment'));
}
}