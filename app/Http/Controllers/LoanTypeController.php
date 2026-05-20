<?php

namespace App\Http\Controllers;

use App\Models\LoanType;
use Illuminate\Http\Request;

class LoanTypeController extends Controller
{
    public function index(Request $request)
    {
        $query = LoanType::withCount('loans');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        $loanTypes = $query->latest()->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('loan-types.partials.table', compact('loanTypes'))->render(),
            ]);
        }

        return view('loan-types.index', compact('loanTypes'));
    }

    public function create()
    {
        return view('loan-types.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                 => 'required|string|max:255|unique:loan_types,name',
            'description'          => 'nullable|string',
            'default_interest_rate'=> 'required|numeric|min:0|max:100',
            'max_term_days'        => 'required|integer|min:1',
            'is_active'            => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        LoanType::create($data);

        return redirect()->route('loan-types.index')->with('success', 'Loan type created successfully.');
    }

    public function edit(LoanType $loanType)
    {
        return view('loan-types.edit', compact('loanType'));
    }

    public function update(Request $request, LoanType $loanType)
    {
        $data = $request->validate([
            'name'                 => 'required|string|max:255|unique:loan_types,name,' . $loanType->id,
            'description'          => 'nullable|string',
            'default_interest_rate'=> 'required|numeric|min:0|max:100',
            'max_term_days'        => 'required|integer|min:1',
            'is_active'            => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $loanType->update($data);

        return redirect()->route('loan-types.index')->with('success', 'Loan type updated successfully.');
    }

    public function destroy(LoanType $loanType)
    {
        if ($loanType->loans()->exists()) {
            return back()->with('error', 'Cannot delete a loan type that is in use.');
        }
        $loanType->delete();
        return redirect()->route('loan-types.index')->with('success', 'Loan type deleted.');
    }
}
