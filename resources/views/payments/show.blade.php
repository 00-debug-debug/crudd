@extends('layouts.app')

@section('title', 'Payment #' . $payment->id)

@section('content')
<div class="breadcrumb">
    <a href="{{ route('payments.index') }}">Payments</a> <span>›</span> <span>Payment #{{ $payment->id }}</span>
</div>

<div class="card" style="max-width:520px">
    @php
        $sc = ['Pending'=>'badge-gray','Partial'=>'badge-yellow','Paid'=>'badge-green','Overdue'=>'badge-red'];
    @endphp
    <div class="card-header">
        <div class="card-title">Installment #{{ $payment->installment_number }} — Payment Details</div>
        <span class="badge {{ $sc[$payment->status] ?? 'badge-gray' }}">{{ $payment->status }}</span>
    </div>

    <div class="detail-grid">
        <div class="detail-item">
            <label>Borrower</label>
            <div class="value">
                <a href="{{ route('borrowers.show',$payment->loan->borrower) }}" style="color:#f5c5a0;text-decoration:none">{{ $payment->loan->borrower->name }}</a>
            </div>
        </div>
        <div class="detail-item">
            <label>Loan Reference</label>
            <div class="value">
                <a href="{{ route('loans.show',$payment->loan) }}" style="color:#f5c5a0;text-decoration:none">Loan #{{ $payment->loan_id }}</a>
            </div>
        </div>
        <div class="detail-item">
            <label>Due Date</label>
            <div class="value" style="{{ $payment->status==='Overdue' ? 'color:var(--red)' : '' }}">
                {{ $payment->due_date ? $payment->due_date->format('M d, Y') : '—' }}
            </div>
        </div>
        <div class="detail-item">
            <label>Payment Date</label>
            <div class="value">{{ $payment->payment_date ? $payment->payment_date->format('M d, Y') : '—' }}</div>
        </div>
        <div class="detail-item">
            <label>Amount Due</label>
            <div class="value" style="font-size:20px;font-weight:700">₱{{ number_format($payment->amount_due,2) }}</div>
        </div>
        <div class="detail-item">
            <label>Penalty</label>
            <div class="value" style="color:{{ $payment->penalty > 0 ? 'var(--red)' : 'var(--text-3)' }}">
                {{ $payment->penalty > 0 ? '₱'.number_format($payment->penalty,2) : '—' }}
            </div>
        </div>
        <div class="detail-item">
            <label>Amount Paid</label>
            <div class="value" style="font-size:24px;font-weight:800;color:var(--green)">₱{{ number_format($payment->amount_paid,2) }}</div>
        </div>
        <div class="detail-item">
            <label>Remaining Balance</label>
            <div class="value" style="font-size:24px;font-weight:800;color:{{ ($payment->remaining_balance ?? 1) > 0 ? 'var(--red)':'var(--green)' }}">
                {{ $payment->remaining_balance !== null ? '₱'.number_format($payment->remaining_balance,2) : '—' }}
            </div>
        </div>
        @if($payment->notes)
        <div class="detail-item" style="grid-column:1/-1">
            <label>Notes</label>
            <div class="value" style="font-size:13px;color:var(--text-2)">{{ $payment->notes }}</div>
        </div>
        @endif
    </div>

    <div class="gap-10 mt-4">
        @if($payment->loan->status !== 'Paid')
        <a href="{{ route('payments.edit',$payment) }}" class="btn btn-ghost">Edit</a>
        @else
        <span class="btn btn-ghost" style="opacity:.4;cursor:not-allowed;pointer-events:none">Edit</span>
        @endif
        <form method="POST" action="{{ route('payments.destroy',$payment) }}" id="del-pay-{{ $payment->id }}">
            @csrf @method('DELETE')
            <button type="button" class="btn btn-danger"
                    onclick="openDM('del-pay-{{ $payment->id }}','Clear Payment?','Installment #{{ $payment->installment_number }} will be reset to unpaid and the payment removed.','Clear')">Delete</button>
        </form>
        <a href="{{ route('payments.index') }}" class="btn btn-ghost">Back</a>
    </div>
</div>
@endsection
