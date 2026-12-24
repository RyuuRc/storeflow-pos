<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sign In') — StoreFlow POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/storeflow.css') }}" rel="stylesheet">
</head>
<body class="sf-auth-bg d-flex align-items-center justify-content-center min-vh-100 py-4 px-3">
    <div class="w-100" style="max-width: 460px;">
        @yield('content')
        <div class="text-center mt-3">
            <a href="{{ route('welcome') }}" class="text-white-50 small text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Back to home
            </a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
