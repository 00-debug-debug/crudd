@extends('layouts.app')

@section('title', 'Loans')

@section('topbar-actions')
    <a href="{{ route('loans.create') }}" class="btn btn-primary">+ New Loan</a>
@endsection

@section('content')

{{-- FLUID-style tab bar (status filter) --}}
<div class="tab-bar" id="tabBar">
    @php $current = request('status', ''); @endphp
    <button class="tab-btn {{ $current===''         ? 'active':'' }}" data-status="">All</button>
    <button class="tab-btn {{ $current==='Pending'  ? 'active':'' }}" data-status="Pending">Pending</button>
    <button class="tab-btn {{ $current==='Approved' ? 'active':'' }}" data-status="Approved">Approved</button>
    <button class="tab-btn {{ $current==='Overdue'  ? 'active':'' }}" data-status="Overdue">Overdue</button>
    <button class="tab-btn {{ $current==='Paid'     ? 'active':'' }}" data-status="Paid">Paid</button>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Loan Records</div>
        <span id="resultCount" style="font-size:12px;color:var(--text-3)">{{ $loans->total() }} records</span>
    </div>

    <div class="search-bar" style="margin-bottom:18px">
        <div class="search-wrap" style="flex:1;position:relative">
            <span class="search-icon">⊙</span>
            <input id="liveSearch" type="text"
                   placeholder="Search borrower name…"
                   value="{{ request('search') }}"
                   autocomplete="off">
            <span id="searchSpinner" style="display:none;position:absolute;right:12px;top:50%;transform:translateY(-50%);color:var(--text-3);font-size:13px">…</span>
        </div>
    </div>

    <div id="tableWrap">
        @include('loans.partials.table')
    </div>
</div>

<script>
(function () {
    const searchEl = document.getElementById('liveSearch');
    const wrap     = document.getElementById('tableWrap');
    const spinner  = document.getElementById('searchSpinner');
    const tabBar   = document.getElementById('tabBar');
    let   timer;
    let   activeStatus = '{{ request("status", "") }}';

    function fetchTable(url) {
        spinner.style.display = 'inline';
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(data => {
                wrap.innerHTML = data.html;
                spinner.style.display = 'none';
                attachPagination();
            })
            .catch(() => { spinner.style.display = 'none'; });
    }

    function buildUrl() {
        const params = new URLSearchParams();
        if (searchEl.value.trim()) params.set('search', searchEl.value.trim());
        if (activeStatus)          params.set('status', activeStatus);
        return '{{ route("loans.index") }}?' + params.toString();
    }

    function attachPagination() {
        wrap.querySelectorAll('.pagination a').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                fetchTable(this.href);
            });
        });
    }

    // Live text search
    searchEl.addEventListener('input', function () {
        clearTimeout(timer);
        spinner.style.display = 'inline';
        timer = setTimeout(() => fetchTable(buildUrl()), 350);
    });

    // Tab clicks
    tabBar.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            tabBar.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeStatus = this.dataset.status;
            fetchTable(buildUrl());
        });
    });

    attachPagination();
})();
</script>
@endsection
