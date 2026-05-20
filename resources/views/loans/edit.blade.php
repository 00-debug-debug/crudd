@extends('layouts.app')

@section('title', 'Edit Loan')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('loans.index') }}">Loans</a> <span>›</span> <span>Edit Loan #{{ $loan->id }}</span>
</div>

<div class="card" style="max-width:740px">
    <div class="card-header">
        <div class="card-title">Edit Loan Record</div>
    </div>

    <form method="POST" action="{{ route('loans.update', $loan) }}">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label>Borrower *</label>
                <select name="borrower_id" required>
                    @foreach($borrowers as $b)
                    <option value="{{ $b->id }}" {{ old('borrower_id',$loan->borrower_id)==$b->id ? 'selected':'' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Loan Type *</label>
                <select name="loan_type_id" required>
                    @foreach($loanTypes as $lt)
                    <option value="{{ $lt->id }}" {{ old('loan_type_id',$loan->loan_type_id)==$lt->id ? 'selected':'' }}>{{ $lt->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Amount (₱) *</label>
                <input type="number" id="amount" name="amount" value="{{ old('amount',$loan->amount) }}" step="0.01" min="1" required>
                @error('amount')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Interest Rate (%) *</label>
                <input type="number" id="rate" name="interest_rate" value="{{ old('interest_rate',$loan->interest_rate) }}" step="0.01" min="0" max="100" required>
            </div>

            <div class="form-group">
                <label>Penalty Rate (%)</label>
                <input type="number" name="penalty_rate" value="{{ old('penalty_rate',$loan->penalty_rate) }}" step="0.01" min="0" max="100">
                <div style="font-size:11px;color:var(--text-3);margin-top:3px">% of installment amount charged when overdue</div>
            </div>

            <div class="form-group">
                <label>Term *</label>
                <input type="number" name="term" value="{{ old('term',$loan->term) }}" min="1" required>
            </div>

            <div class="form-group">
                <label>Term Unit *</label>
                <select name="term_unit" required>
                    <option value="months" {{ old('term_unit',$loan->term_unit)=='months' ? 'selected':'' }}>Month/s</option>
                    <option value="weeks"  {{ old('term_unit',$loan->term_unit)=='weeks'  ? 'selected':'' }}>Week/s</option>
                    <option value="days"   {{ old('term_unit',$loan->term_unit)=='days'   ? 'selected':'' }}>Day/s</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date Released *</label>
                <input type="date" name="date_released" value="{{ old('date_released',$loan->date_released->format('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label>Due Date *</label>
                <input type="date" name="due_date" value="{{ old('due_date',$loan->due_date->format('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label>Status *</label>
                <select name="status" required>
                    @foreach(['Pending','Approved','Paid','Overdue'] as $s)
                    <option value="{{ $s }}" {{ old('status',$loan->status)==$s ? 'selected':'' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Total Payable (auto)</label>
                <div id="preview" style="padding:10px 14px;background:linear-gradient(90deg,rgba(245,197,160,0.08),rgba(217,107,149,0.08));border:1px solid rgba(245,197,160,0.2);border-radius:9px;font-size:20px;font-weight:700;color:#f5c5a0">
                    ₱{{ number_format($loan->total_payable, 2) }}
                </div>
            </div>

            <div class="form-group form-full">
                <label>Notes</label>
                <textarea name="notes">{{ old('notes',$loan->notes) }}</textarea>
            </div>
        </div>

        <div class="gap-10 mt-4">
            <button type="submit" class="btn btn-primary">Update Loan</button>
            <a href="{{ route('loans.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<script>
const amt = document.getElementById('amount'), rate = document.getElementById('rate'), prev = document.getElementById('preview');
function calc() { const a=parseFloat(amt.value)||0,r=parseFloat(rate.value)||0; prev.textContent='₱'+(a+a*r/100).toLocaleString('en-PH',{minimumFractionDigits:2}); }
[amt,rate].forEach(e=>e.addEventListener('input',calc));
</script>
@endsection
