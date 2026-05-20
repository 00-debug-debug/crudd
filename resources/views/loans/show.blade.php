@extends('layouts.app')

@section('title', 'Loan #' . $loan->id)

@section('topbar-actions')
    @if($loan->status !== 'Paid')
    <a href="{{ route('loans.edit', $loan) }}" class="btn btn-ghost">Edit</a>
    @else
    <span class="btn btn-ghost" style="opacity:.4;cursor:not-allowed;pointer-events:none">Edit</span>
    @endif
    @if(in_array($loan->status,['Approved','Overdue']))
    <a href="{{ route('payments.create', ['loan_id'=>$loan->id]) }}" class="btn btn-ghost">+ Record Payment</a>
    <a href="{{ route('payments.create', ['loan_id'=>$loan->id,'payall'=>1]) }}" class="btn btn-primary">⚡ Pay Full Balance</a>
    @endif
@endsection

@section('content')
<div class="breadcrumb">
    <a href="{{ route('loans.index') }}">Loans</a> <span>›</span> <span>Loan #{{ $loan->id }}</span>
</div>

@php
    $c=['Pending'=>'badge-yellow','Approved'=>'badge-blue','Paid'=>'badge-green','Overdue'=>'badge-red'];
    $paid = $loan->total_paid;
    $rem  = $loan->remaining_balance;
    $pct  = $loan->total_payable > 0 ? min(100,($paid/$loan->total_payable)*100) : 0;
@endphp

<div class="two-col" style="margin-bottom:16px">
    {{-- Loan Info --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Loan Details</div>
            <span class="badge {{ $c[$loan->status]??'badge-gray' }}">{{ $loan->status }}</span>
        </div>
        <div class="detail-grid">
            <div class="detail-item">
                <label>Borrower</label>
                <div class="value"><a href="{{ route('borrowers.show',$loan->borrower) }}" style="color:#f5c5a0;text-decoration:none">{{ $loan->borrower->name }}</a></div>
            </div>
            <div class="detail-item"><label>Loan Type</label><div class="value">{{ $loan->loanType->name }}</div></div>
            <div class="detail-item"><label>Loan Amount</label><div class="value" style="font-size:20px">₱{{ number_format($loan->amount,2) }}</div></div>
            <div class="detail-item"><label>Interest Rate</label><div class="value">{{ $loan->interest_rate }}%</div></div>
            <div class="detail-item"><label>Penalty Rate</label><div class="value">{{ $loan->penalty_rate }}%</div></div>
            <div class="detail-item"><label>Term</label><div class="value">{{ $loan->term }} {{ $loan->term_unit }}</div></div>
            <div class="detail-item"><label>Total Payable</label><div class="value" style="font-size:20px;color:#f5c5a0">₱{{ number_format($loan->total_payable,2) }}</div></div>
            <div class="detail-item"><label>Date Released</label><div class="value" style="font-size:13px">{{ $loan->date_released->format('M d, Y') }}</div></div>
            <div class="detail-item">
                <label>Due Date</label>
                <div class="value" style="font-size:13px;color:{{ $loan->status==='Overdue' ? 'var(--red)' : 'inherit' }}">{{ $loan->due_date->format('M d, Y') }}</div>
            </div>
        </div>
        @if($loan->notes)
        <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border)">
            <div style="font-size:10.5px;color:var(--text-3);text-transform:uppercase;letter-spacing:.6px;margin-bottom:4px">Notes</div>
            <div style="font-size:13px;color:var(--text-2)">{{ $loan->notes }}</div>
        </div>
        @endif
    </div>

    {{-- Payment Summary --}}
    <div class="card">
        <div class="card-header"><div class="card-title">Payment Summary</div></div>

        <div style="margin-bottom:18px">
            <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                <span style="font-size:12px;color:var(--text-3)">Repayment Progress</span>
                <span style="font-size:12px;font-weight:600;color:var(--green)">{{ number_format($pct,1) }}%</span>
            </div>
            <div class="progress-bar"><div class="progress-fill" style="width:{{ $pct }}%"></div></div>
        </div>

        <div class="detail-grid">
            <div class="detail-item"><label>Total Payable</label><div class="value">₱{{ number_format($loan->total_payable,2) }}</div></div>
            <div class="detail-item"><label>Total Paid</label><div class="value" style="color:var(--green)">₱{{ number_format($paid,2) }}</div></div>
            <div class="detail-item" style="grid-column:1/-1">
                <label>Remaining Balance</label>
                <div class="value" style="font-size:26px;font-weight:800;color:{{ $rem>0 ? 'var(--red)' : 'var(--green)' }}">
                    ₱{{ number_format($rem,2) }}
                </div>
            </div>
        </div>

        @if(in_array($loan->status,['Approved','Overdue']))
        <div style="margin-top:18px;display:flex;gap:8px">
            <a href="{{ route('payments.create',['loan_id'=>$loan->id]) }}" class="btn btn-ghost" style="flex:1;justify-content:center">
                + Record Payment
            </a>
            <a href="{{ route('payments.create',['loan_id'=>$loan->id,'payall'=>1]) }}" class="btn btn-primary" style="flex:1;justify-content:center">
                ⚡ Pay Full Balance
            </a>
        </div>
        @endif
    </div>
</div>

{{-- Payment Schedule --}}
@php
    $scheduleColors = [
        'Pending' => 'badge-gray',
        'Partial' => 'badge-yellow',
        'Paid'    => 'badge-green',
        'Overdue' => 'badge-red',
    ];
@endphp

<div class="card">
    <div class="card-header">
        <div class="card-title">Payment Schedule</div>
        <div style="display:flex;align-items:center;gap:8px">
            <span style="font-size:12px;color:var(--text-3)">{{ $paidCount }} / {{ $schedule->count() }} paid</span>
            @if(in_array($loan->status,['Approved','Overdue']))
            <a href="{{ route('payments.create',['loan_id'=>$loan->id]) }}" class="btn btn-primary btn-sm">+ Record Payment</a>
            @endif
        </div>
    </div>

    @if($schedule->isEmpty())
        <div class="empty-state">
            <div class="ei">◎</div>
            No payment schedule yet.
            @if(in_array($loan->status,['Approved','Overdue']))
            <div style="margin-top:10px">
                <form method="POST" action="{{ route('loans.update',$loan) }}">
                    @csrf @method('PUT')
                    @foreach(['borrower_id','loan_type_id','amount','interest_rate','penalty_rate','term','term_unit','date_released','due_date','status','notes'] as $f)
                        <input type="hidden" name="{{ $f }}" value="{{ $loan->$f instanceof \Carbon\Carbon ? $loan->$f->format('Y-m-d') : $loan->$f }}">
                    @endforeach
                    <button type="submit" class="btn btn-ghost btn-sm">Generate Schedule</button>
                </form>
            </div>
            @endif
        </div>
    @else
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Due Date</th>
                    <th>Amount Due</th>
                    <th>Penalty</th>
                    <th>Total Due</th>
                    <th>Amount Paid</th>
                    <th>Payment Date</th>
                    <th>Balance After</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($schedule as $p)
                @php
                    $isOverdue = $p->status === 'Overdue';
                    $isPending = $p->status === 'Pending';
                    $isPaid    = $p->status === 'Paid';
                @endphp
                <tr style="{{ $isOverdue ? 'background:rgba(224,92,92,0.04)' : '' }}">
                    <td style="font-weight:700;color:var(--text-2)">{{ $p->installment_number }}</td>
                    <td style="font-size:13px;{{ $isOverdue ? 'color:var(--red);font-weight:600' : '' }}">
                        {{ $p->due_date ? $p->due_date->format('M d, Y') : '—' }}
                        @if($isOverdue)
                        <div style="font-size:10.5px;color:var(--red)">{{ $p->due_date->diffForHumans() }}</div>
                        @endif
                    </td>
                    <td style="font-weight:600">₱{{ number_format($p->amount_due,2) }}</td>
                    <td style="color:{{ $p->penalty > 0 ? 'var(--red)' : 'var(--text-3)' }}">
                        {{ $p->penalty > 0 ? '₱'.number_format($p->penalty,2) : '—' }}
                    </td>
                    <td style="font-weight:700;color:{{ $p->penalty > 0 ? '#f5c5a0' : 'var(--text-1)' }}">
                        ₱{{ number_format($p->amount_due + $p->penalty, 2) }}
                    </td>
                    <td style="font-weight:700;color:{{ $p->amount_paid > 0 ? 'var(--green)' : 'var(--text-3)' }}">
                        {{ $p->amount_paid > 0 ? '₱'.number_format($p->amount_paid,2) : '—' }}
                    </td>
                    <td style="font-size:12px;color:var(--text-2)">
                        {{ $p->payment_date ? $p->payment_date->format('M d, Y') : '—' }}
                    </td>
                    <td style="font-size:13px">
                        {{ $p->remaining_balance !== null ? '₱'.number_format($p->remaining_balance,2) : '—' }}
                    </td>
                    <td>
                        <span class="badge {{ $scheduleColors[$p->status] ?? 'badge-gray' }}">{{ $p->status }}</span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            @if(!$isPaid && in_array($loan->status,['Approved','Overdue']))
                            <a href="{{ route('payments.create',['loan_id'=>$loan->id,'installment_id'=>$p->id]) }}"
                               class="btn btn-primary btn-sm">Pay</a>
                            @endif
                            @if($p->payment_date)
                            @if($loan->status !== 'Paid')
                            <a href="{{ route('payments.edit',$p) }}" class="btn btn-ghost btn-sm">Edit</a>
                            @else
                            <span class="btn btn-ghost btn-sm" style="opacity:.4;cursor:not-allowed;pointer-events:none">Edit</span>
                            @endif
                            <form method="POST" action="{{ route('payments.destroy',$p) }}" id="del-inst-{{ $p->id }}">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm"
                                        onclick="openDM('del-inst-{{ $p->id }}','Clear Payment?','Installment #{{ $p->installment_number }} will be reset to unpaid and the payment removed.','Clear')">Clear</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
    <div class="pagination">{{ $schedule->appends(request()->query())->links() }}</div>
</div>
@endsection
