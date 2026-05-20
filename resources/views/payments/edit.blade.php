@extends('layouts.app')

@section('title', 'Edit Payment')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('payments.index') }}">Payments</a> <span>›</span> <span>Edit Payment #{{ $payment->id }}</span>
</div>

<div class="card" style="max-width:580px">
    <div class="card-header"><div class="card-title">Edit Payment Record</div></div>

    <div style="background:linear-gradient(90deg,rgba(245,197,160,0.05),rgba(217,107,149,0.05));border:1px solid rgba(245,197,160,0.15);border-radius:9px;padding:14px 16px;margin-bottom:20px;display:grid;grid-template-columns:repeat(4,1fr);gap:12px">
        <div>
            <div style="font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.6px">Borrower</div>
            <div style="font-size:14px;font-weight:600">{{ $payment->loan->borrower->name }}</div>
        </div>
        <div>
            <div style="font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.6px">Loan #</div>
            <div style="font-size:14px;font-weight:600;color:#f5c5a0">{{ $payment->loan_id }}</div>
        </div>
        <div>
            <div style="font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.6px">Installment</div>
            <div style="font-size:14px;font-weight:600">#{{ $payment->installment_number }}</div>
        </div>
        <div>
            <div style="font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.6px">Amount Due</div>
            <div style="font-size:14px;font-weight:700;color:#f5c5a0">₱{{ number_format($payment->amount_due,2) }}</div>
        </div>
    </div>

    <form method="POST" action="{{ route('payments.update', $payment) }}">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label>Amount Paid (₱) *</label>
                <input type="number" name="amount_paid" value="{{ old('amount_paid', $payment->amount_paid) }}"
                       step="0.01" min="0.01" max="{{ $payment->amount_due + $payment->penalty }}" required>
                @error('amount_paid')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Payment Date *</label>
                <input type="date" name="payment_date"
                       value="{{ old('payment_date', $payment->payment_date?->format('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label>Penalty (₱)</label>
                <input type="number" name="penalty" value="{{ old('penalty', $payment->penalty) }}" step="0.01" min="0">
            </div>

            <div class="form-group form-full">
                <label>Notes</label>
                <textarea name="notes" placeholder="Optional…">{{ old('notes', $payment->notes) }}</textarea>
            </div>
        </div>

        <div class="gap-10 mt-4">
            <button type="submit" class="btn btn-primary">Update Payment</button>
            <a href="{{ route('payments.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>
@endsection
