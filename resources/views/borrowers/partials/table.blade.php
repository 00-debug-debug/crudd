@if($borrowers->isEmpty())
    <div class="empty-state"><div class="ei">◉</div>No borrowers found.</div>
@else
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>#</th><th>Name</th><th>Phone</th><th>Email</th><th>Loans</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($borrowers as $b)
            <tr>
                <td style="color:var(--text-3);font-size:12px">{{ $b->id }}</td>
                <td>
                    <a href="{{ route('borrowers.show', $b) }}" style="color:var(--text-1);font-weight:600;text-decoration:none">
                        {{ $b->name }}
                    </a>
                    <div style="font-size:11px;color:var(--text-3)">{{ Str::limit($b->address, 36) }}</div>
                </td>
                <td style="color:var(--text-2)">{{ $b->phone }}</td>
                <td style="color:var(--text-2)">{{ $b->email ?? '—' }}</td>
                <td><span class="badge badge-blue">{{ $b->loans_count }}</span></td>
                <td>
                    <span class="badge {{ $b->status === 'Active' ? 'badge-green' : 'badge-red' }}">{{ $b->status }}</span>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('borrowers.show', $b) }}"    class="btn btn-ghost btn-sm">View</a>
                        <a href="{{ route('borrowers.edit', $b) }}"    class="btn btn-ghost btn-sm">Edit</a>
                        <form method="POST" action="{{ route('borrowers.destroy', $b) }}" id="del-b-{{ $b->id }}">
                            @csrf @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm"
                                    onclick="openDM('del-b-{{ $b->id }}','Delete Borrower?','{{ addslashes($b->name) }} and all their records will be permanently removed.')">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<div class="pagination">{{ $borrowers->appends(request()->query())->links() }}</div>
