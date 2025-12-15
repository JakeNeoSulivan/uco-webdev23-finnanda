@extends('layouts.app')

@section('title', $product->name)

@section('content')
<style>
    .product-detail-container {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }
    .product-image-section {
        background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
        padding: 60px 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 400px;
        position: relative;
    }
    .product-image-section i {
        font-size: 8rem;
        color: #667eea;
        opacity: 0.3;
    }
    .category-badge-large {
        position: absolute;
        top: 20px;
        left: 20px;
        background: white;
        padding: 8px 20px;
        border-radius: 25px;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .stock-indicator {
        position: absolute;
        top: 20px;
        right: 20px;
        padding: 8px 20px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .product-info-section {
        padding: 40px;
    }
    .product-name-large {
        font-size: 2rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 16px;
    }
    .product-price-large {
        font-size: 2.5rem;
        font-weight: 800;
        color: #667eea;
        margin-bottom: 24px;
    }
    .product-description-text {
        font-size: 1rem;
        color: #4b5563;
        line-height: 1.8;
        margin-bottom: 32px;
    }
    .quantity-selector {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
    }
    .quantity-btn {
        width: 40px;
        height: 40px;
        border: 2px solid #667eea;
        background: white;
        color: #667eea;
        border-radius: 8px;
        font-size: 1.2rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
    }
    .quantity-btn:hover {
        background: #667eea;
        color: white;
    }
    .quantity-input {
        width: 80px;
        height: 40px;
        text-align: center;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
    }
    .btn-add-to-cart-large {
        width: 100%;
        padding: 16px;
        font-size: 1.1rem;
        font-weight: 700;
        border-radius: 12px;
        transition: all 0.3s;
    }
    .btn-add-to-cart-large:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }
    .info-box {
        background: #f9fafb;
        border-radius: 12px;
        padding: 20px;
        margin-top: 24px;
    }
    .info-item {
        display: flex;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #e5e7eb;
    }
    .info-item:last-child {
        border-bottom: none;
    }
    .info-item i {
        font-size: 1.5rem;
        color: #667eea;
        margin-right: 16px;
        width: 30px;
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
    .breadcrumb-custom {
        background: transparent;
        padding: 0;
        margin-bottom: 24px;
    }
    .breadcrumb-custom .breadcrumb-item a {
        color: #667eea;
        text-decoration: none;
    }
</style>

<!-- Toast Container -->
<div class="toast-container"></div>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-custom">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Produk</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
    </ol>
</nav>

<div class="product-detail-container">
    <div class="row g-0">
        <!-- Product Image Section -->
        <div class="col-lg-5">
            <div class="product-image-section">
                <i class="bi bi-box-seam"></i>
                <div class="category-badge-large bg-primary text-white">
                    <i class="bi bi-tag"></i> {{ $product->category ? $product->category->name : 'Umum' }}
                </div>
                @if($product->stock > 0)
                    <div class="stock-indicator bg-success text-white">
                        <i class="bi bi-check-circle"></i> {{ $product->stock }} Unit Tersedia
                    </div>
                @else
                    <div class="stock-indicator bg-danger text-white">
                        <i class="bi bi-x-circle"></i> Stok Habis
                    </div>
                @endif
            </div>
        </div>

        <!-- Product Info Section -->
        <div class="col-lg-7">
            <div class="product-info-section">
                <h1 class="product-name-large">{{ $product->name }}</h1>
                <div class="product-price-large">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                <p class="product-description-text">{{ $product->description }}</p>

                @auth
                    @if(Auth::user()->isCustomer())
                        @if($product->stock > 0)
                        <!-- Quantity Selector -->
                        <div class="quantity-selector">
                            <label style="font-weight: 600; color: #4b5563;">Jumlah:</label>
                            <button type="button" class="quantity-btn" id="decreaseBtn">−</button>
                            <input type="number" class="quantity-input" id="quantityInput" value="1" min="1" max="{{ $product->stock }}" readonly>
                            <button type="button" class="quantity-btn" id="increaseBtn">+</button>
                            <span class="text-muted">Maks. {{ $product->stock }}</span>
                        </div>

                        <!-- Add to Cart Button -->
                        <button type="button" class="btn btn-success btn-add-to-cart-large" id="addToCartBtn" data-product-id="{{ $product->id }}">
                            <i class="bi bi-cart-plus fs-5"></i> Tambah ke Keranjang
                        </button>

                        <!-- Buy Now Button -->
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-primary btn-add-to-cart-large mt-3">
                            <i class="bi bi-bag-check fs-5"></i> Lihat Keranjang
                        </a>
                        @else
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle"></i> Maaf, produk ini sedang habis stok.
                        </div>
                        @endif
                    @elseif(Auth::user()->isAdmin())
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-add-to-cart-large">
                            <i class="bi bi-pencil fs-5"></i> Edit Produk
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-add-to-cart-large">
                        <i class="bi bi-box-arrow-in-right fs-5"></i> Login untuk Berbelanja
                    </a>
                @endauth

                <!-- Product Info Box -->
                <div class="info-box">
                    <div class="info-item">
                        <i class="bi bi-truck"></i>
                        <div>
                            <strong>Pengiriman Cepat</strong>
                            <div class="text-muted small">Gratis ongkir untuk pembelian di atas Rp 100.000</div>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-shield-check"></i>
                        <div>
                            <strong>Garansi 100% Original</strong>
                            <div class="text-muted small">Produk dijamin asli dan berkualitas</div>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-arrow-repeat"></i>
                        <div>
                            <strong>Mudah Dikembalikan</strong>
                            <div class="text-muted small">Pengembalian mudah dalam 7 hari</div>
                        </div>
                    </div>
                </div>

                <!-- Back Button -->
                <div class="mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Products Section (Optional) -->
<div class="mt-5">
    <h3 class="mb-4">Produk Lainnya</h3>
    <div class="row g-3">
        @php
        $relatedProducts = \App\Models\Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();
        @endphp

        @foreach($relatedProducts as $related)
        <div class="col-lg-3 col-md-4 col-sm-6">
            <a href="{{ route('products.show', $related->id) }}" class="text-decoration-none">
                <div class="card h-100 border-0 shadow-sm" style="transition: all 0.3s;">
                    <div class="card-body text-center">
                        <i class="bi bi-box-seam text-primary" style="font-size: 3rem;"></i>
                        <h6 class="mt-3">{{ Str::limit($related->name, 40) }}</h6>
                        <p class="text-primary fw-bold">Rp {{ number_format($related->price, 0, ',', '.') }}</p>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantityInput = document.getElementById('quantityInput');
    const decreaseBtn = document.getElementById('decreaseBtn');
    const increaseBtn = document.getElementById('increaseBtn');
    const addToCartBtn = document.getElementById('addToCartBtn');
    const maxStock = {{ $product->stock }};

    // Quantity Controls
    if (decreaseBtn) {
        decreaseBtn.addEventListener('click', function() {
            let currentValue = parseInt(quantityInput.value);
            if (currentValue > 1) {
                quantityInput.value = currentValue - 1;
            }
        });
    }

    if (increaseBtn) {
        increaseBtn.addEventListener('click', function() {
            let currentValue = parseInt(quantityInput.value);
            if (currentValue < maxStock) {
                quantityInput.value = currentValue + 1;
            }
        });
    }

    // Add to Cart AJAX
    if (addToCartBtn) {
        addToCartBtn.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const quantity = parseInt(quantityInput.value);
            const originalHTML = this.innerHTML;

            // Disable button and show loading
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menambahkan...';

            // Send AJAX request
            fetch(`{{ url('/cart/add') }}/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    quantity: quantity
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => Promise.reject(err));
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showToast('success', `${quantity} produk berhasil ditambahkan ke keranjang!`);

                    // Update cart badge if exists
                    const cartBadge = document.querySelector('.cart-badge');
                    if (cartBadge && data.cart_count) {
                        cartBadge.textContent = data.cart_count;
                        cartBadge.style.display = 'inline-block';
                    }

                    // Change button to success state
                    this.classList.remove('btn-success');
                    this.classList.add('btn-primary');
                    this.innerHTML = '<i class="bi bi-check-circle fs-5"></i> Berhasil Ditambahkan!';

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
    }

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
