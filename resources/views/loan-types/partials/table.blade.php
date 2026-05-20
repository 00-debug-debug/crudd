@if($loanTypes->isEmpty())
    <div class="empty-state"><div class="ei">◧</div>No loan types found.</div>
@else
<div class="table-wrap">
    <table>
        <thead>
            <tr><th>#</th><th>Name</th><th>Description</th><th>Default Rate</th><th>Max Term</th><th>Loans</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($loanTypes as $lt)
            <tr>
                <td style="color:var(--text-3);font-size:12px">{{ $lt->id }}</td>
                <td style="font-weight:600">{{ $lt->name }}</td>
                <td style="font-size:12px;color:var(--text-2)">{{ Str::limit($lt->description, 48) ?? '—' }}</td>
                <td><span class="badge badge-purple">{{ $lt->default_interest_rate }}%</span></td>
                <td style="color:var(--text-2);font-size:13px;text-align:center">{{ $lt->max_term_days }}d</td>
                <td><span class="badge badge-blue">{{ $lt->loans_count }}</span></td>
                <td>
                    <span class="badge {{ $lt->is_active ? 'badge-green' : 'badge-gray' }}">
                        {{ $lt->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('loan-types.edit', $lt) }}" class="btn btn-ghost btn-sm">Edit</a>
                        <form method="POST" action="{{ route('loan-types.destroy', $lt) }}" id="del-lt-{{ $lt->id }}">
                            @csrf @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm"
                                    onclick="openDM('del-lt-{{ $lt->id }}','Delete Loan Type?','{{ addslashes($lt->name) }} will be permanently removed.')">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<div class="pagination">{{ $loanTypes->appends(request()->query())->links() }}</div>
