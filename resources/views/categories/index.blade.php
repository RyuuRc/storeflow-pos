@extends('layouts.app')

@section('title', 'Categories')
@section('page-title', 'Categories')
@section('page-subtitle', 'Organize your store catalog into clean groups')

@section('content')
<div class="card card-sf">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="GET" action="{{ route('categories.index') }}" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search categories..." style="width: 240px;">
            <button type="submit" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-search"></i> Search
            </button>
            @if ($search !== '')
                <a href="{{ route('categories.index') }}" class="btn btn-sm btn-link text-decoration-none">Reset</a>
            @endif
        </form>

        <a href="{{ route('categories.create') }}" class="btn btn-sm btn-sf-primary">
            <i class="bi bi-plus-lg me-1"></i> New Category
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Products</th>
                        <th class="text-end pe-3" style="width: 170px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="ps-3 text-muted">{{ $categories->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td class="text-muted small">{{ $category->description ?: '—' }}</td>
                            <td><span class="badge text-bg-light border">{{ $category->products_count }} item(s)</span></td>
                            <td class="text-end pe-3">
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Delete category {{ addslashes($category->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No categories yet. <a href="{{ route('categories.create') }}">Create your first category</a>.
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
