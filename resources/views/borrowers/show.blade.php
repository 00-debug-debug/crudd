@extends('layouts.app')

@section('title', $borrower->name)

@section('topbar-actions')
    <a href="{{ route('loans.create') }}" class="btn btn-primary">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Create Loan
    </a>
@endsection

@section('content')

<div class="breadcrumb">
    <a href="{{ route('borrowers.index') }}">Borrowers</a> <span>›</span> <span>Client details</span>
</div>

@php
    $totalLoans    = $borrower->loans->count();
    $totalReleased = $borrower->loans->whereIn('status', ['Approved','Paid','Overdue'])->sum('amount');
    $outstanding   = $borrower->loans->whereIn('status', ['Approved','Overdue'])->sum(fn($l) => $l->remaining_balance);
    $statusColors  = ['Pending'=>'badge-yellow','Approved'=>'badge-blue','Paid'=>'badge-green','Overdue'=>'badge-red'];
    $statusIcons   = [
        'Pending'  => '<svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 6v6l4 2"/></svg>',
        'Approved' => '<svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>',
        'Paid'     => '<svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>',
        'Overdue'  => '<svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>',
    ];
@endphp

<style>
    /* ── Profile card ── */
    .client-layout {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 20px;
        align-items: start;
    }

    .profile-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }

    .profile-banner {
        height: 110px;
        background: var(--grad-v);
        position: relative;
    }

    .profile-body {
        padding: 0 18px 20px;
    }

    .profile-avatar {
        width: 72px; height: 72px;
        border-radius: 50%;
        background: var(--bg-surface);
        border: 4px solid var(--bg-base);
        display: flex; align-items: center; justify-content: center;
        font-size: 26px; font-weight: 800; color: #fff;
        margin-top: -36px;
        margin-bottom: 12px;
        position: relative;
        z-index: 1;
        box-shadow: 0 0 0 2px rgba(245,197,160,0.35), 0 6px 20px rgba(0,0,0,0.45);
    }

    .profile-name {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-1);
        margin-bottom: 3px;
    }

    .profile-meta {
        font-size: 12.5px;
        color: var(--text-3);
        margin-bottom: 2px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .profile-meta svg { flex-shrink: 0; }

    .profile-actions {
        display: flex;
        gap: 8px;
        margin: 14px 0 18px;
    }

    .profile-actions .act-primary {
        flex: 1;
        display: flex; align-items: center; justify-content: center; gap: 6px;
        padding: 9px 12px;
        border-radius: var(--radius-sm);
        background: var(--grad);
        color: #fff;
        font-size: 12.5px; font-weight: 600;
        text-decoration: none;
        border: none; cursor: pointer;
        font-family: 'Inter', sans-serif;
        box-shadow: 0 2px 10px rgba(217,107,149,0.3);
        transition: opacity .15s, transform .15s;
    }
    .profile-actions .act-primary:hover { opacity:.9; transform:translateY(-1px); }

    .profile-actions .act-secondary {
        flex: 1;
        display: flex; align-items: center; justify-content: center; gap: 6px;
        padding: 9px 12px;
        border-radius: var(--radius-sm);
        background: var(--bg-card2);
        border: 1px solid var(--border-md);
        color: var(--text-2);
        font-size: 12.5px; font-weight: 600;
        text-decoration: none;
        transition: background .15s, color .15s;
    }
    .profile-actions .act-secondary:hover { background: var(--bg-hover); color: var(--text-1); }

    .profile-actions .act-icon {
        width: 36px; height: 36px;
        display: flex; align-items: center; justify-content: center;
        border-radius: var(--radius-sm);
        background: var(--bg-card2);
        border: 1px solid var(--border-md);
        color: var(--text-2);
        text-decoration: none;
        transition: background .15s, color .15s;
        cursor: pointer;
        flex-shrink: 0;
    }
    .profile-actions .act-icon:hover { background: var(--bg-hover); color: var(--text-1); }

    .profile-section {
        padding-top: 16px;
        border-top: 1px solid var(--border);
        margin-top: 16px;
    }

    .profile-section-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-1);
        margin-bottom: 8px;
    }

    .profile-section-body {
        font-size: 12.5px;
        color: var(--text-2);
        line-height: 1.65;
    }

    /* ── Right panel ── */
    .loans-panel {}

    .loans-search-row {
        display: flex;
        gap: 10px;
        margin-bottom: 12px;
    }

    .loans-search-wrap {
        position: relative;
        flex: 1;
    }

    .loans-search-wrap input {
        padding-left: 36px;
    }

    .loans-search-wrap .si {
        position: absolute;
        left: 12px; top: 50%;
        transform: translateY(-50%);
        color: var(--text-3);
        pointer-events: none;
    }

    /* Stats row */
    .loans-stats {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 10px;
        margin-bottom: 14px;
    }

    .stat-chip {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 14px 16px;
    }

    .stat-chip.green {
        background: rgba(62,207,142,0.07);
        border-color: rgba(62,207,142,0.2);
    }

    .stat-chip.yellow {
        background: rgba(240,192,64,0.07);
        border-color: rgba(240,192,64,0.2);
    }

    .stat-chip-val {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-1);
        line-height: 1;
        margin-bottom: 4px;
    }

    .stat-chip.green .stat-chip-val { color: var(--green); }
    .stat-chip.yellow .stat-chip-val { color: var(--yellow); }

    .stat-chip-label {
        font-size: 11.5px;
        color: var(--text-3);
    }

    /* Loans table card */
    .loans-table-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }

    .lt-table { width: 100%; border-collapse: collapse; }

    .lt-table thead th {
        background: rgba(255,255,255,0.025);
        color: var(--text-3);
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .8px;
        text-transform: uppercase;
        padding: 11px 16px;
        text-align: left;
        border-bottom: 1px solid var(--border);
    }

    .lt-table thead th:last-child { text-align: right; }

    .lt-table tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background .12s;
    }
    .lt-table tbody tr:last-child { border-bottom: none; }
    .lt-table tbody tr:hover { background: rgba(255,255,255,0.022); }

    .lt-table tbody td {
        padding: 13px 16px;
        font-size: 13px;
        color: var(--text-1);
        vertical-align: middle;
    }

    .loan-doc-icon {
        width: 36px; height: 36px;
        border-radius: 9px;
        background: var(--bg-card2);
        border: 1px solid var(--border);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        color: var(--text-3);
    }

    .loan-num  { font-size: 13.5px; font-weight: 600; color: var(--text-1); }
    .loan-date { font-size: 11.5px; color: var(--text-3); margin-top: 2px; }

    /* Icon action buttons */
    .icon-btn {
        display: inline-flex; align-items: center; justify-content: center;
        width: 30px; height: 30px;
        border-radius: var(--radius-xs);
        border: none; background: none;
        cursor: pointer;
        transition: background .15s, color .15s;
        color: var(--text-3);
        text-decoration: none;
    }
    .icon-btn:hover { background: var(--bg-hover); color: var(--text-1); }
    .icon-btn.del:hover { background: rgba(224,92,92,0.12); color: var(--red); }

    .manage-cell {
        text-align: right;
        white-space: nowrap;
    }

    .empty-loans {
        text-align: center;
        padding: 40px 16px;
        color: var(--text-3);
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .client-layout { grid-template-columns: 1fr; }
    }
</style>

<div class="client-layout">

    {{-- ─────────────── LEFT · Profile Card ─────────────── --}}
    <div class="profile-card">
        <div class="profile-banner"></div>

        <div class="profile-body">
            <div class="profile-avatar">{{ strtoupper(substr($borrower->name, 0, 1)) }}</div>

            <div class="profile-name">{{ $borrower->name }}</div>

            <div class="profile-meta">
                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                {{ $borrower->phone }}
            </div>

            @if($borrower->email)
            <div class="profile-meta">
                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                {{ $borrower->email }}
            </div>
            @endif

            <div style="margin-top:8px">
                <span class="badge {{ $borrower->status === 'Active' ? 'badge-green' : 'badge-red' }}">
                    {{ $borrower->status }}
                </span>
            </div>

            {{-- Action buttons --}}
            <div class="profile-actions">
                <a href="{{ route('loans.create') }}" class="act-primary">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    New Loan
                </a>
                <a href="{{ route('borrowers.edit', $borrower) }}" class="act-secondary">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    Edit
                </a>
                <form method="POST" action="{{ route('borrowers.destroy', $borrower) }}" id="del-bor-{{ $borrower->id }}" style="display:contents">
                    @csrf @method('DELETE')
                    <button type="button" class="act-icon" title="Delete borrower"
                            onclick="openDM('del-bor-{{ $borrower->id }}','Delete Borrower?','{{ addslashes($borrower->name) }} and all their loan records will be permanently removed.')">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
            </div>

            {{-- Notes --}}
            @if($borrower->notes)
            <div class="profile-section">
                <div class="profile-section-title">Notes</div>
                <div class="profile-section-body">{{ $borrower->notes }}</div>
            </div>
            @endif

            {{-- Address --}}
            <div class="profile-section">
                <div class="profile-section-title">Address</div>
                <div class="profile-section-body">{{ $borrower->address }}</div>
            </div>

            {{-- Emergency Contact --}}
            @if($borrower->contact_person_name || $borrower->contact_person_phone)
            <div class="profile-section">
                <div class="profile-section-title">Emergency Contact</div>
                <div class="profile-section-body">
                    @if($borrower->contact_person_name)
                    <div style="font-weight:600;color:var(--text-1);margin-bottom:2px">{{ $borrower->contact_person_name }}</div>
                    @endif
                    @if($borrower->contact_person_relationship)
                    <div style="font-size:11.5px;color:var(--text-3);margin-bottom:4px">{{ $borrower->contact_person_relationship }}</div>
                    @endif
                    @if($borrower->contact_person_phone)
                    <div style="display:flex;align-items:center;gap:5px">
                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ $borrower->contact_person_phone }}
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Member since --}}
            <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border);font-size:11.5px;color:var(--text-3)">
                Member since {{ $borrower->created_at->format('M d, Y') }}
            </div>
        </div>
    </div>

    {{-- ─────────────── RIGHT · Loans Panel ─────────────── --}}
    <div class="loans-panel">

        {{-- Search + Filter row --}}
        <form method="GET" action="{{ route('borrowers.show', $borrower) }}" id="loanFilterForm">
        <div class="loans-search-row">
            <div class="loans-search-wrap">
                <span class="si">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input id="loanSearch" name="loan_search" type="text"
                       value="{{ request('loan_search') }}"
                       placeholder="Search loan number…" autocomplete="off">
            </div>
            <select id="loanStatus" name="loan_status" style="width:155px" onchange="this.form.submit()">
                <option value="">Any status</option>
                <option value="Pending"  {{ request('loan_status')==='Pending'  ? 'selected' : '' }}>Pending</option>
                <option value="Approved" {{ request('loan_status')==='Approved' ? 'selected' : '' }}>Approved</option>
                <option value="Paid"     {{ request('loan_status')==='Paid'     ? 'selected' : '' }}>Paid</option>
                <option value="Overdue"  {{ request('loan_status')==='Overdue'  ? 'selected' : '' }}>Overdue</option>
            </select>
        </div>
        </form>

        {{-- Stats row --}}
        <div class="loans-stats">
            <div class="stat-chip">
                <div class="stat-chip-val">{{ $totalLoans }}</div>
                <div class="stat-chip-label">Total loans</div>
            </div>
            <div class="stat-chip green">
                <div class="stat-chip-val">₱{{ number_format($totalReleased, 0) }}</div>
                <div class="stat-chip-label">Total released</div>
            </div>
            <div class="stat-chip yellow">
                <div class="stat-chip-val">₱{{ number_format($outstanding, 0) }}</div>
                <div class="stat-chip-label">Outstanding</div>
            </div>
        </div>

        {{-- Loans table --}}
        <div class="loans-table-card">
            <table class="lt-table" id="loansTable">
                <thead>
                    <tr>
                        <th>Loan</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th style="text-align:right">Manage</th>
                    </tr>
                </thead>
                <tbody id="loansTbody">
                    @forelse($pagedLoans as $loan)
                    <tr>

                        {{-- Loan col --}}
                        <td>
                            <div style="display:flex;align-items:center;gap:11px">
                                <div class="loan-doc-icon">
                                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="loan-num">Loan #{{ str_pad($loan->id, 3, '0', STR_PAD_LEFT) }}</div>
                                    <div class="loan-date">{{ $loan->date_released->format('D M d Y') }} · {{ $loan->loanType->name }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Status col --}}
                        <td>
                            <span class="badge {{ $statusColors[$loan->status] ?? 'badge-gray' }}"
                                  style="display:inline-flex;align-items:center;gap:4px">
                                {!! $statusIcons[$loan->status] ?? '' !!}
                                {{ $loan->status }}
                            </span>
                        </td>

                        {{-- Amount col --}}
                        <td style="font-weight:600">₱{{ number_format($loan->amount, 2) }}</td>

                        {{-- Manage col --}}
                        <td class="manage-cell">
                            <div style="display:inline-flex;align-items:center;gap:4px">
                                {{-- View --}}
                                <a href="{{ route('loans.show', $loan) }}" class="icon-btn" title="View loan">
                                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                                {{-- Edit --}}
                                @if($loan->status !== 'Paid')
                                <a href="{{ route('loans.edit', $loan) }}" class="icon-btn" title="Edit loan">
                                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                </a>
                                @else
                                <span class="icon-btn" title="Loan is paid" style="opacity:.35;cursor:not-allowed">
                                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                </span>
                                @endif
                                {{-- Delete --}}
                                <form method="POST" action="{{ route('loans.destroy', $loan) }}"
                                      onsubmit="return confirm('Delete Loan #{{ $loan->id }}?')"
                                      style="display:contents">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="icon-btn del" title="Delete loan">
                                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="empty-loans">No loans recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $pagedLoans->appends(request()->query())->links() }}</div>

    </div>{{-- end right panel --}}
</div>

<script>
(function () {
    const form   = document.getElementById('loanFilterForm');
    const search = document.getElementById('loanSearch');
    let timer;
    search.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(() => form.submit(), 400);
    });
})();
</script>

@endsection
