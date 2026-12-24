@extends('layouts.app')

@section('title', __('New Category'))
@section('page-title', __('New Category'))
@section('page-subtitle', __('Add a category to organize your products'))

@section('content')
<div class="row">
    <div class="col-12 col-lg-7">
        <div class="card card-sf">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('categories.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">{{ __('Category Name') }} <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">{{ __('Description') }} <span class="text-muted fw-normal">{{ __('(optional)') }}</span></label>
                        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-sf-primary">
                            <i class="bi bi-check2 me-1"></i> {{ __('Save Category') }}
                        </button>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
