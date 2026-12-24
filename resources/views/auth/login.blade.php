@extends('layouts.auth')

@section('title', __('Sign In'))

@section('content')
<div class="card border-0 shadow-lg rounded-4 overflow-hidden">
    <div class="card-body p-4 p-sm-5 bg-white">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3 sf-brand-badge" style="width: 56px; height: 56px;">
                <i class="bi bi-bag-check fs-3"></i>
            </div>
            <h1 class="h4 fw-bold mb-1">{{ __('Welcome back') }}</h1>
            <p class="text-muted small mb-0">{{ __('Sign in to manage your StoreFlow POS workspace') }}</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-success py-2 small" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold small">{{ __('Email address') }}</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="you@example.com"
                        required
                        autofocus
                    >
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold small">{{ __('Password') }}</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="{{ __('Enter your password') }}"
                        required
                    >
                </div>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small text-muted" for="remember">
                    {{ __('Keep me signed in') }}
                </label>
            </div>

            <button type="submit" class="btn btn-sf-primary w-100 py-2 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-1"></i> {{ __('Sign In') }}
            </button>
        </form>

        <hr class="my-4">

        <p class="text-center small text-muted mb-0">
            {{ __('New to StoreFlow POS?') }}
            <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">{{ __('Create your store account') }}</a>
        </p>
    </div>
</div>
@endsection
