@extends('layouts.app')

@php
    $badge = ['pending'=>'warning', 'awaiting_proof'=>'secondary', 'verifying'=>'info', 'paid'=>'primary', 'completed'=>'success'];
@endphp

@section('content')

<h3 class="mb-4" style="color:#29231F;">List Pesanan</h3>

@forelse($orders as $order)
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between flex-wrap gap-2"
             style="background:#D7C2AE;color:#29231F;">
            <span><b>#{{ $order->id }} - {{ $order->user->name }}</b> <small>({{ $order->user->email }})</small></span>
            <span>
                    <span class="badge bg-light text-dark">{{ $order->payment_method == 'ewallet' ? 'QRIS' : strtoupper($order->payment_method) }}</span>
                <span class="badge bg-{{ $badge[$order->status] ?? 'dark' }}">{{ strtoupper(str_replace('_',' ',$order->status)) }}</span>
            </span>
        </div>

        <div class="card-body">
            <p class="small text-muted mb-3">{{ $order->name }} | {{ $order->phone }} | {{ $order->address }}</p>

            @foreach($order->items as $item)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <b>{{ $item->book->title }}</b>
                        <div class="small text-muted">
                            Rp {{ number_format($item->price) }} × {{ $item->qty }}
                        </div>
                    </div>
                    <b style="color:#795548;">
                        Rp {{ number_format($item->price * $item->qty) }}
                    </b>
                </div>
            @endforeach

            <div class="d-flex justify-content-between border-top pt-2 mt-3 mb-3">
                <b>Total Pembayaran</b>
                <b style="color:#795548;">Rp {{ number_format($order->total) }}</b>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                @if($order->payment_method == 'ewallet' && $order->proof)
                    <a href="/storage/{{ $order->proof }}" target="_blank" class="btn btn-sm btn-outline-info">Lihat Bukti Transfer</a>
                @endif

                @if($order->status == 'verifying')
                    <form method="POST" action="/admin/orders/{{ $order->id }}/verify">
                        @csrf <button class="btn btn-sm btn-success">Terima</button>
                    </form>
                    <form method="POST" action="/admin/orders/{{ $order->id }}/reject">
                        @csrf <button class="btn btn-sm btn-danger">Tolak</button>
                    </form>
                @endif

                @if($order->payment_method == 'cod' && $order->status == 'pending')
                    <form method="POST" action="/admin/orders/{{ $order->id }}/confirm">
                        @csrf
                        <button class="btn btn-sm btn-warning" onclick="return confirm('Sudah terima uang dari pembeli?')">Konfirmasi Bayar (COD)</button>
                    </form>
                @endif

                @if($order->status == 'paid')
                    <form method="POST" action="/admin/orders/{{ $order->id }}/complete">
                        @csrf <button class="btn btn-sm text-white" style="background:#795548;">Tandai Selesai</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="card border-0 shadow-sm text-center p-4">
        <h5 style="color:#29231F;">Belum Ada Pesanan</h5>
        <p class="text-muted mb-0">Pesanan pelanggan akan muncul di sini.</p>
    </div>
@endforelse

@endsection