@if($loans->isEmpty())
    <div class="empty-state"><div class="ei">◈</div>No loan records found.</div>
@else
<div class="table-wrap">
    <table>
        <thead>
            <tr><th>#</th><th>Borrower</th><th>Type</th><th>Amount</th><th>Payable</th><th>Released</th><th>Due Date</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($loans as $loan)
            @php $c=['Pending'=>'badge-yellow','Approved'=>'badge-blue','Paid'=>'badge-green','Overdue'=>'badge-red']; @endphp
            <tr>
                <td style="color:var(--text-3);font-size:12px">{{ $loan->id }}</td>
                <td>
                    <a href="{{ route('borrowers.show', $loan->borrower) }}" style="color:var(--text-1);font-weight:600;text-decoration:none">
                        {{ $loan->borrower->name }}
                    </a>
                </td>
                <td style="font-size:12px;color:var(--text-2)">{{ $loan->loanType->name }}</td>
                <td style="font-weight:600">₱{{ number_format($loan->amount, 2) }}</td>
                <td style="color:#f5c5a0;font-weight:600">₱{{ number_format($loan->total_payable, 2) }}</td>
                <td style="font-size:12px;color:var(--text-3)">{{ $loan->date_released->format('M d, Y') }}</td>
                <td style="font-size:12px;color:{{ $loan->status === 'Overdue' ? 'var(--red)' : 'var(--text-3)' }}">
                    {{ $loan->due_date->format('M d, Y') }}
                </td>
                <td><span class="badge {{ $c[$loan->status] ?? 'badge-gray' }}">{{ $loan->status }}</span></td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('loans.show', $loan) }}"    class="btn btn-ghost btn-sm">View</a>
                        @if($loan->status !== 'Paid')
                        <a href="{{ route('loans.edit', $loan) }}" class="btn btn-ghost btn-sm">Edit</a>
                        @else
                        <span class="btn btn-ghost btn-sm" style="opacity:.4;cursor:not-allowed;pointer-events:none">Edit</span>
                        @endif
                        @if(in_array($loan->status, ['Approved','Overdue']))
                        <a href="{{ route('payments.create', ['loan_id'=>$loan->id]) }}" class="btn btn-success btn-sm">Pay</a>
                        @endif
                        <form method="POST" action="{{ route('loans.destroy', $loan) }}" id="del-l-{{ $loan->id }}">
                            @csrf @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm"
                                    onclick="openDM('del-l-{{ $loan->id }}','Delete Loan?','Loan #{{ $loan->id }} and its payment schedule will be permanently removed.')">Del</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<div class="pagination">{{ $loans->appends(request()->query())->links() }}</div>
