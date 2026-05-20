@extends('layouts.app')

@section('title', 'Add Borrower')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('borrowers.index') }}">Borrowers</a> <span>›</span> <span>Add New</span>
</div>

<div class="card" style="max-width:660px">
    <div class="card-header">
        <div class="card-title">Add New Borrower</div>
    </div>

    <form method="POST" action="{{ route('borrowers.store') }}">
        @csrf
        <div class="form-grid">
            <div class="form-group form-full">
                <label>Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter full name" required>
                @error('name')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group form-full">
                <label>Address *</label>
                <textarea name="address" placeholder="Complete home address" required>{{ old('address') }}</textarea>
                @error('address')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Phone Number *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="09XX XXX XXXX" required>
                @error('phone')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Optional">
                @error('email')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Status *</label>
                <select name="status" required>
                    <option value="Active"      {{ old('status','Active')=='Active'      ? 'selected':'' }}>Active</option>
                    <option value="Blacklisted" {{ old('status')=='Blacklisted'          ? 'selected':'' }}>Blacklisted</option>
                </select>
            </div>

            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" placeholder="Optional notes…">{{ old('notes') }}</textarea>
            </div>

            <div class="form-group form-full" style="margin-top:8px;padding-top:16px;border-top:1px solid var(--border)">
                <div style="font-size:13px;font-weight:600;color:var(--text-1);margin-bottom:4px">Emergency Contact</div>
                <div style="font-size:12px;color:var(--text-3)">Person to reach if the borrower is unavailable</div>
            </div>

            <div class="form-group form-full">
                <label>Contact Person Name</label>
                <input type="text" name="contact_person_name" value="{{ old('contact_person_name') }}" placeholder="Full name">
                @error('contact_person_name')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Contact Person Phone</label>
                <input type="text" name="contact_person_phone" value="{{ old('contact_person_phone') }}" placeholder="09XX XXX XXXX">
                @error('contact_person_phone')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Relationship</label>
                <input type="text" name="contact_person_relationship" value="{{ old('contact_person_relationship') }}" placeholder="e.g. Spouse, Sibling, Employer">
                @error('contact_person_relationship')<div class="form-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="gap-10 mt-4">
            <button type="submit" class="btn btn-primary">Save Borrower</button>
            <a href="{{ route('borrowers.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>
@endsection
