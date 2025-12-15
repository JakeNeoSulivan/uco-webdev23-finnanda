@extends('layouts.app')

@section('title', 'Daftar Pesanan')

@section('content')
<div class="row">
    <div class="col-md-12">
        @if(Auth::user()->isAdmin())
            <h2 class="mb-4">Semua Transaksi Pelanggan</h2>
        @else
            <h2 class="mb-4">Daftar Pesanan Saya</h2>
        @endif

        @if($orders->isEmpty())
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                @if(Auth::user()->isAdmin())
                    Belum ada transaksi dari pelanggan.
                @else
                    Anda belum memiliki pesanan.
                    <a href="{{ route('products.index') }}" class="alert-link">Belanja sekarang</a>
                @endif
            </div>
        @else
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No. Pesanan</th>
                                    @if(Auth::user()->isAdmin())
                                        <th>Pelanggan</th>
                                    @endif
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Metode Pembayaran</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr>
                                    <td><strong>#{{ $order->id }}</strong></td>
                                    @if(Auth::user()->isAdmin())
                                        <td>
                                            <i class="bi bi-person"></i> {{ $order->user->name }}<br>
                                            <small class="text-muted">{{ $order->user->email }}</small>
                                        </td>
                                    @endif
                                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                    <td>
                                        @if($order->payment_method == 'transfer_bank')
                                            <span class="badge bg-primary">Transfer Bank</span>
                                        @elseif($order->payment_method == 'cod')
                                            <span class="badge bg-success">COD</span>
                                        @else
                                            <span class="badge bg-info">E-Wallet</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($order->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($order->status == 'processing')
                                            <span class="badge bg-info">Diproses</span>
                                        @elseif($order->status == 'completed')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-danger">Dibatalkan</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
