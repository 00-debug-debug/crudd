@extends('layouts.app')

@section('title', 'Payments')

@section('topbar-actions')
    <a href="{{ route('payments.create') }}" class="btn btn-primary">+ Record Payment</a>
@endsection

@section('content')

{{-- Tab bar --}}
<div class="tab-bar" id="tabBar">
    @php $current = request('status', ''); @endphp
    <button class="tab-btn {{ $current===''        ? 'active':'' }}" data-status="">All</button>
    <button class="tab-btn {{ $current==='Partial' ? 'active':'' }}" data-status="Partial">Partial</button>
    <button class="tab-btn {{ $current==='Full'    ? 'active':'' }}" data-status="Full">Full</button>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Payment Records</div>
        <span id="resultCount" style="font-size:12px;color:var(--text-3)">{{ $payments->total() }} records</span>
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
        @include('payments.partials.table')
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
        return '{{ route("payments.index") }}?' + params.toString();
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
