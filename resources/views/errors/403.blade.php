@extends('layouts.app')

@section('title', __('Forbidden'))
@section('page-title', __('Access Denied'))

@section('content')
<div class="card card-sf">
    <div class="card-body text-center py-5">
        <div class="display-5 fw-bold text-danger mb-2">403</div>
        <h2 class="h5 fw-bold mb-2">{{ __("You don't have access to this resource") }}</h2>
        <p class="text-muted mb-4">{{ __('Records are strictly isolated per account.') }}</p>
        <a href="{{ route('dashboard') }}" class="btn btn-sf-primary">{{ __('Back to Dashboard') }}</a>
    </div>
</div>
@endsection
