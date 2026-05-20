@extends('layouts.app')

@section('title', 'Record Payment')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('payments.index') }}">Payments</a> <span>›</span> <span>Record Payment</span>
</div>

<div class="card" style="max-width:820px">
    <div class="card-header"><div class="card-title">Record Installment Payment</div></div>

    {{-- Loan selector --}}
    <div class="form-group" style="margin-bottom:20px">
        <label>Select Loan *</label>
        <select id="loanSel">
            <option value="">— Select Active Loan —</option>
            @foreach($loans as $l)
            <option value="{{ $l->id }}" {{ $selectedLoan?->id == $l->id ? 'selected' : '' }}>
                Loan #{{ $l->id }} — {{ $l->borrower->name }} [{{ $l->status }}]
            </option>
            @endforeach
        </select>
        @error('installment_id')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    {{-- Installment table --}}
    <div id="scheduleWrap" style="display:none;margin-bottom:4px">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px">
            <label style="margin:0">Select Installment</label>
            <button type="button" id="payAllBtn" onclick="selectAllInstallments()"
                    class="btn btn-primary btn-sm" style="display:none">
                ⚡ Pay Full Balance
            </button>
        </div>
        <div id="scheduleTable"></div>
    </div>

    {{-- Bulk pay form (separate from single-pay form — no nesting) --}}
    <form method="POST" action="{{ route('payments.bulk') }}" id="bulkPayForm">
        @csrf
        <div id="bulkIds"></div>
        <div id="bulkPanel" style="display:none;margin-top:14px;padding:18px;background:rgba(245,197,160,0.06);border:1px solid rgba(245,197,160,0.2);border-radius:12px;margin-bottom:4px">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
                <div>
                    <div style="font-size:14px;font-weight:700;color:var(--text-1)" id="bulkSummaryText">0 selected</div>
                    <div style="font-size:12px;color:var(--text-3);margin-top:3px">Each installment will be paid in full</div>
                </div>
                <button type="button" onclick="clearSelection()"
                        style="font-size:12px;color:var(--text-3);background:none;border:none;cursor:pointer;text-decoration:underline;padding:4px 6px">
                    Clear selection
                </button>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px">
                <div class="form-group">
                    <label>Payment Date *</label>
                    <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label>Notes</label>
                    <textarea name="notes" placeholder="Optional…" style="min-height:42px"></textarea>
                </div>
            </div>
            <button type="submit" id="bulkSubmitBtn" class="btn btn-primary" style="width:100%;justify-content:center">
                Pay Selected
            </button>
        </div>
    </form>

    {{-- Single installment pay form --}}
    <form method="POST" action="{{ route('payments.store') }}" id="payForm">
        @csrf
        <input type="hidden" name="installment_id" id="installmentId">

        <div id="payFields" style="display:none;margin-top:14px">
            <div id="installmentInfo"
                 style="background:linear-gradient(90deg,rgba(245,197,160,0.05),rgba(217,107,149,0.05));border:1px solid rgba(245,197,160,0.15);border-radius:9px;padding:14px 16px;margin-bottom:16px;display:grid;grid-template-columns:repeat(4,1fr);gap:12px">
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Amount to Pay (₱) *</label>
                    <input type="number" id="amtPay" name="amount_paid" value="{{ old('amount_paid') }}"
                           placeholder="0.00" min="0.01" step="0.01" required>
                    @error('amount_paid')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Payment Date *</label>
                    <input type="date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required>
                </div>
                <div class="form-group">
                    <label>Penalty (₱)</label>
                    <input type="number" id="penaltyInput" name="penalty" value="{{ old('penalty', 0) }}"
                           min="0" step="0.01" placeholder="0.00">
                    <div style="font-size:11px;color:var(--text-3);margin-top:3px">Leave 0 to waive</div>
                </div>
                <div class="form-group">
                    <label>Notes</label>
                    <textarea name="notes" placeholder="Optional…">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="gap-10 mt-4" id="submitRow" style="display:none">
            <button type="submit" class="btn btn-primary">Record Payment</button>
            <a href="{{ route('payments.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
        <div class="gap-10 mt-4" id="cancelRow">
            <a href="{{ route('payments.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<script>
const loanSel      = document.getElementById('loanSel');
const scheduleWrap = document.getElementById('scheduleWrap');
const scheduleTable= document.getElementById('scheduleTable');
const payFields    = document.getElementById('payFields');
const installInfo  = document.getElementById('installmentInfo');
const installId    = document.getElementById('installmentId');
const amtPay       = document.getElementById('amtPay');
const penaltyInput = document.getElementById('penaltyInput');
const submitRow    = document.getElementById('submitRow');
const cancelRow    = document.getElementById('cancelRow');
const bulkPanel    = document.getElementById('bulkPanel');
const bulkIds      = document.getElementById('bulkIds');
const payAllBtn    = document.getElementById('payAllBtn');

const statusColor  = { Pending:'#a0b4c8', Partial:'#f0c040', Overdue:'#e05c5c' };

let allInstallments = [];
let selectedIds     = new Set();

function fmt(n) {
    return '₱' + parseFloat(n).toLocaleString('en-PH', { minimumFractionDigits:2 });
}

function fmtDate(str) {
    if (!str) return '—';
    const d = new Date(str);
    return d.toLocaleDateString('en-PH', { month:'short', day:'numeric', year:'numeric' });
}

// ── Single installment pay ──────────────────────────────────
function selectInstallment(inst) {
    clearSelection(false);

    installId.value = inst.id;
    const penalty   = parseFloat(inst.penalty) || 0;
    const amountDue = parseFloat(inst.amount_due);
    const totalDue  = amountDue + penalty;

    installInfo.innerHTML = `
        <div>
            <div style="font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.6px">Installment</div>
            <div style="font-size:15px;font-weight:700">#${inst.installment_number}</div>
        </div>
        <div>
            <div style="font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.6px">Due Date</div>
            <div style="font-size:14px;font-weight:600">${fmtDate(inst.due_date)}</div>
        </div>
        <div>
            <div style="font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.6px">Amount Due</div>
            <div style="font-size:14px;font-weight:700;color:#f5c5a0">${fmt(amountDue)}</div>
        </div>
        <div>
            <div style="font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.6px">Status</div>
            <div style="font-size:14px;font-weight:600;color:${statusColor[inst.status]||'#aaa'}">${inst.status}</div>
        </div>`;

    penaltyInput.value      = penalty > 0 ? penalty : 0;
    amtPay.max              = totalDue;
    amtPay.value            = totalDue.toFixed(2);
    payFields.style.display = 'block';
    submitRow.style.display = '';
    cancelRow.style.display = 'none';
}

// ── Bulk / multi-select ─────────────────────────────────────
function onCbChange(cb, inst) {
    if (cb.checked) {
        selectedIds.add(inst.id);
        payFields.style.display = 'none';
        submitRow.style.display = 'none';
        cancelRow.style.display = '';
        installId.value         = '';
    } else {
        selectedIds.delete(inst.id);
    }
    syncSelectAll();
    updateBulkPanel();
}

function onSelectAllCb(cb) {
    cb.checked ? selectAllInstallments() : clearSelection();
}

function selectAllInstallments() {
    allInstallments.forEach(i => selectedIds.add(i.id));
    document.querySelectorAll('.inst-cb').forEach(c => c.checked = true);
    const allCb = document.getElementById('allCb');
    if (allCb) { allCb.checked = true; allCb.indeterminate = false; }

    payFields.style.display = 'none';
    submitRow.style.display = 'none';
    cancelRow.style.display = '';
    installId.value         = '';
    updateBulkPanel();
}

function clearSelection(updatePanel = true) {
    selectedIds.clear();
    document.querySelectorAll('.inst-cb').forEach(c => c.checked = false);
    const allCb = document.getElementById('allCb');
    if (allCb) { allCb.checked = false; allCb.indeterminate = false; }
    if (updatePanel) updateBulkPanel();
}

function syncSelectAll() {
    const allCb = document.getElementById('allCb');
    if (!allCb) return;
    const total           = allInstallments.length;
    allCb.checked         = selectedIds.size === total && total > 0;
    allCb.indeterminate   = selectedIds.size > 0 && selectedIds.size < total;
}

function updateBulkPanel() {
    const count = selectedIds.size;
    if (count === 0) { bulkPanel.style.display = 'none'; return; }

    const selected = allInstallments.filter(i => selectedIds.has(i.id));
    const total    = selected.reduce((s, i) => s + parseFloat(i.amount_due) + (parseFloat(i.penalty) || 0), 0);

    document.getElementById('bulkSummaryText').textContent =
        `${count} installment${count > 1 ? 's' : ''} selected  —  ${fmt(total)} total`;
    document.getElementById('bulkSubmitBtn').textContent =
        `Pay ${count} Installment${count > 1 ? 's' : ''} in Full  —  ${fmt(total)}`;

    bulkIds.innerHTML = '';
    selectedIds.forEach(id => {
        const inp = document.createElement('input');
        inp.type  = 'hidden';
        inp.name  = 'installment_ids[]';
        inp.value = id;
        bulkIds.appendChild(inp);
    });

    bulkPanel.style.display = 'block';
}

// ── Load installments via AJAX ──────────────────────────────
function loadInstallments(loanId) {
    scheduleWrap.style.display = 'none';
    payFields.style.display    = 'none';
    submitRow.style.display    = 'none';
    cancelRow.style.display    = '';
    installId.value            = '';
    clearSelection(true);
    allInstallments            = [];
    payAllBtn.style.display    = 'none';

    if (!loanId) return;

    fetch(`/payments/installments/${loanId}`)
        .then(r => r.json())
        .then(data => {
            allInstallments = data;

            if (!data.length) {
                scheduleTable.innerHTML    = '<div style="font-size:13px;color:var(--text-3);padding:10px 0">No pending installments for this loan.</div>';
                scheduleWrap.style.display = 'block';
                return;
            }

            payAllBtn.style.display = '';

            let html = '<div style="border:1px solid var(--border);border-radius:var(--radius);overflow:hidden">';
            html += `<table style="width:100%;border-collapse:collapse">
                <thead>
                    <tr style="background:rgba(255,255,255,0.025)">
                        <th style="padding:9px 12px;border-bottom:1px solid var(--border);width:36px">
                            <input type="checkbox" id="allCb" onchange="onSelectAllCb(this)"
                                   style="width:15px;height:15px;cursor:pointer;accent-color:#d96b95">
                        </th>
                        <th style="padding:9px 12px;text-align:left;font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.7px;border-bottom:1px solid var(--border)">#</th>
                        <th style="padding:9px 12px;text-align:left;font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.7px;border-bottom:1px solid var(--border)">Due Date</th>
                        <th style="padding:9px 12px;text-align:left;font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.7px;border-bottom:1px solid var(--border)">Amount Due</th>
                        <th style="padding:9px 12px;text-align:left;font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.7px;border-bottom:1px solid var(--border)">Penalty</th>
                        <th style="padding:9px 12px;text-align:left;font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.7px;border-bottom:1px solid var(--border)">Total Due</th>
                        <th style="padding:9px 12px;text-align:left;font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.7px;border-bottom:1px solid var(--border)">Paid</th>
                        <th style="padding:9px 12px;text-align:left;font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.7px;border-bottom:1px solid var(--border)">Status</th>
                        <th style="padding:9px 12px;border-bottom:1px solid var(--border)"></th>
                    </tr>
                </thead><tbody>`;

            data.forEach(inst => {
                const rowBg  = inst.status === 'Overdue' ? 'rgba(224,92,92,0.04)' : '';
                const sc     = statusColor[inst.status] || '#aaa';
                const pen    = parseFloat(inst.penalty) || 0;
                const total  = parseFloat(inst.amount_due) + pen;
                html += `<tr style="border-bottom:1px solid var(--border);background:${rowBg}" id="irow-${inst.id}">
                    <td style="padding:11px 12px">
                        <input type="checkbox" class="inst-cb" id="cb-${inst.id}"
                               onchange='onCbChange(this,${JSON.stringify(inst)})'
                               style="width:15px;height:15px;cursor:pointer;accent-color:#d96b95">
                    </td>
                    <td style="padding:11px 12px;font-weight:700;color:var(--text-2)">${inst.installment_number}</td>
                    <td style="padding:11px 12px;font-size:13px;color:${inst.status==='Overdue'?'var(--red)':'var(--text-1)'};font-weight:${inst.status==='Overdue'?600:400}">${fmtDate(inst.due_date)}</td>
                    <td style="padding:11px 12px;font-weight:600">${fmt(inst.amount_due)}</td>
                    <td style="padding:11px 12px;font-weight:600;color:${pen>0?'var(--red)':'var(--text-3)'}">${pen>0?fmt(pen):'—'}</td>
                    <td style="padding:11px 12px;font-weight:700;color:${pen>0?'#f5c5a0':'var(--text-1)'}">${fmt(total)}</td>
                    <td style="padding:11px 12px;color:${parseFloat(inst.amount_paid)>0?'var(--green)':'var(--text-3)'}">${parseFloat(inst.amount_paid)>0?fmt(inst.amount_paid):'—'}</td>
                    <td style="padding:11px 12px"><span style="font-size:11px;font-weight:600;color:${sc}">${inst.status}</span></td>
                    <td style="padding:11px 12px;text-align:right">
                        <button type="button" onclick='selectInstallment(${JSON.stringify(inst)})'
                                style="padding:5px 14px;border-radius:6px;background:var(--grad);color:#fff;border:none;font-size:12px;font-weight:600;cursor:pointer">
                            Pay
                        </button>
                    </td>
                </tr>`;
            });

            html += '</tbody></table></div>';
            scheduleTable.innerHTML    = html;
            scheduleWrap.style.display = 'block';

            // Auto-select first overdue, then first pending
            const first = data.find(i => i.status === 'Overdue') || data[0];
            if (first) selectInstallment(first);
        });
}

loanSel.addEventListener('change', () => loadInstallments(loanSel.value));

@if($selectedLoan)
loanSel.value = '{{ $selectedLoan->id }}';
loadInstallments('{{ $selectedLoan->id }}');
@if($selectedInstallment)
setTimeout(() => {
    const inst = @json($selectedInstallment);
    selectInstallment(inst);
}, 400);
@elseif($payAll)
setTimeout(() => selectAllInstallments(), 500);
@endif
@endif
</script>
@endsection
