@extends('layouts.app')

@section('title', 'New Loan')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('loans.index') }}">Loans</a> <span>›</span> <span>New Loan</span>
</div>

<div class="card" style="max-width:740px">
    <div class="card-header">
        <div class="card-title">Create Loan Record</div>
    </div>

    <form method="POST" action="{{ route('loans.store') }}">
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label>Borrower *</label>
                <select name="borrower_id" required>
                    <option value="">— Select Borrower —</option>
                    @foreach($borrowers as $b)
                    <option value="{{ $b->id }}" {{ old('borrower_id',request('borrower_id'))==$b->id ? 'selected':'' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
                @error('borrower_id')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Loan Type *</label>
                <select id="loanType" name="loan_type_id" required>
                    <option value="">— Select Type —</option>
                    @foreach($loanTypes as $lt)
                    <option value="{{ $lt->id }}" data-rate="{{ $lt->default_interest_rate }}" {{ old('loan_type_id')==$lt->id ? 'selected':'' }}>
                        {{ $lt->name }} ({{ $lt->default_interest_rate }}%)
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Loan Amount (₱) *</label>
                <input type="number" id="amount" name="amount" value="{{ old('amount') }}" placeholder="0.00" min="1" step="0.01" required>
                @error('amount')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Interest Rate (%) *</label>
                <input type="number" id="rate" name="interest_rate" value="{{ old('interest_rate') }}" placeholder="5.00" min="0" max="100" step="0.01" required>
            </div>

            <div class="form-group">
                <label>Penalty Rate (%)</label>
                <input type="number" name="penalty_rate" value="{{ old('penalty_rate', 0) }}" placeholder="0.00" min="0" max="100" step="0.01">
                <div style="font-size:11px;color:var(--text-3);margin-top:3px">% of installment amount charged when overdue</div>
            </div>

            <div class="form-group">
                <label>Term *</label>
                <input type="number" id="term" name="term" value="{{ old('term') }}" placeholder="3" min="1" required>
            </div>

            <div class="form-group">
                <label>Term Unit *</label>
                <select id="unit" name="term_unit" required>
                    <option value="months" {{ old('term_unit','months')=='months' ? 'selected':'' }}>Months</option>
                    <option value="weeks"  {{ old('term_unit')=='weeks'           ? 'selected':'' }}>Weeks</option>
                    <option value="days"   {{ old('term_unit')=='days'            ? 'selected':'' }}>Days</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date Released *</label>
                <input type="date" id="released" name="date_released" value="{{ old('date_released', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label>Due Date *</label>
                <input type="date" id="due" name="due_date" value="{{ old('due_date') }}" required>
                @error('due_date')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Status *</label>
                <select name="status" required>
                    <option value="Pending"  {{ old('status','Pending')=='Pending'  ? 'selected':'' }}>Pending</option>
                    <option value="Approved" {{ old('status')=='Approved'           ? 'selected':'' }}>Approved</option>
                </select>
            </div>

            <div class="form-group">
                <label>Total Payable (auto)</label>
                <div id="preview" style="padding:10px 14px;background:var(--bg-input);border:1px solid var(--border-md);border-radius:9px;font-size:20px;font-weight:700;background:linear-gradient(90deg,rgba(245,197,160,0.08),rgba(217,107,149,0.08));border-color:rgba(245,197,160,0.2);color:#f5c5a0">
                    ₱0.00
                </div>
            </div>

            <div class="form-group form-full">
                <label>Notes</label>
                <textarea name="notes" placeholder="Optional…">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="gap-10 mt-4">
            <button type="submit" class="btn btn-primary">Create Loan</button>
            <a href="{{ route('loans.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<script>
const amt  = document.getElementById('amount');
const rate = document.getElementById('rate');
const prev = document.getElementById('preview');
const type = document.getElementById('loanType');
const term = document.getElementById('term');
const unit = document.getElementById('unit');
const rel  = document.getElementById('released');
const due  = document.getElementById('due');

function calcTotal() {
    const a = parseFloat(amt.value)||0, r = parseFloat(rate.value)||0;
    prev.textContent = '₱' + (a + a*r/100).toLocaleString('en-PH',{minimumFractionDigits:2});
}

function calcDue() {
    if (!rel.value || !term.value) return;
    const d = new Date(rel.value);
    const t = parseInt(term.value)||0;
    if (unit.value === 'months')     d.setMonth(d.getMonth()+t);
    else if (unit.value === 'weeks') d.setDate(d.getDate()+(t*7));
    else                             d.setDate(d.getDate()+t);
    due.value = d.toISOString().split('T')[0];
}

type.addEventListener('change', function(){
    const r = this.options[this.selectedIndex]?.dataset.rate;
    if (r) { rate.value = r; calcTotal(); }
});

[amt, rate].forEach(e => e.addEventListener('input', calcTotal));
[term, unit, rel].forEach(e => e.addEventListener('change', calcDue));
calcTotal();
</script>
@endsection
