@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Daftar Produk</h1>
    <a href="{{ route('products.create') }}" class="btn btn-success btn-lg">
        <i class="bi bi-plus-circle"></i> Tambah Produk Baru
    </a>
</div>

<!-- Form Pencarian dan Filter -->
<div class="card shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-search"></i> Pencarian & Filter Produk</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('products.index') }}">
            <div class="row g-3">
                <!-- Pencarian -->
                <div class="col-md-4">
                    <label class="form-label">Cari Produk</label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Nama atau deskripsi..."
                           value="{{ request('search') }}">
                </div>

                <!-- Filter Kategori -->
                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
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

                <!-- Sorting -->
                <div class="col-md-4">
                    <label class="form-label">Urutkan Berdasarkan</label>
                    <div class="input-group">
                        <select name="sort_by" class="form-select">
                            <option value="id" {{ request('sort_by') == 'id' ? 'selected' : '' }}>Default</option>
                            <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Nama</option>
                            <option value="price" {{ request('sort_by') == 'price' ? 'selected' : '' }}>Harga</option>
                        </select>
                        <select name="sort_order" class="form-select">
                            <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>A-Z / Murah</option>
                            <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Z-A / Mahal</option>
                        </select>
                    </div>
                </div>

                <!-- Range Harga -->
                <div class="col-md-4">
                    <label class="form-label">Harga Minimum</label>
                    <input type="number" name="min_price" class="form-control"
                           placeholder="0" value="{{ request('min_price') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Harga Maximum</label>
                    <input type="number" name="max_price" class="form-control"
                           placeholder="999999999" value="{{ request('max_price') }}">
                </div>

                <!-- Tombol -->
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Produk -->
<div class="card shadow">
    <div class="card-body">
        @if($products->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th width="50">ID</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th width="150">Harga</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td>
                            <span class="badge bg-info">
                                {{ $product->category ? $product->category->name : 'N/A' }}
                            </span>
                        </td>
                        <td>{{ Str::limit($product->description, 60) }}</td>
                        <td><strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong></td>
                        <td>
                            <a href="{{ route('products.show', $product->id) }}"
                               class="btn btn-sm btn-info"><i class="bi bi-eye"></i> Lihat</a>
                            <a href="{{ route('products.edit', $product->id) }}"
                               class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination Navigation -->
        <div class="d-flex justify-content-center align-items-center mt-4 pt-3 border-top">
            <div class="btn-group" role="group">
                @if ($products->onFirstPage())
                    <button type="button" class="btn btn-outline-secondary" disabled>
                        <i class="bi bi-chevron-left"></i> Previous
                    </button>
                @else
                    <a href="{{ $products->previousPageUrl() }}" class="btn btn-outline-primary">
                        <i class="bi bi-chevron-left"></i> Previous
                    </a>
                @endif

                <button type="button" class="btn btn-outline-secondary" disabled>
                    Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}
                </button>

                @if ($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}" class="btn btn-outline-primary">
                        Next <i class="bi bi-chevron-right"></i>
                    </a>
                @else
                    <button type="button" class="btn btn-outline-secondary" disabled>
                        Next <i class="bi bi-chevron-right"></i>
                    </button>
                @endif
            </div>
        </div>

        <!-- Info -->
        <div class="text-center mt-2">
            <small class="text-muted">Menampilkan {{ $products->count() }} dari {{ $products->total() }} produk</small>
        </div>
        @else
        <div class="alert alert-warning text-center">
            <h5>Tidak ada produk ditemukan</h5>
            <p>Coba ubah kriteria pencarian Anda</p>
        </div>
        @endif
    </div>
</div>
@endsection