@extends('layouts.app')

@section('title', 'Dashboard')

@section('topbar-actions')
    <a href="{{ route('loans.create') }}" class="btn btn-primary">+ New Loan</a>
@endsection

@section('content')

{{-- ── Portfolio ratio bar (FLUID style) ── --}}
@php
    $totalOut = $stats['total_outstanding'] ?? 0;
    $totalCol = $stats['total_released'] ?? 1;
    $ratioPct = $totalCol > 0 ? min(100, ($totalOut / $totalCol) * 100) : 0;
@endphp
<div class="ratio-bar-wrap">
    <div class="flex-between" style="margin-bottom:4px">
        <span style="font-size:12px;color:var(--text-3)">Portfolio Utilisation</span>
        <span style="font-size:12px;color:var(--text-2);font-weight:600">
            @if($stats['total_loans'] > 0)
                {{ $stats['approved_loans'] + $stats['overdue_loans'] }} Active /
                {{ $stats['total_loans'] }} Total Loans
            @else
                No Loans Yet
            @endif
        </span>
    </div>
    <div class="ratio-track">
        <div class="ratio-fill" style="width:{{ $ratioPct }}%"></div>
    </div>
    <div class="flex-between" style="margin-top:6px">
        <span style="font-size:11px;color:var(--text-3)">
            Capital Deployed &nbsp;
            <span style="color:var(--text-2);font-weight:600">₱{{ number_format($stats['total_released'], 0) }}</span>
        </span>
        <span style="font-size:11px;color:var(--text-3)">
            Outstanding &nbsp;
            <span style="color:var(--red);font-weight:600">₱{{ number_format($totalOut, 0) }}</span>
        </span>
    </div>
</div>

{{-- ── Stat Cards ── --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon-wrap">◉</div>
        <div class="stat-label">Borrowers</div>
        <div class="stat-value">{{ number_format($stats['total_borrowers']) }}</div>
        <div class="stat-sub">{{ $stats['active_borrowers'] }} active</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-wrap">◈</div>
        <div class="stat-label">Total Loans</div>
        <div class="stat-value">{{ number_format($stats['total_loans']) }}</div>
        <div class="stat-sub">{{ $stats['approved_loans'] }} running</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-wrap">◎</div>
        <div class="stat-label">Collected</div>
        <div class="stat-value" style="font-size:20px">₱{{ number_format($stats['total_collected'], 0) }}</div>
        <div class="stat-sub">Total payments received</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-wrap" style="color:var(--red)">⚐</div>
        <div class="stat-label">Overdue</div>
        <div class="stat-value" style="color:{{ $stats['overdue_loans'] > 0 ? 'var(--red)' : 'var(--text-1)' }}">
            {{ number_format($stats['overdue_loans']) }}
        </div>
        <div class="stat-sub" style="color:{{ $stats['overdue_loans'] > 0 ? 'var(--red)' : 'var(--text-3)' }}">
            {{ $stats['overdue_loans'] > 0 ? 'Needs attention' : 'All clear' }}
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-wrap" style="color:var(--yellow)">⏳</div>
        <div class="stat-label">Pending</div>
        <div class="stat-value" style="color:var(--yellow)">{{ number_format($stats['pending_loans']) }}</div>
        <div class="stat-sub">Awaiting approval</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-wrap" style="color:var(--green)">✓</div>
        <div class="stat-label">Paid Off</div>
        <div class="stat-value" style="color:var(--green)">{{ number_format($stats['paid_loans']) }}</div>
        <div class="stat-sub">Fully settled loans</div>
    </div>
</div>

{{-- ── FLUID-style Feature / Action Cards ── --}}
<div class="feature-grid" style="margin-bottom:20px">
    <a href="{{ route('borrowers.create') }}" class="feature-card">
        <div class="arrow-btn">→</div>
        <div class="f-title">Add Borrower</div>
        <div class="f-desc">Register a new client into the system.</div>
    </a>

    <a href="{{ route('loans.create') }}" class="feature-card">
        <div class="arrow-btn">→</div>
        <div class="f-title">New Loan</div>
        <div class="f-desc">Create & release a new loan record.</div>
    </a>

    <a href="{{ route('payments.create') }}" class="feature-card">
        <div class="arrow-btn">→</div>
        <div class="f-title">Record Payment</div>
        <div class="f-desc">Log a repayment for an active loan.</div>
    </a>

    <a href="{{ route('loans.index', ['status'=>'Overdue']) }}" class="feature-card">
        <div class="arrow-btn">→</div>
        <div class="f-title">Overdue Loans</div>
        <div class="f-desc">View all past-due loans needing action.</div>
    </a>

    <a href="{{ route('loans.index', ['status'=>'Pending']) }}" class="feature-card">
        <div class="arrow-btn">→</div>
        <div class="f-title">Pending Approval</div>
        <div class="f-desc">Review and approve new loan requests.</div>
    </a>

    <a href="{{ route('loan-types.index') }}" class="feature-card">
        <div class="arrow-btn">→</div>
        <div class="f-title">Loan Types</div>
        <div class="f-desc">Manage loan categories and interest rates.</div>
    </a>
</div>

{{-- ── Tables Row ── --}}
<div class="two-col">
    {{-- Recent Loans --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Recent Loans</div>
            <a href="{{ route('loans.index') }}" class="btn btn-ghost btn-sm">View All</a>
        </div>
        <div class="table-wrap">
            @if($recentLoans->isEmpty())
                <div class="empty-state"><div class="ei">◈</div>No loans yet.</div>
            @else
            <table>
                <thead>
                    <tr>
                        <th>Borrower</th>
                        <th>Amount</th>
                        <th>Due</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentLoans as $loan)
                    @php $c=['Pending'=>'badge-yellow','Approved'=>'badge-blue','Paid'=>'badge-green','Overdue'=>'badge-red']; @endphp
                    <tr>
                        <td>
                            <div style="font-weight:600">{{ $loan->borrower->name }}</div>
                            <div style="font-size:11px;color:var(--text-3)">{{ $loan->loanType->name }}</div>
                        </td>
                        <td style="font-weight:600">₱{{ number_format($loan->amount, 0) }}</td>
                        <td style="font-size:11.5px;color:var(--text-2)">{{ $loan->due_date->format('M d, Y') }}</td>
                        <td><span class="badge {{ $c[$loan->status] ?? 'badge-gray' }}">{{ $loan->status }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

    {{-- Overdue Loans --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title" style="color:var(--red)">⚐ Overdue</div>
            <a href="{{ route('loans.index', ['status'=>'Overdue']) }}" class="btn btn-ghost btn-sm">View All</a>
        </div>
        <div class="table-wrap">
            @if($overdueLoans->isEmpty())
                <div class="empty-state"><div class="ei" style="color:var(--green)">✓</div>No overdue loans!</div>
            @else
            <table>
                <thead>
                    <tr>
                        <th>Borrower</th>
                        <th>Balance</th>
                        <th>Due</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($overdueLoans as $loan)
                    <tr>
                        <td style="font-weight:600">{{ $loan->borrower->name }}</td>
                        <td style="color:var(--red);font-weight:700">₱{{ number_format($loan->remaining_balance, 0) }}</td>
                        <td style="font-size:11.5px;color:var(--red)">{{ $loan->due_date->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('payments.create', ['loan_id'=>$loan->id]) }}" class="btn btn-success btn-sm">Pay</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>

@endsection
