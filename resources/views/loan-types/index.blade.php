@extends('layouts.app')

@section('title', 'Loan Types')

@section('topbar-actions')
    <a href="{{ route('loan-types.create') }}" class="btn btn-primary">+ Add Type</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Loan Types</div>
        <span id="resultCount" style="font-size:12px;color:var(--text-3)">{{ $loanTypes->total() }} records</span>
    </div>

    <div class="search-bar" style="margin-bottom:18px">
        <div class="search-wrap" style="flex:1;position:relative">
            <span class="search-icon">⊙</span>
            <input id="liveSearch" type="text"
                   placeholder="Search loan type name…"
                   value="{{ request('search') }}"
                   autocomplete="off">
            <span id="searchSpinner" style="display:none;position:absolute;right:12px;top:50%;transform:translateY(-50%);color:var(--text-3);font-size:13px">…</span>
        </div>
    </div>

    <div id="tableWrap">
        @include('loan-types.partials.table')
    </div>
</div>

<script>
(function () {
    const searchEl = document.getElementById('liveSearch');
    const wrap     = document.getElementById('tableWrap');
    const spinner  = document.getElementById('searchSpinner');
    let   timer;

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
        return '{{ route("loan-types.index") }}?' + params.toString();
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

    attachPagination();
})();
</script>
@endsection
