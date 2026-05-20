@extends('layouts.app')

@section('title', 'Add Loan Type')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('loan-types.index') }}">Loan Types</a> <span>›</span> <span>Add New</span>
</div>

<div class="card" style="max-width:580px">
    <div class="card-header"><div class="card-title">Add Loan Type</div></div>

    <form method="POST" action="{{ route('loan-types.store') }}">
        @csrf
        <div class="form-grid">
            <div class="form-group form-full">
                <label>Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Emergency Loan" required>
                @error('name')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group form-full">
                <label>Description</label>
                <textarea name="description" placeholder="Brief description…">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label>Default Interest Rate (%) *</label>
                <input type="number" name="default_interest_rate" value="{{ old('default_interest_rate',5) }}" step="0.01" min="0" max="100" required>
                @error('default_interest_rate')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Max Term (days) *</label>
                <input type="number" name="max_term_days" value="{{ old('max_term_days',30) }}" min="1" required>
            </div>

            <div class="form-group form-full" style="flex-direction:row;align-items:center;gap:10px">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="active" name="is_active" value="1" style="width:16px;height:16px;accent-color:#d96b95;flex-shrink:0"
                       {{ old('is_active','1')=='1' ? 'checked':'' }}>
                <label for="active" style="text-transform:none;letter-spacing:0;font-weight:500;color:var(--text-2);font-size:13px;cursor:pointer">
                    Active — available for new loans
                </label>
            </div>
        </div>

        <div class="gap-10 mt-4">
            <button type="submit" class="btn btn-primary">Save Loan Type</button>
            <a href="{{ route('loan-types.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>
@endsection
