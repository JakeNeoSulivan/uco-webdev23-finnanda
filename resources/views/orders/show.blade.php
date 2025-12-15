@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="row">
    <div class="col-md-8">
        <h2 class="mb-4">Detail Pesanan #{{ $order->id }}</h2>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Informasi Pesanan</h5>
                @if($order->status == 'pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                @elseif($order->status == 'processing')
                    <span class="badge bg-info">Diproses</span>
                @elseif($order->status == 'completed')
                    <span class="badge bg-success">Selesai</span>
                @else
                    <span class="badge bg-danger">Dibatalkan</span>
                @endif
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>No. Pesanan:</strong><br>
                        #{{ $order->id }}
                    </div>
                    <div class="col-md-6">
                        <strong>Tanggal Pesanan:</strong><br>
                        {{ $order->created_at->format('d M Y H:i') }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Metode Pembayaran:</strong><br>
                        @if($order->payment_method == 'transfer_bank')
                            Transfer Bank
                        @elseif($order->payment_method == 'cod')
                            Cash on Delivery (COD)
                        @else
                            E-Wallet
                        @endif
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong><br>
                        @if($order->status == 'pending')
                            Menunggu Pembayaran
                        @elseif($order->status == 'processing')
                            Sedang Diproses
                        @elseif($order->status == 'completed')
                            Pesanan Selesai
                        @else
                            Pesanan Dibatalkan
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <strong>Alamat Pengiriman:</strong><br>
                    {{ $order->shipping_address }}
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Detail Produk</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->product->name }}</strong><br>
                                    <small class="text-muted">{{ Str::limit($item->product->description, 50) }}</small>
                                </td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-primary">
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Pesanan
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Ringkasan Pembayaran</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Biaya Admin:</span>
                    <span>Rp 0</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total:</strong>
                    <strong class="text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        @if($order->status == 'pending' && $order->payment_method == 'transfer_bank')
        <div class="card mt-3">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Menunggu Pembayaran</h6>
            </div>
            <div class="card-body">
                <p class="small mb-2">Silakan transfer ke:</p>
                <p class="mb-1"><strong>Bank BCA</strong></p>
                <p class="mb-1">No. Rek: <strong>1234567890</strong></p>
                <p class="mb-1">A.n: <strong>Toko Online</strong></p>
                <hr>
                <p class="small text-muted mb-0">Setelah transfer, konfirmasi pembayaran akan diproses oleh admin</p>
            </div>
        </div>
        @endif

        <div class="card mt-3">
            <div class="card-body">
                <h6 class="card-title"><i class="bi bi-info-circle"></i> Informasi</h6>
                <ul class="small mb-0">
                    <li>Simpan nomor pesanan untuk tracking</li>
                    <li>Hubungi customer service jika ada kendala</li>
                    <li>Estimasi pengiriman 2-5 hari kerja</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
