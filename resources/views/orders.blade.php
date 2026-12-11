@extends('layouts.app')

@php
    $badge = ['pending' => 'warning', 'awaiting_proof' => 'secondary', 'verifying' => 'info', 'paid' => 'primary', 'completed' => 'success'];
@endphp

@section('content')

<div class="container mt-4">

    <h3 class="mb-4" style="color:#29231F;">Pesanan Saya</h3>

    @forelse($orders as $order)
        <div class="card border-0 shadow-sm mb-3">

            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2"
                 style="background:#D7C2AE;color:#29231F;">
                <span>
                    <b>Pesanan #{{ $order->id }}</b>
                    <small class="ms-2">{{ $order->created_at->format('d M Y') }}</small>
                </span>

                <span>
                    <span class="badge bg-light text-dark">{{ $order->payment_method == 'ewallet' ? 'QRIS' : strtoupper($order->payment_method) }}</span>
                    <span class="badge bg-{{ $badge[$order->status] ?? 'dark' }}">
                        {{ strtoupper(str_replace('_', ' ', $order->status)) }}
                    </span>
                </span>
            </div>

            <div class="card-body">

                @foreach($order->items as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $item->book->title }} x {{ $item->qty }}</span>
                        <span>Rp {{ number_format($item->price * $item->qty) }}</span>
                    </div>
                @endforeach

                <hr>

                <div class="d-flex justify-content-between fw-bold">
                    <span>Total</span>
                    <span style="color:#795548;">Rp {{ number_format($order->total) }}</span>
                </div>

                @if($order->payment_method == 'ewallet' && $order->status == 'verifying')
                    <div class="alert alert-info mt-3 mb-2">
                        Bukti transfer terkirim, menunggu verifikasi admin.
                    </div>
                    <a href="/storage/{{ $order->proof }}" target="_blank" class="small" style="color:#795548;">Lihat Bukti Transfer</a>
                @endif

                @if($order->payment_method == 'ewallet' && $order->status == 'awaiting_proof')
                    <div class="alert alert-warning mt-3 mb-2">
                        Bukti transfer ditolak admin. Silakan upload ulang bukti pembayaran.
                    </div>

                    <div class="d-flex gap-3 align-items-center flex-wrap">
                        <img src="/qr.svg" alt="QR Pembayaran" width="120" height="120" class="border rounded">

                        <form method="POST" action="/orders/{{ $order->id }}/proof" enctype="multipart/form-data" class="flex-grow-1">
                            @csrf
                            <input type="file" name="proof" class="form-control" accept="image/*" required>
                            <button class="btn btn-sm text-white mt-2" style="background:#795548;">Upload Ulang Bukti</button>
                        </form>
                    </div>
                @endif

                @if($order->payment_method == 'cod' && $order->status == 'pending')
                    <p class="text-muted mt-3 mb-0 small">
                        Pembayaran dilakukan saat kurir mengantarkan buku.
                    </p>
                @endif

            </div>
        </div>

    @empty
        <div class="card border-0 shadow-sm text-center p-4">
            <h5 style="color:#29231F;">Belum Ada Pesanan</h5>
            <p class="text-muted mb-3">Pesanan kamu akan muncul di sini.</p>
            <a href="/" class="btn btn-sm text-white mx-auto" style="background:#795548;">Cari Buku</a>
        </div>
    @endforelse

</div>

@endsection