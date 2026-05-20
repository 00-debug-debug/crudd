<?php

namespace App\Http\Controllers;

use App\Models\Borrower;
use Illuminate\Http\Request;

class BorrowerController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrower::withCount('loans');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name',  'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $borrowers = $query->latest()->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('borrowers.partials.table', compact('borrowers'))->render(),
            ]);
        }

        return view('borrowers.index', compact('borrowers'));
    }

    public function create()
    {
        return view('borrowers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                        => 'required|string|max:255',
            'address'                     => 'required|string',
            'phone'                       => 'required|string|max:20|unique:borrowers,phone',
            'email'                       => 'nullable|email|max:255|unique:borrowers,email',
            'status'                      => 'required|in:Active,Blacklisted',
            'notes'                       => 'nullable|string',
            'contact_person_name'         => 'nullable|string|max:255',
            'contact_person_phone'        => 'nullable|string|max:20',
            'contact_person_relationship' => 'nullable|string|max:100',
        ]);

        Borrower::create($data);

        return redirect()->route('borrowers.index')->with('success', 'Borrower added successfully.');
    }

    public function show(Request $request, Borrower $borrower)
    {
        $borrower->load(['loans.loanType']);

        $loanQuery = $borrower->loans()->with('loanType')->latest();

        if ($request->filled('loan_status')) {
            $loanQuery->where('status', $request->input('loan_status'));
        }

        $pagedLoans = $loanQuery->paginate(5)->withQueryString();

        return view('borrowers.show', compact('borrower', 'pagedLoans'));
    }

    public function edit(Borrower $borrower)
    {
        return view('borrowers.edit', compact('borrower'));
    }

    public function update(Request $request, Borrower $borrower)
    {
        $data = $request->validate([
            'name'                        => 'required|string|max:255',
            'address'                     => 'required|string',
            'phone'                       => 'required|string|max:20|unique:borrowers,phone,' . $borrower->id,
            'email'                       => 'nullable|email|max:255|unique:borrowers,email,' . $borrower->id,
            'status'                      => 'required|in:Active,Blacklisted',
            'notes'                       => 'nullable|string',
            'contact_person_name'         => 'nullable|string|max:255',
            'contact_person_phone'        => 'nullable|string|max:20',
            'contact_person_relationship' => 'nullable|string|max:100',
        ]);

        $borrower->update($data);

        return redirect()->route('borrowers.index')->with('success', 'Borrower updated successfully.');
    }

    public function destroy(Borrower $borrower)
    {
        if ($borrower->activeLoans()->exists()) {
            return back()->with('error', 'Cannot delete borrower with active loans.');
        }
        $borrower->delete();
        return redirect()->route('borrowers.index')->with('success', 'Borrower removed successfully.');
    }
}
