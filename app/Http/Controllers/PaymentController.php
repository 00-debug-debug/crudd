<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        self::detectOverdue();

        $query = Payment::with(['loan.borrower', 'loan.loanType'])
            ->whereNotNull('installment_number');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('loan.borrower', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        } else {
            // Default: show all installments (paid, partial, overdue, pending)
            $query->whereIn('status', ['Paid', 'Partial', 'Overdue', 'Pending']);
        }

        $payments = $query->orderByDesc('due_date')->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('payments.partials.table', compact('payments'))->render(),
            ]);
        }

        return view('payments.index', compact('payments'));
    }

    public function create(Request $request)
    {
        $loanId        = $request->query('loan_id');
        $installmentId = $request->query('installment_id');
        $payAll        = $request->boolean('payall');

        $loans = Loan::with('borrower')
            ->whereIn('status', ['Approved', 'Overdue'])
            ->orderBy('id')
            ->get();

        $selectedLoan        = $loanId ? Loan::with('borrower')->find($loanId) : null;
        $selectedInstallment = $installmentId ? Payment::find($installmentId) : null;

        return view('payments.create', compact('loans', 'selectedLoan', 'selectedInstallment', 'payAll'));
    }

    public function bulkStore(Request $request)
    {
        $data = $request->validate([
            'installment_ids'   => 'required|array|min:1',
            'installment_ids.*' => 'exists:payments,id',
            'payment_date'      => 'required|date',
            'notes'             => 'nullable|string',
        ]);

        $installments = Payment::whereIn('id', $data['installment_ids'])
            ->whereNotIn('status', ['Paid'])
            ->orderBy('loan_id')
            ->orderBy('installment_number')
            ->get();

        if ($installments->isEmpty()) {
            return back()->with('error', 'No valid unpaid installments selected.');
        }

        $loan = Loan::findOrFail($installments->first()->loan_id);

        $paidElsewhere = (float) $loan->payments()
            ->whereNotIn('id', $data['installment_ids'])
            ->sum('amount_paid');

        $runningPaid = $paidElsewhere;

        foreach ($installments as $inst) {
            $totalDue    = (float) $inst->amount_due + (float) $inst->penalty;
            $runningPaid += $totalDue;
            $remaining   = max(0, (float) $loan->total_payable - $runningPaid);

            $inst->update([
                'amount_paid'       => $totalDue,
                'payment_date'      => $data['payment_date'],
                'remaining_balance' => $remaining,
                'status'            => 'Paid',
                'notes'             => $data['notes'] ?? null,
            ]);
        }

        $unpaid = $loan->payments()->whereNotIn('status', ['Paid'])->count();
        if ($unpaid === 0) {
            $loan->update(['status' => 'Paid']);
        }

        $count = $installments->count();
        return redirect()->route('loans.show', $loan)
            ->with('success', "{$count} installment(s) paid in full successfully.");
    }

    // AJAX: return pending/overdue installments for a loan
    public function installments(Loan $loan)
    {
        $installments = $loan->payments()
            ->whereIn('status', ['Pending', 'Overdue', 'Partial'])
            ->orderBy('installment_number')
            ->get(['id', 'installment_number', 'due_date', 'amount_due', 'amount_paid', 'penalty', 'status']);

        return response()->json($installments);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'installment_id' => 'required|exists:payments,id',
            'amount_paid'    => 'required|numeric|min:0.01',
            'payment_date'   => 'required|date',
            'penalty'        => 'nullable|numeric|min:0',
            'notes'          => 'nullable|string',
        ]);

        $installment = Payment::findOrFail($data['installment_id']);
        $loan        = $installment->loan;

        if ($installment->status === 'Paid') {
            return back()->with('error', 'This installment is already fully paid.')->withInput();
        }

        $penalty   = (float) ($data['penalty'] ?? $installment->penalty);
        $totalDue  = (float) $installment->amount_due + $penalty;

        if ($data['amount_paid'] > $totalDue) {
            return back()->withErrors([
                'amount_paid' => 'Payment of ₱' . number_format($data['amount_paid'], 2) .
                    ' exceeds amount due of ₱' . number_format($totalDue, 2) . ' for this installment.',
            ])->withInput();
        }

        $status = $data['amount_paid'] >= $totalDue ? 'Paid' : 'Partial';

        // Remaining loan balance = total_payable minus all payments including this one
        $otherPaid = $loan->payments()->where('id', '!=', $installment->id)->sum('amount_paid');
        $remaining = max(0, (float) $loan->total_payable - $otherPaid - $data['amount_paid']);

        $installment->update([
            'amount_paid'       => $data['amount_paid'],
            'payment_date'      => $data['payment_date'],
            'penalty'           => $penalty,
            'remaining_balance' => $remaining,
            'status'            => $status,
            'notes'             => $data['notes'] ?? null,
        ]);

        // If all installments are Paid, close the loan
        $unpaid = $loan->payments()->whereNotIn('status', ['Paid'])->count();
        if ($unpaid === 0) {
            $loan->update(['status' => 'Paid']);
        }

        return redirect()
            ->route('loans.show', $loan)
            ->with('success', 'Payment recorded for Installment #' . $installment->installment_number . '.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['loan.borrower', 'loan.loanType']);
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $payment->load('loan.borrower');
        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'amount_paid'  => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'penalty'      => 'nullable|numeric|min:0',
            'notes'        => 'nullable|string',
        ]);

        $loan     = $payment->loan;
        $penalty  = (float) ($data['penalty'] ?? $payment->penalty);
        $totalDue = (float) $payment->amount_due + $penalty;

        if ($data['amount_paid'] > $totalDue) {
            return back()->withErrors([
                'amount_paid' => 'Payment exceeds installment amount due of ₱' . number_format($totalDue, 2) . '.',
            ])->withInput();
        }

        $status    = $data['amount_paid'] >= $totalDue ? 'Paid' : 'Partial';
        $otherPaid = $loan->payments()->where('id', '!=', $payment->id)->sum('amount_paid');
        $remaining = max(0, (float) $loan->total_payable - $otherPaid - $data['amount_paid']);

        $payment->update([
            'amount_paid'       => $data['amount_paid'],
            'payment_date'      => $data['payment_date'],
            'penalty'           => $penalty,
            'remaining_balance' => $remaining,
            'status'            => $status,
            'notes'             => $data['notes'] ?? null,
        ]);

        // Recalculate loan status
        $unpaid = $loan->payments()->whereNotIn('status', ['Paid'])->count();
        if ($unpaid === 0) {
            $loan->update(['status' => 'Paid']);
        } elseif ($loan->status === 'Paid') {
            $newStatus = $loan->due_date < Carbon::today() ? 'Overdue' : 'Approved';
            $loan->update(['status' => $newStatus]);
        }

        return redirect()->route('loans.show', $loan)->with('success', 'Payment updated successfully.');
    }

    /**
     * Mark pending-past-due installments as Overdue with progressive penalties.
     * nth overdue installment for a loan → n × loan.penalty_rate % of amount_due.
     * Pass $loanId to limit the check to one loan (e.g. from show/edit pages).
     */
    public static function detectOverdue(?int $loanId = null): void
    {
        $query = Payment::where('status', 'Pending')
            ->where('due_date', '<', Carbon::today())
            ->orderBy('loan_id')
            ->orderBy('installment_number');

        if ($loanId) {
            $query->where('loan_id', $loanId);
        }

        $pending = $query->get();
        if ($pending->isEmpty()) {
            return;
        }

        $loanIds = $pending->pluck('loan_id')->unique()->toArray();

        foreach ($pending as $inst) {
            $nth = Payment::where('loan_id', $inst->loan_id)
                       ->where('status', 'Overdue')
                       ->count() + 1;

            $inst->update([
                'status'  => 'Overdue',
                'penalty' => round($inst->amount_due * ($nth * 0.10), 2),
            ]);
        }

        // Sync loan status to Overdue for any affected loans still marked Approved
        Loan::whereIn('id', $loanIds)
            ->where('status', 'Approved')
            ->where('due_date', '<', Carbon::today())
            ->update(['status' => 'Overdue']);
    }

    public function destroy(Payment $payment)
    {
        $loan = $payment->loan;

        // Reset the installment instead of deleting it
        $newStatus = ($payment->due_date && $payment->due_date < Carbon::today()) ? 'Overdue' : 'Pending';

        $payment->update([
            'amount_paid'       => 0,
            'payment_date'      => null,
            'penalty'           => 0,
            'remaining_balance' => null,
            'status'            => $newStatus,
            'notes'             => null,
        ]);

        // Reopen loan if it was marked Paid
        if ($loan->status === 'Paid') {
            $newLoanStatus = $loan->due_date < Carbon::today() ? 'Overdue' : 'Approved';
            $loan->update(['status' => $newLoanStatus]);
        }

        return redirect()->route('loans.show', $loan)
            ->with('success', 'Payment cleared. Installment #' . $payment->installment_number . ' reset to ' . $newStatus . '.');
    }
}
