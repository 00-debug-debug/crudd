@extends('layouts.app')

@section('title', 'Edit Loan Type')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('loan-types.index') }}">Loan Types</a> <span>›</span> <span>{{ $loanType->name }}</span>
</div>

<div class="card" style="max-width:580px">
    <div class="card-header"><div class="card-title">Edit Loan Type</div></div>

    <form method="POST" action="{{ route('loan-types.update', $loanType) }}">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="form-group form-full">
                <label>Name *</label>
                <input type="text" name="name" value="{{ old('name',$loanType->name) }}" required>
                @error('name')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group form-full">
                <label>Description</label>
                <textarea name="description">{{ old('description',$loanType->description) }}</textarea>
            </div>

            <div class="form-group">
                <label>Default Interest Rate (%) *</label>
                <input type="number" name="default_interest_rate" value="{{ old('default_interest_rate',$loanType->default_interest_rate) }}" step="0.01" min="0" max="100" required>
            </div>

            <div class="form-group">
                <label>Max Term (days) *</label>
                <input type="number" name="max_term_days" value="{{ old('max_term_days',$loanType->max_term_days) }}" min="1" required>
            </div>

            <div class="form-group form-full" style="flex-direction:row;align-items:center;gap:10px">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="active" name="is_active" value="1" style="width:16px;height:16px;accent-color:#d96b95;flex-shrink:0"
                       {{ old('is_active',$loanType->is_active ? '1':'0')=='1' ? 'checked':'' }}>
                <label for="active" style="text-transform:none;letter-spacing:0;font-weight:500;color:var(--text-2);font-size:13px;cursor:pointer">
                    Active
                </label>
            </div>
        </div>

        <div class="gap-10 mt-4">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('loan-types.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>
@endsection
