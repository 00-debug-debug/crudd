@extends('layouts.app')

@section('title', 'Borrowers')

@section('topbar-actions')
    <a href="{{ route('borrowers.create') }}" class="btn btn-primary">+ Add Borrower</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">All Borrowers</div>
        <span id="resultCount" style="font-size:12px;color:var(--text-3)">{{ $borrowers->total() }} records</span>
    </div>

    {{-- Search & Filter ─ no submit needed, live as you type --}}
    <div class="search-bar" style="margin-bottom:18px">
        <div class="search-wrap" style="flex:1;position:relative">
            <span class="search-icon">⊙</span>
            <input id="liveSearch" type="text"
                   placeholder="Search name, phone, email…"
                   value="{{ request('search') }}"
                   autocomplete="off">
            <span id="searchSpinner" style="display:none;position:absolute;right:12px;top:50%;transform:translateY(-50%);color:var(--text-3);font-size:13px">…</span>
        </div>
        <select id="statusFilter" style="width:150px">
            <option value="">All Status</option>
            <option value="Active"      {{ request('status')=='Active'      ? 'selected':'' }}>Active</option>
            <option value="Blacklisted" {{ request('status')=='Blacklisted' ? 'selected':'' }}>Blacklisted</option>
        </select>
    </div>

    <div id="tableWrap">
        @include('borrowers.partials.table')
    </div>
</div>

<script>
(function () {
    const searchEl   = document.getElementById('liveSearch');
    const statusEl   = document.getElementById('statusFilter');
    const wrap       = document.getElementById('tableWrap');
    const countEl    = document.getElementById('resultCount');
    const spinner    = document.getElementById('searchSpinner');
    let   timer;

    function fetchTable(url) {
        spinner.style.display = 'inline';
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(data => {
                wrap.innerHTML = data.html;
                spinner.style.display = 'none';
                // Update count from first visible badge if present
                const rows = wrap.querySelectorAll('tbody tr');
                // Re-attach pagination AJAX
                attachPagination();
            })
            .catch(() => { spinner.style.display = 'none'; });
    }

    function buildUrl() {
        const params = new URLSearchParams();
        if (searchEl.value.trim())  params.set('search', searchEl.value.trim());
        if (statusEl.value)         params.set('status', statusEl.value);
        return '{{ route("borrowers.index") }}?' + params.toString();
    }

    function attachPagination() {
        wrap.querySelectorAll('.pagination a').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                fetchTable(this.href);
            });
        });
    }

    searchEl.addEventListener('input', function () {
        clearTimeout(timer);
        spinner.style.display = 'inline';
        timer = setTimeout(() => fetchTable(buildUrl()), 350);
    });

    statusEl.addEventListener('change', () => fetchTable(buildUrl()));

    attachPagination();
})();
</script>
@endsection
