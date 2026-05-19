<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Fee;
use App\Models\Payment;
use Carbon\Carbon;

class ReportController extends Controller
{
    // Admin reports method interface framework placeholder
    public function index()
    {
        return view('reports.index');
    }

    // This handles the main Over-The-Counter Cashier Workspace Terminal
    public function cashierIndex()
    {
        // Fetch students and fee listings for the creation dropdown elements
        $students = Student::orderBy('full_name', 'asc')->get();
        $fees = Fee::orderBy('fee_name', 'asc')->get();

        // Paginate daily shift records so the collection layout loops work cleanly
        $payments = Payment::whereDate('payment_date', Carbon::today())
            ->latest()
            ->paginate(10);

        // Keep track of total shift revenue today
        $shiftTotal = Payment::whereDate('payment_date', Carbon::today())->sum('amount_paid');

        // Pass all variables safely to the view
        return view('payments.index', compact('students', 'fees', 'payments', 'shiftTotal'));
    }

    // Handles submitting a new student registration fee payment entry transaction
    public function storePayment(Request $request)
    {
        $request->validate([
            'student_id'  => 'required|exists:students,id',
            'fee_id'      => 'required|exists:fees,id',
            'amount_paid' => 'required|numeric|min:0.01',
        ]);

        $student = Student::findOrFail($request->student_id);
        $fee = Fee::findOrFail($request->fee_id);

        // Store ledger details statically inside payment record row
        Payment::create([
            'student_id'   => $student->id,
            'fee_id'       => $fee->id,
            'official_id'  => $student->student_id ?? 'N/A',
            'full_name'    => $student->full_name,
            'fee_name'     => $fee->fee_name,
            'amount_paid'  => $request->amount_paid,
            'payment_date' => Carbon::now(),
        ]);

        return redirect()->route('payments.index')->with('success', 'Student over-the-counter collection saved successfully!');
    }

    // Prints receipt clearance invoices windows
    public function generateReceipt($id)
    {
        $payment = Payment::findOrFail($id);
        return view('payments.receipt', compact('payment'));
    }
}