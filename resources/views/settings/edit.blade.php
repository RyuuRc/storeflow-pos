@extends('layouts.app')

@section('title', __('Store Settings'))
@section('page-title', __('Store Settings'))
@section('page-subtitle', __('Customize your workspace branding, currency, and account'))

@section('content')
<div class="row g-4">
    <div class="col-12 col-lg-6">
        <div class="card card-sf">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-shop me-2 text-primary"></i>{{ __('Store Preferences') }}</h2>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('settings.store.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="store_name" class="form-label fw-semibold">{{ __('Store Name') }}</label>
                        <input type="text" id="store_name" name="store_name" value="{{ old('store_name', $user->displayStoreName()) }}" class="form-control @error('store_name') is-invalid @enderror" required>
                        <div class="form-text">{{ __('Displayed on the sidebar, receipts, and printed reports.') }}</div>
                    </div>

                    <div class="mb-3">
                        <label for="currency_symbol" class="form-label fw-semibold">{{ __('Currency Symbol') }}</label>
                        <select id="currency_symbol" name="currency_symbol" class="form-select @error('currency_symbol') is-invalid @enderror" required>
                            @foreach (['$' => '$ — US Dollar (USD)', '€' => '€ — Euro (EUR)', '£' => '£ — British Pound (GBP)', '¥' => '¥ — Japanese Yen (JPY)', 'Rp' => 'Rp — Indonesian Rupiah (IDR)'] as $sym => $label)
                                <option value="{{ $sym }}" @selected(old('currency_symbol', $user->currencySymbol()) === $sym)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="locale" class="form-label fw-semibold">{{ __('Default Language') }}</label>
                        <select id="locale" name="locale" class="form-select @error('locale') is-invalid @enderror" required>
                            @foreach (['en' => 'English', 'id' => 'Bahasa Indonesia', 'ja' => '日本語 (Japanese)'] as $code => $label)
                                <option value="{{ $code }}" @selected(old('locale', $user->locale ?: app()->getLocale()) === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-sf-primary">
                        <i class="bi bi-check2 me-1"></i> {{ __('Save Preferences') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card card-sf">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-person me-2 text-primary"></i>{{ __('Account Profile') }}</h2>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('user-profile-information.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">{{ __('Full Name') }}</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">{{ __('Email Address') }}</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-save me-1"></i> {{ __('Update Profile') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
