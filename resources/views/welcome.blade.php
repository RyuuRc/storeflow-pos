<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>StoreFlow POS — Multi-Tenant Point of Sale &amp; Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/storeflow.css') }}" rel="stylesheet">
</head>
<body class="bg-white">
<nav class="navbar navbar-expand-lg navbar-dark sf-hero border-bottom border-light border-opacity-10 py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('welcome') }}">
            <span class="rounded-3 p-1 px-2 sf-brand-badge"><i class="bi bi-bag-check"></i></span>
            StoreFlow POS
        </a>
        <div class="d-flex gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-sf-primary btn-sm px-3">
                    Open Dashboard <i class="bi bi-arrow-right ms-1"></i>
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">Sign In</a>
                <a href="{{ route('register') }}" class="btn btn-sf-primary btn-sm px-3">Create Free Account</a>
            @endauth
        </div>
    </div>
</nav>

<header class="sf-hero py-5">
    <div class="container py-lg-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge rounded-pill text-bg-info bg-opacity-25 text-info border border-info border-opacity-25 px-3 py-2 mb-3">
                    <i class="bi bi-shield-lock me-1"></i> Private workspace per account &bull; Supabase PostgreSQL
                </span>
                <h1 class="display-4 fw-bold mb-3 lh-sm">
                    Universal Point of Sale &amp; Inventory for Any Business
                </h1>
                <p class="lead text-white-50 mb-4">
                    Create an account and instantly manage your own isolated store — categories, products, real-time stock alerts, fast POS checkout, receipts, and sales analytics.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('pos.index') }}" class="btn btn-sf-primary btn-lg px-4">
                            <i class="bi bi-cart-check me-2"></i>Launch POS
                        </a>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-lg px-4">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-sf-primary btn-lg px-4">
                            Get Started Free <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card bg-dark bg-opacity-50 border border-light border-opacity-10 rounded-4 shadow-lg text-white p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="small text-white-50">Live Workspace Preview</span>
                        <span class="badge text-bg-success">Isolated Data</span>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10">
                                <div class="small text-white-50">Today's Revenue</div>
                                <div class="h4 fw-bold mb-0">$1,248.50</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10">
                                <div class="small text-white-50">Completed Sales</div>
                                <div class="h4 fw-bold mb-0">42</div>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 rounded-3 bg-white bg-opacity-10 small">
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="bi bi-check-circle-fill text-success me-2"></i>Per-account data isolation</span>
                            <span class="text-white-50">Strict</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="bi bi-check-circle-fill text-success me-2"></i>Atomic stock deduction</span>
                            <span class="text-white-50">TX safe</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><i class="bi bi-check-circle-fill text-success me-2"></i>Multi-currency receipts</span>
                            <span class="text-white-50">$ € £ ¥ Rp</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Everything you need to run a modern store</h2>
            <p class="text-muted">No niche lock-in, no fixed schedules — built to adapt to cafes, retail shops, bookstores, and pop-ups.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-sf h-100 p-4">
                    <div class="text-primary fs-3 mb-3"><i class="bi bi-cart-check"></i></div>
                    <h3 class="h5 fw-bold">Fast Point of Sale</h3>
                    <p class="text-muted small mb-0">Live product search, category filtering, percentage discounts, cash/card/QR payments, quick cash buttons, and printable receipts.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-sf h-100 p-4">
                    <div class="text-primary fs-3 mb-3"><i class="bi bi-box-seam"></i></div>
                    <h3 class="h5 fw-bold">Smart Inventory</h3>
                    <p class="text-muted small mb-0">Custom low-stock thresholds per product, inline quick restocking, SKU tracking, and automatic stock decrements on every checkout.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-sf h-100 p-4">
                    <div class="text-primary fs-3 mb-3"><i class="bi bi-graph-up-arrow"></i></div>
                    <h3 class="h5 fw-bold">Sales Analytics</h3>
                    <p class="text-muted small mb-0">Interactive 7-day and date-range revenue charts, top-selling product breakdowns, payment method summaries, and print-ready reports.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="py-4 border-top bg-white">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
        <span><strong>StoreFlow POS</strong> &mdash; Open-source multi-tenant POS built with Laravel &amp; Supabase.</span>
        <a href="https://github.com/RyuuRc/storeflow-pos" target="_blank" rel="noopener" class="text-decoration-none text-muted">
            <i class="bi bi-github me-1"></i>GitHub Repository
        </a>
    </div>
</footer>
</body>
</html>
