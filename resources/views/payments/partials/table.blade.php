@if($payments->isEmpty())
    <div class="empty-state"><div class="ei">◎</div>No payment records found.</div>
@else
@php
    $sc = ['Pending'=>'badge-gray','Partial'=>'badge-yellow','Paid'=>'badge-green','Overdue'=>'badge-red'];
@endphp
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Borrower</th>
                <th>Loan #</th>
                <th>Installment</th>
                <th>Due Date</th>
                <th>Amount Due</th>
                <th>Amount Paid</th>
                <th>Payment Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $p)
            <tr>
                <td>
                    <a href="{{ route('borrowers.show', $p->loan->borrower) }}" style="color:var(--text-1);font-weight:600;text-decoration:none">
                        {{ $p->loan->borrower->name }}
                    </a>
                </td>
                <td>
                    <a href="{{ route('loans.show', $p->loan) }}" style="color:#f5c5a0;text-decoration:none">#{{ $p->loan_id }}</a>
                </td>
                <td style="font-weight:600;color:var(--text-2)">#{{ $p->installment_number }}</td>
                <td style="font-size:12px;color:{{ $p->status==='Overdue' ? 'var(--red)' : 'var(--text-2)' }}">
                    {{ $p->due_date ? $p->due_date->format('M d, Y') : '—' }}
                </td>
                <td style="font-weight:600">₱{{ number_format($p->amount_due, 2) }}</td>
                <td style="font-weight:700;color:{{ $p->amount_paid > 0 ? 'var(--green)' : 'var(--text-3)' }}">
                    {{ $p->amount_paid > 0 ? '₱'.number_format($p->amount_paid, 2) : '—' }}
                </td>
                <td style="font-size:12px;color:var(--text-2)">
                    {{ $p->payment_date ? $p->payment_date->format('M d, Y') : '—' }}
                </td>
                <td>
                    <span class="badge {{ $sc[$p->status] ?? 'badge-gray' }}">{{ $p->status }}</span>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('payments.show', $p) }}"  class="btn btn-ghost btn-sm">View</a>
                        @if($p->payment_date)
                        @if($p->loan->status !== 'Paid')
                        <a href="{{ route('payments.edit', $p) }}" class="btn btn-ghost btn-sm">Edit</a>
                        @else
                        <span class="btn btn-ghost btn-sm" style="opacity:.4;cursor:not-allowed;pointer-events:none">Edit</span>
                        @endif
                        <form method="POST" action="{{ route('payments.destroy', $p) }}" id="del-p-{{ $p->id }}">
                            @csrf @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm"
                                    onclick="openDM('del-p-{{ $p->id }}','Clear Payment?','Installment #{{ $p->installment_number }} will be reset to unpaid and the payment removed.','Clear')">Clear</button>
                        </form>
                        @elseif(in_array($p->status, ['Pending','Overdue']))
                        <a href="{{ route('payments.create', ['loan_id'=>$p->loan_id,'installment_id'=>$p->id]) }}"
                           class="btn btn-primary btn-sm">Pay</a>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<div class="pagination">{{ $payments->appends(request()->query())->links() }}</div>
