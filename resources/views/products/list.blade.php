@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<style>
    .product-grid-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        background: white;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .product-grid-card:hover {
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        transform: translateY(-5px);
        border-color: #667eea;
    }
    .product-image-wrapper {
        width: 100%;
        height: 220px;
        background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    .product-image-wrapper i {
        font-size: 4rem;
        color: #667eea;
        opacity: 0.3;
    }
    .product-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        background: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .stock-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .product-card-body {
        padding: 16px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .product-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 8px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 48px;
    }
    .product-desc {
        font-size: 0.85rem;
        color: #6b7280;
        margin-bottom: 12px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex: 1;
    }
    .product-price {
        font-size: 1.25rem;
        font-weight: 700;
        color: #667eea;
        margin-bottom: 12px;
    }
    .btn-add-cart {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
    }
    .btn-add-cart:hover {
        transform: scale(1.02);
    }
    .filter-section {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .toast-container {
        position: fixed;
        top: 80px;
        right: 20px;
        z-index: 9999;
    }
    .custom-toast {
        min-width: 300px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        padding: 16px 20px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        animation: slideIn 0.3s ease;
    }
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    .custom-toast.success {
        border-left: 4px solid #10b981;
    }
    .custom-toast.error {
        border-left: 4px solid #ef4444;
    }
    .view-toggle {
        display: flex;
        gap: 8px;
    }
    .view-toggle .btn {
        padding: 8px 16px;
    }
</style>

<!-- Toast Container -->
<div class="toast-container"></div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-1">Katalog Produk</h1>
        <p class="text-muted mb-0">Temukan produk terbaik untuk Anda</p>
    </div>
    @auth
        @if(Auth::user()->isAdmin())
        <a href="{{ route('products.create') }}" class="btn btn-success btn-lg">
            <i class="bi bi-plus-circle"></i> Tambah Produk
        </a>
        @endif
    @endauth
</div>

<!-- Filter Section -->
<div class="filter-section">
    <form method="GET" action="{{ route('products.index') }}" id="filterForm">
        <div class="row g-3">
            <!-- Search -->
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari produk..."
                           value="{{ request('search') }}">
                </div>
            </div>

            <!-- Category Filter -->
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Sort -->
            <div class="col-md-3">
                <select name="sort_by" class="form-select">
                    <option value="id" {{ request('sort_by') == 'id' ? 'selected' : '' }}>Terbaru</option>
                    <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Nama A-Z</option>
                    <option value="price" {{ request('sort_by') == 'price' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="price_desc" {{ request('sort_by') == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="col-md-2">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Products Grid -->
@if($products->count() > 0)
<div class="row g-4 mb-4">
    @foreach($products as $product)
    <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="product-grid-card">
            <div class="product-image-wrapper">
                <i class="bi bi-box-seam"></i>
                <div class="product-badge bg-primary text-white">
                    {{ $product->category ? $product->category->name : 'Umum' }}
                </div>
                @if($product->stock > 0)
                    <div class="stock-badge bg-success text-white">
                        <i class="bi bi-check-circle"></i> Tersedia
                    </div>
                @else
                    <div class="stock-badge bg-danger text-white">
                        <i class="bi bi-x-circle"></i> Habis
                    </div>
                @endif
            </div>
            <div class="product-card-body">
                <h5 class="product-title">{{ $product->name }}</h5>
                <p class="product-desc">{{ $product->description }}</p>
                <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                <div class="d-flex gap-2">
                    <a href="{{ route('products.show', $product->id) }}"
                       class="btn btn-outline-primary btn-sm flex-fill">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                    @auth
                        @if(Auth::user()->isCustomer())
                            @if($product->stock > 0)
                            <button type="button"
                                    class="btn btn-success btn-sm flex-fill add-to-cart-btn"
                                    data-product-id="{{ $product->id }}"
                                    data-product-name="{{ $product->name }}">
                                <i class="bi bi-cart-plus"></i> Keranjang
                            </button>
                            @else
                            <button class="btn btn-secondary btn-sm flex-fill" disabled>
                                <i class="bi bi-x-circle"></i> Habis
                            </button>
                            @endif
                        @elseif(Auth::user()->isAdmin())
                            <a href="{{ route('products.edit', $product->id) }}"
                               class="btn btn-warning btn-sm flex-fill">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm flex-fill">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center align-items-center mt-4">
    <div class="btn-group" role="group">
        @if ($products->onFirstPage())
            <button type="button" class="btn btn-outline-secondary" disabled>
                <i class="bi bi-chevron-left"></i> Sebelumnya
            </button>
        @else
            <a href="{{ $products->previousPageUrl() }}" class="btn btn-outline-primary">
                <i class="bi bi-chevron-left"></i> Sebelumnya
            </a>
        @endif

        <button type="button" class="btn btn-outline-secondary" disabled>
            Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}
        </button>

        @if ($products->hasMorePages())
            <a href="{{ $products->nextPageUrl() }}" class="btn btn-outline-primary">
                Selanjutnya <i class="bi bi-chevron-right"></i>
            </a>
        @else
            <button type="button" class="btn btn-outline-secondary" disabled>
                Selanjutnya <i class="bi bi-chevron-right"></i>
            </button>
        @endif
    </div>
</div>

<div class="text-center mt-3">
    <small class="text-muted">Menampilkan {{ $products->count() }} dari {{ $products->total() }} produk</small>
</div>

@else
<div class="text-center py-5">
    <div class="mb-3">
        <i class="bi bi-inbox" style="font-size: 4rem; color: #d1d5db;"></i>
    </div>
    <h4 class="text-muted">Tidak ada produk ditemukan</h4>
    <p class="text-muted">Coba ubah filter pencarian Anda</p>
    <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">
        <i class="bi bi-arrow-clockwise"></i> Reset Filter
    </a>
</div>
@endif

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add to Cart AJAX
    const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');

    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const productName = this.getAttribute('data-product-name');
            const originalHTML = this.innerHTML;

            // Disable button and show loading
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menambah...';

            // Send AJAX request
            console.log('Sending request to:', `{{ url('/cart/add') }}/${productId}`);

            fetch(`{{ url('/cart/add') }}/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    quantity: 1
                })
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response ok:', response.ok);

                if (!response.ok) {
                    return response.text().then(text => {
                        console.error('Error response:', text);
                        try {
                            const json = JSON.parse(text);
                            return Promise.reject(json);
                        } catch (e) {
                            return Promise.reject({message: 'Server error: ' + response.status});
                        }
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showToast('success', `${productName} berhasil ditambahkan ke keranjang!`);

                    // Update cart badge if exists
                    const cartBadge = document.querySelector('.cart-badge');
                    if (cartBadge && data.cart_count) {
                        cartBadge.textContent = data.cart_count;
                        cartBadge.style.display = 'inline-block';
                    }

                    // Change button to success state temporarily
                    this.classList.remove('btn-success');
                    this.classList.add('btn-primary');
                    this.innerHTML = '<i class="bi bi-check-circle"></i> Ditambahkan';

                    setTimeout(() => {
                        this.innerHTML = originalHTML;
                        this.classList.remove('btn-primary');
                        this.classList.add('btn-success');
                        this.disabled = false;
                    }, 2000);
                } else {
                    showToast('error', data.message || 'Gagal menambahkan produk');
                    this.innerHTML = originalHTML;
                    this.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const errorMessage = error.message || 'Terjadi kesalahan. Silakan coba lagi.';
                showToast('error', errorMessage);
                this.innerHTML = originalHTML;
                this.disabled = false;
            });
        });
    });

    function showToast(type, message) {
        const container = document.querySelector('.toast-container');
        const toast = document.createElement('div');
        toast.className = `custom-toast ${type}`;

        const icon = type === 'success' ?
            '<i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>' :
            '<i class="bi bi-x-circle-fill text-danger fs-4 me-3"></i>';

        toast.innerHTML = `
            ${icon}
            <div class="flex-fill">
                <div class="fw-bold">${type === 'success' ? 'Berhasil!' : 'Gagal!'}</div>
                <div class="text-muted small">${message}</div>
            </div>
            <button type="button" class="btn-close ms-3" onclick="this.parentElement.remove()"></button>
        `;

        container.appendChild(toast);

        // Auto remove after 5 seconds
        setTimeout(() => {
            toast.remove();
        }, 5000);
    }
});
</script>
@endsection
