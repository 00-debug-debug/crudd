<?php

namespace App\Http\Controllers;

use App\Models\Borrower;
use App\Models\Loan;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Auto-update overdue loans
        Loan::where('status', 'Approved')
            ->where('due_date', '<', Carbon::today())
            ->update(['status' => 'Overdue']);

        $stats = [
            'total_borrowers'  => Borrower::count(),
            'active_borrowers' => Borrower::where('status', 'Active')->count(),
            'total_loans'      => Loan::count(),
            'pending_loans'    => Loan::where('status', 'Pending')->count(),
            'approved_loans'   => Loan::where('status', 'Approved')->count(),
            'overdue_loans'    => Loan::where('status', 'Overdue')->count(),
            'paid_loans'       => Loan::where('status', 'Paid')->count(),
            'total_released'   => Loan::whereIn('status', ['Approved', 'Paid', 'Overdue'])->sum('amount'),
            'total_collected'  => Payment::sum('amount_paid'),
            'total_outstanding'=> Loan::whereIn('status', ['Approved', 'Overdue'])->sum('total_payable'),
        ];

        $recentLoans = Loan::with(['borrower', 'loanType'])
            ->latest()
            ->take(5)
            ->get();

        $overdueLoans = Loan::with(['borrower'])
            ->where('status', 'Overdue')
            ->orderBy('due_date')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentLoans', 'overdueLoans'));
    }
}
