@extends('layouts.auth')

@section('title', __('Create Account'))

@section('content')
<div class="card border-0 shadow-lg rounded-4 overflow-hidden">
    <div class="card-body p-4 p-sm-5 bg-white">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3 sf-brand-badge" style="width: 56px; height: 56px;">
                <i class="bi bi-shop fs-3"></i>
            </div>
            <h1 class="h4 fw-bold mb-1">{{ __('Create your store') }}</h1>
            <p class="text-muted small mb-0">{{ __('Every account gets its own private, isolated POS workspace') }}</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label fw-semibold small">{{ __('Full Name') }}</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="form-control @error('name') is-invalid @enderror"
                    placeholder="Alex Johnson"
                    required
                    autofocus
                >
            </div>

            <div class="row g-2 mb-3">
                <div class="col-8">
                    <label for="store_name" class="form-label fw-semibold small">{{ __('Store Name') }}</label>
                    <input
                        id="store_name"
                        type="text"
                        name="store_name"
                        value="{{ old('store_name') }}"
                        class="form-control @error('store_name') is-invalid @enderror"
                        placeholder="My Corner Shop"
                    >
                </div>
                <div class="col-4">
                    <label for="currency_symbol" class="form-label fw-semibold small">{{ __('Currency') }}</label>
                    <select id="currency_symbol" name="currency_symbol" class="form-select @error('currency_symbol') is-invalid @enderror">
                        @foreach (['$' => '$ USD', '€' => '€ EUR', '£' => '£ GBP', '¥' => '¥ JPY', 'Rp' => 'Rp IDR'] as $sym => $label)
                            <option value="{{ $sym }}" @selected(old('currency_symbol', '$') === $sym)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold small">{{ __('Email address') }}</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="you@example.com"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold small">{{ __('Password') }}</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="{{ __('At least 8 characters') }}"
                    required
                >
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label fw-semibold small">{{ __('Confirm Password') }}</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="{{ __('Repeat your password') }}"
                    required
                >
            </div>

            <button type="submit" class="btn btn-sf-primary w-100 py-2 fw-semibold">
                <i class="bi bi-rocket-takeoff me-1"></i> {{ __('Create Account & Start') }}
            </button>
        </form>

        <hr class="my-4">

        <p class="text-center small text-muted mb-0">
            {{ __('Already have an account?') }}
            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">{{ __('Sign in') }}</a>
        </p>
    </div>
</div>
@endsection
