<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Online - Belanja Mudah & Terpercaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .hero-section {
            padding: 80px 0;
            color: white;
            text-align: center;
        }
        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .hero-section p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            opacity: 0.95;
        }
        .btn-hero {
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }
        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        .category-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            height: 100%;
        }
        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .category-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .product-card-body {
            padding: 20px;
        }
        .price-tag {
            color: #667eea;
            font-size: 1.3rem;
            font-weight: 700;
        }
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 40px;
            text-align: center;
        }
        .content-section {
            background: white;
            border-radius: 30px 30px 0 0;
            padding: 60px 0;
            margin-top: -30px;
        }
        .stats-box {
            text-align: center;
            padding: 20px;
        }
        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #667eea;
        }
        .stats-label {
            color: #666;
            font-size: 1rem;
        }
        .badge-category {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <h1>Selamat Datang di Toko Online Kami</h1>
            <p>Temukan Produk Berkualitas dengan Harga Terbaik</p>
            <div class="stats-box row mt-5">
                <div class="col-md-4">
                    <div class="stats-number">{{ \App\Models\Product::count() }}</div>
                    <div class="stats-label text-white">Produk Tersedia</div>
                </div>
                <div class="col-md-4">
                    <div class="stats-number">{{ \App\Models\Category::count() }}</div>
                    <div class="stats-label text-white">Kategori</div>
                </div>
                <div class="col-md-4">
                    <div class="stats-number">100+</div>
                    <div class="stats-label text-white">Pelanggan Puas</div>
                </div>
            </div>
            <div class="mt-5">
                <a href="{{ route('products.index') }}" class="btn btn-light btn-hero me-3">
                    <i class="bi bi-cart3"></i> Lihat Semua Produk
                </a>
                @guest
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-hero">
                    <i class="bi bi-box-arrow-in-right"></i> Login Pelanggan
                </a>
                @endguest
            </div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="content-section">
        <div class="container">
            <!-- Kategori Section -->
            <section class="mb-5">
                <h2 class="section-title"><i class="bi bi-grid-3x3-gap"></i> Kategori Produk</h2>
                <div class="row g-4">
                    @foreach($categories as $category)
                    <div class="col-md-4">
                        <a href="{{ route('products.index', ['category' => $category->id]) }}" class="text-decoration-none">
                            <div class="category-card">
                                <div class="category-icon">
                                    @if($category->id == 1)
                                        <i class="bi bi-laptop"></i>
                                    @elseif($category->id == 2)
                                        <i class="bi bi-bag"></i>
                                    @else
                                        <i class="bi bi-cup-hot"></i>
                                    @endif
                                </div>
                                <h3>{{ $category->name }}</h3>
                                <p class="text-muted mb-3">{{ $category->description }}</p>
                                <div class="badge bg-primary">{{ $category->products_count }} Produk</div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </section>

            <!-- Produk Terbaru Section -->
            <section class="mt-5 pt-5">
                <h2 class="section-title"><i class="bi bi-star"></i> Produk Terbaru</h2>
                <div class="row g-4">
                    @foreach($featuredProducts as $product)
                    <div class="col-md-4">
                        <div class="product-card">
                            <div class="product-card-body">
                                <span class="badge-category mb-2">
                                    {{ $product->category ? $product->category->name : 'Umum' }}
                                </span>
                                <h4 class="mt-2 mb-3">{{ $product->name }}</h4>
                                <p class="text-muted" style="font-size: 0.9rem; min-height: 60px;">
                                    {{ Str::limit($product->description, 80) }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="price-tag">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </div>
                                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary btn-sm">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="text-center mt-5">
                    <a href="{{ route('products.index') }}" class="btn btn-lg btn-primary" style="border-radius: 50px; padding: 15px 50px;">
                        Lihat Semua Produk →
                    </a>
                </div>
            </section>

            <!-- Features Section -->
            <section class="mt-5 pt-5">
                <h2 class="section-title"><i class="bi bi-gem"></i> Mengapa Berbelanja di Sini?</h2>
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="text-center p-4">
                            <div style="font-size: 3rem;"><i class="bi bi-truck text-primary"></i></div>
                            <h5 class="mt-3">Pengiriman Cepat</h5>
                            <p class="text-muted">Produk sampai dengan aman dan cepat</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-4">
                            <div style="font-size: 3rem;"><i class="bi bi-credit-card text-success"></i></div>
                            <h5 class="mt-3">Pembayaran Aman</h5>
                            <p class="text-muted">Berbagai metode pembayaran tersedia</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-4">
                            <div style="font-size: 3rem;"><i class="bi bi-award text-warning"></i></div>
                            <h5 class="mt-3">Produk Berkualitas</h5>
                            <p class="text-muted">Hanya produk terbaik untuk Anda</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-4">
                            <div style="font-size: 3rem;"><i class="bi bi-headset text-info"></i></div>
                            <h5 class="mt-3">Customer Service</h5>
                            <p class="text-muted">Siap membantu Anda 24/7</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2025 Toko Online. All rights reserved.</p>
            <p class="mb-0 mt-2">
                <small>Laravel v{{ Illuminate\Foundation\Application::VERSION }} | PHP v{{ PHP_VERSION }}</small>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
