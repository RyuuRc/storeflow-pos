<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — StoreFlow POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/storeflow.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<div class="d-flex min-vh-100">
    {{-- Desktop Sidebar --}}
    <aside class="sf-sidebar d-none d-lg-flex flex-column p-3 no-print">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white mb-3 px-2 py-1">
            <span class="rounded-3 p-2 sf-brand-badge d-inline-flex align-items-center justify-content-center">
                <i class="bi bi-bag-check fs-5"></i>
            </span>
            <div class="min-w-0">
                <div class="fw-bold lh-sm text-truncate">{{ auth()->user()->displayStoreName() }}</div>
                <small class="text-white-50" style="font-size: 0.72rem;">StoreFlow POS</small>
            </div>
        </a>

        <hr class="border-light border-opacity-25 my-2">

        @include('layouts.partials.sidebar-nav')

        <div class="mt-auto pt-3 border-top border-light border-opacity-25">
            <div class="px-2 mb-2">
                <div class="small fw-semibold text-white text-truncate">{{ auth()->user()->name }}</div>
                <div class="text-white-50 text-truncate" style="font-size: 0.72rem;">{{ auth()->user()->email }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-right"></i> {{ __('Sign Out') }}
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile Offcanvas Sidebar --}}
    <div class="offcanvas offcanvas-start text-bg-dark no-print" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel" style="background-color: #0f172a;">
        <div class="offcanvas-header border-bottom border-light border-opacity-25">
            <h5 class="offcanvas-title d-flex align-items-center gap-2 text-truncate" id="mobileSidebarLabel">
                <i class="bi bi-bag-check text-info"></i> {{ auth()->user()->displayStoreName() }}
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            @include('layouts.partials.sidebar-nav')
            <div class="mt-auto pt-3 border-top border-light border-opacity-25">
                <div class="mb-2">
                    <div class="small fw-semibold">{{ auth()->user()->name }}</div>
                    <div class="text-white-50 small">{{ auth()->user()->email }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> {{ __('Sign Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="flex-grow-1 d-flex flex-column min-w-0">
        <header class="bg-white border-bottom px-3 px-lg-4 py-2 d-flex align-items-center justify-content-between sticky-top no-print">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="h5 mb-0 fw-bold">@yield('page-title', 'Dashboard')</h1>
                    @hasSection('page-subtitle')
                        <div class="text-muted small">@yield('page-subtitle')</div>
                    @endif
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <span class="text-muted small d-none d-md-inline">
                    <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, M d, Y') }}
                </span>
                @include('layouts.partials.language-switcher')
                <a href="{{ route('pos.index') }}" class="btn btn-sm btn-sf-primary d-none d-sm-inline-flex align-items-center gap-1">
                    <i class="bi bi-cart-plus"></i> {{ __('New Sale') }}
                </a>
            </div>
        </header>

        <main class="flex-grow-1 p-3 p-lg-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center no-print" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center no-print" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i> {{ __('Please fix the following issues:') }}</div>
                    <ul class="mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white border-top px-4 py-2 text-muted small d-flex flex-wrap justify-content-between gap-2 no-print">
            <span>{{ auth()->user()->displayStoreName() }} &bull; Powered by StoreFlow POS</span>
            <span>Laravel &amp; Supabase PostgreSQL</span>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
