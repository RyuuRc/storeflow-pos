@extends('layouts.app')

@section('title', 'Store Settings')
@section('page-title', 'Store Settings')
@section('page-subtitle', 'Customize your workspace branding, currency, and account')

@section('content')
<div class="row g-4">
    <div class="col-12 col-lg-6">
        <div class="card card-sf">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-shop me-2 text-primary"></i>Store Preferences</h2>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('settings.store.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="store_name" class="form-label fw-semibold">Store Name</label>
                        <input type="text" id="store_name" name="store_name" value="{{ old('store_name', $user->displayStoreName()) }}" class="form-control @error('store_name') is-invalid @enderror" required>
                        <div class="form-text">Displayed on the sidebar, receipts, and printed reports.</div>
                    </div>

                    <div class="mb-4">
                        <label for="currency_symbol" class="form-label fw-semibold">Currency Symbol</label>
                        <select id="currency_symbol" name="currency_symbol" class="form-select @error('currency_symbol') is-invalid @enderror" required>
                            @foreach (['$' => '$ — US Dollar (USD)', '€' => '€ — Euro (EUR)', '£' => '£ — British Pound (GBP)', '¥' => '¥ — Japanese Yen (JPY)', 'Rp' => 'Rp — Indonesian Rupiah (IDR)'] as $sym => $label)
                                <option value="{{ $sym }}" @selected(old('currency_symbol', $user->currencySymbol()) === $sym)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-sf-primary">
                        <i class="bi bi-check2 me-1"></i> Save Preferences
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card card-sf">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-person me-2 text-primary"></i>Account Profile</h2>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('user-profile-information.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-save me-1"></i> Update Profile
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
