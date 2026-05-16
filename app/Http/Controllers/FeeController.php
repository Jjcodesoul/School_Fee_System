<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    public function index()
    {
        $fees = Fee::latest()->paginate(10);

        return view('fees.index', compact('fees'));
    }

    public function create()
    {
        return view('fees.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'fee_name' => 'required',
            'amount' => 'required|numeric|min:1',
            'grade_level' => 'required',
            'school_year' => 'required',
            'semester' => 'required',
            'category' => 'required'
        ]);

        Fee::create($request->all());

        return redirect()
            ->route('fees.index')
            ->with('success', 'Fee added successfully.');
    }

    public function edit(Fee $fee)
    {
        return view('fees.edit', compact('fee'));
    }

    public function update(Request $request, Fee $fee)
    {
        $request->validate([

            'fee_name' => 'required',
            'amount' => 'required|numeric|min:1',
            'grade_level' => 'required',
            'school_year' => 'required',
            'semester' => 'required',
            'category' => 'required'
        ]);

        $fee->update($request->all());

        return redirect()
            ->route('fees.index')
            ->with('success', 'Fee updated successfully.');
    }

    public function destroy(Fee $fee)
    {
        $fee->delete();

        return redirect()
            ->route('fees.index')
            ->with('success', 'Fee deleted successfully.');
    }
}