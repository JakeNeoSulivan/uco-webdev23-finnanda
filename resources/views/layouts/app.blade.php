<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Product Management')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Custom pagination styling */
        .pagination {
            margin: 0;
            gap: 0;
            display: flex;
            align-items: center;
        }
        .pagination .page-item {
            margin: 0 2px;
        }
        .pagination .page-link {
            padding: 0.4rem 0.65rem;
            font-size: 0.875rem;
            min-width: 38px;
            text-align: center;
            border-radius: 0.25rem !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 36px;
        }
        .pagination .page-item:first-child .page-link,
        .pagination .page-item:last-child .page-link {
            padding: 0.4rem 0.65rem;
            border-radius: 0.25rem !important;
        }
        /* Hide pagination arrows */
        .pagination svg {
            display: none !important;
        }
        nav[role="navigation"] svg {
            display: none !important;
        }
        /* Align pagination items */
        nav[role="navigation"] {
            display: flex;
        }
        nav[role="navigation"] ul {
            margin: 0;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                Toko Online
            </a>
            <div>
                <a class="btn btn-outline-light btn-sm me-2" href="{{ route('home') }}">
                    <i class="bi bi-house"></i> Home
                </a>
                <a class="btn btn-outline-light btn-sm" href="{{ route('products.index') }}">
                    <i class="bi bi-list-ul"></i> Produk
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>