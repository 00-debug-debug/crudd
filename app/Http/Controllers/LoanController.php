<?php

namespace App\Http\Controllers;

use App\Models\Borrower;
use App\Models\Loan;
use App\Models\LoanType;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        PaymentController::detectOverdue();

        $query = Loan::with(['borrower', 'loanType']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('borrower', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $loans = $query->latest()->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('loans.partials.table', compact('loans'))->render(),
            ]);
        }

        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $borrowers = Borrower::where('status', 'Active')->orderBy('name')->get();
        $loanTypes = LoanType::where('is_active', true)->orderBy('name')->get();
        return view('loans.create', compact('borrowers', 'loanTypes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'borrower_id'   => 'required|exists:borrowers,id',
            'loan_type_id'  => 'required|exists:loan_types,id',
            'amount'        => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'penalty_rate'  => 'nullable|numeric|min:0|max:100',
            'term'          => 'required|integer|min:1',
            'term_unit'     => 'required|in:days,weeks,months',
            'date_released' => 'required|date',
            'due_date'      => 'required|date|after:date_released',
            'status'        => 'required|in:Pending,Approved',
            'notes'         => 'nullable|string',
        ]);

        $data['penalty_rate']  = $data['penalty_rate'] ?? 0;
        $interest              = ($data['amount'] * $data['interest_rate']) / 100;
        $data['total_payable'] = $data['amount'] + $interest;

        $loan = Loan::create($data);

        if ($loan->status === 'Approved') {
            $loan->generatePaymentSchedule();
        }

        return redirect()->route('loans.index')->with('success', 'Loan record created successfully.');
    }

    public function show(Loan $loan)
    {
        $loan->load(['borrower', 'loanType']);
        PaymentController::detectOverdue($loan->id);
        $paidCount = $loan->payments()->where('status', 'Paid')->count();
        $schedule  = $loan->payments()->orderBy('installment_number')->paginate(10);
        return view('loans.show', compact('loan', 'schedule', 'paidCount'));
    }

    public function edit(Loan $loan)
    {
        $borrowers = Borrower::where('status', 'Active')->orderBy('name')->get();
        $loanTypes = LoanType::where('is_active', true)->orderBy('name')->get();
        return view('loans.edit', compact('loan', 'borrowers', 'loanTypes'));
    }

    public function update(Request $request, Loan $loan)
    {
        $data = $request->validate([
            'borrower_id'   => 'required|exists:borrowers,id',
            'loan_type_id'  => 'required|exists:loan_types,id',
            'amount'        => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'penalty_rate'  => 'nullable|numeric|min:0|max:100',
            'term'          => 'required|integer|min:1',
            'term_unit'     => 'required|in:days,weeks,months',
            'date_released' => 'required|date',
            'due_date'      => 'required|date|after:date_released',
            'status'        => 'required|in:Pending,Approved,Paid,Overdue',
            'notes'         => 'nullable|string',
        ]);

        $data['penalty_rate']  = $data['penalty_rate'] ?? 0;
        $interest              = ($data['amount'] * $data['interest_rate']) / 100;
        $data['total_payable'] = $data['amount'] + $interest;

        $wasApproved = in_array($loan->status, ['Approved', 'Overdue']);
        $loan->update($data);

        // Regenerate schedule if moving to Approved for the first time,
        // or if loan terms changed and no installment has been paid yet
        $hasPaid = $loan->payments()->where('status', 'Paid')->exists();
        if (in_array($loan->status, ['Approved', 'Overdue']) && !$hasPaid) {
            $loan->generatePaymentSchedule();
        } elseif (!$wasApproved && $loan->status === 'Approved') {
            $loan->generatePaymentSchedule();
        }

        return redirect()->route('loans.index')->with('success', 'Loan record updated successfully.');
    }

    public function destroy(Loan $loan)
    {
        if ($loan->payments()->exists()) {
            return back()->with('error', 'Cannot delete a loan that has payment records.');
        }
        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Loan record deleted.');
    }
}
