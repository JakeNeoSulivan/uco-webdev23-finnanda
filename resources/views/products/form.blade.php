@extends('layouts.app')

@section('title', isset($product) ? 'Edit Produk' : 'Tambah Produk')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">
                    @if(isset($product))
                        <i class="bi bi-pencil-square"></i> Edit Produk
                    @else
                        <i class="bi bi-plus-circle"></i> Tambah Produk Baru
                    @endif
                </h3>
            </div>
            <div class="card-body">
                <form action="{{ isset($product) ? route('products.update', $product->id) : route('products.store') }}" 
                      method="POST">
                    @csrf
                    
                    <x-form-input 
                        label="Nama Produk" 
                        name="name" 
                        type="text"
                        :value="$product->name ?? ''"
                        :required="true"
                    />
                    
                    <x-form-input 
                        label="Deskripsi Produk" 
                        name="description" 
                        type="textarea"
                        :value="$product->description ?? ''"
                        :required="true"
                    />
                    
                    <x-form-input
                        label="Harga (Rp)"
                        name="price"
                        type="number"
                        :value="$product->price ?? ''"
                        :required="true"
                    />

                    <x-form-input
                        label="Stock"
                        name="stock"
                        type="number"
                        :value="$product->stock ?? 0"
                        :required="false"
                    />

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">Pilih Kategori</option>
                            @foreach(\App\Models\Category::all() as $category)
                                <option value="{{ $category->id }}"
                                    {{ (isset($product) && $product->category_id == $category->id) ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-save"></i> {{ isset($product) ? 'Update Produk' : 'Simpan Produk' }}
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary btn-lg">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection