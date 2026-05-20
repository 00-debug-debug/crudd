@extends('layouts.app')

@section('title', 'Edit Borrower')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('borrowers.index') }}">Borrowers</a> <span>›</span> <span>{{ $borrower->name }}</span>
</div>

<div class="card" style="max-width:660px">
    <div class="card-header">
        <div class="card-title">Edit Borrower</div>
    </div>

    <form method="POST" action="{{ route('borrowers.update', $borrower) }}">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="form-group form-full">
                <label>Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $borrower->name) }}" required>
                @error('name')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group form-full">
                <label>Address *</label>
                <textarea name="address" required>{{ old('address', $borrower->address) }}</textarea>
            </div>

            <div class="form-group">
                <label>Phone Number *</label>
                <input type="text" name="phone" value="{{ old('phone', $borrower->phone) }}" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email', $borrower->email) }}">
            </div>

            <div class="form-group">
                <label>Status *</label>
                <select name="status" required>
                    <option value="Active"      {{ old('status',$borrower->status)=='Active'      ? 'selected':'' }}>Active</option>
                    <option value="Blacklisted" {{ old('status',$borrower->status)=='Blacklisted' ? 'selected':'' }}>Blacklisted</option>
                </select>
            </div>

            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes">{{ old('notes', $borrower->notes) }}</textarea>
            </div>

            <div class="form-group form-full" style="margin-top:8px;padding-top:16px;border-top:1px solid var(--border)">
                <div style="font-size:13px;font-weight:600;color:var(--text-1);margin-bottom:4px">Emergency Contact</div>
                <div style="font-size:12px;color:var(--text-3)">Person to reach if the borrower is unavailable</div>
            </div>

            <div class="form-group form-full">
                <label>Contact Person Name</label>
                <input type="text" name="contact_person_name" value="{{ old('contact_person_name', $borrower->contact_person_name) }}" placeholder="Full name">
                @error('contact_person_name')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Contact Person Phone</label>
                <input type="text" name="contact_person_phone" value="{{ old('contact_person_phone', $borrower->contact_person_phone) }}" placeholder="09XX XXX XXXX">
                @error('contact_person_phone')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Relationship</label>
                <input type="text" name="contact_person_relationship" value="{{ old('contact_person_relationship', $borrower->contact_person_relationship) }}" placeholder="e.g. Spouse, Sibling, Employer">
                @error('contact_person_relationship')<div class="form-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="gap-10 mt-4">
            <button type="submit" class="btn btn-primary">Update Borrower</button>
            <a href="{{ route('borrowers.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>
@endsection
