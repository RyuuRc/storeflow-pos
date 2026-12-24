@extends('layouts.app')

@section('title', __('Categories'))
@section('page-title', __('Categories'))
@section('page-subtitle', __('Organize your store catalog into clean groups'))

@section('content')
<div class="card card-sf">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="GET" action="{{ route('categories.index') }}" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="{{ __('Search categories...') }}" style="width: 240px;">
            <button type="submit" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-search"></i> {{ __('Search') }}
            </button>
            @if ($search !== '')
                <a href="{{ route('categories.index') }}" class="btn btn-sm btn-link text-decoration-none">{{ __('Reset') }}</a>
            @endif
        </form>

        <a href="{{ route('categories.create') }}" class="btn btn-sm btn-sf-primary">
            <i class="bi bi-plus-lg me-1"></i> {{ __('New Category') }}
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">#</th>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Description') }}</th>
                        <th>{{ __('Products') }}</th>
                        <th class="text-end pe-3" style="width: 170px;">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="ps-3 text-muted">{{ $categories->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td class="text-muted small">{{ $category->description ?: '—' }}</td>
                            <td><span class="badge text-bg-light border">{{ $category->products_count }}</span></td>
                            <td class="text-end pe-3">
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> {{ __('Edit') }}
                                </a>
                                <form method="POST" action="{{ route('categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('{{ __('Delete') }} {{ addslashes($category->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                {{ __('No categories yet.') }} <a href="{{ route('categories.create') }}">{{ __('Create your first category') }}</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($categories->hasPages())
        <div class="card-footer bg-white">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection
