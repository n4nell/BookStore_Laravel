
@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h3 class="mb-4" style="color:#29231F;">🛒 Keranjang Belanja</h3>

    <style>
        .payment-option {
            flex: 1;
            padding: 10px;
            border: 1px solid #795548;
            border-radius: 6px;
            color: #795548;
            background: white;
            text-align: center;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-check:checked + .payment-option {
            background: #795548;
            color: white;
        }
    </style>

    @if(count($books))
        <div class="row g-4">

            <div class="col-lg-7">
                @php $total = 0; @endphp

                @foreach($books as $book)
                    @php
                        $qty = $cart[$book->id];
                        $sub = $book->price * $qty;
                        $total += $sub;
                    @endphp

                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body d-flex flex-wrap gap-3 align-items-center">

                            <div class="rounded d-flex align-items-center justify-content-center"
                                 style="width:60px;height:80px;background:#D7C2AE;font-size:26px;">
                                📖
                            </div>

                            <div class="flex-grow-1">
                                <h6 class="mb-1" style="color:#29231F;">{{ $book->title }}</h6>
                                <small class="text-muted">{{ $book->author }}</small>
                                <div class="fw-semibold mt-1" style="color:#795548;">
                                    Rp {{ number_format($book->price) }}
                                </div>
                            </div>

                            <form method="POST" action="/cart/{{ $book->id }}/qty"
                                  class="d-flex gap-1 align-items-center">
                                @csrf
                                <input type="number" name="qty" value="{{ $qty }}" min="1"
                                       class="form-control form-control-sm text-center"
                                       style="width:65px;">
                                <button class="btn btn-sm text-white" style="background:#795548;">✓</button>
                            </form>

                            <div class="text-end">
                                <div class="fw-bold" style="color:#29231F;">
                                    Rp {{ number_format($sub) }}
                                </div>
                                <small class="text-muted">Subtotal</small>
                            </div>

                            <form method="POST" action="/cart/{{ $book->id }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">✕</button>
                            </form>

                        </div>
                    </div>
                @endforeach

                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <span class="fw-semibold" style="color:#29231F;">Total Pembayaran</span>
                        <span class="fw-bold fs-5" style="color:#795548;">
                            Rp {{ number_format($total) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">

                    <div class="card-header py-3" style="background:#D7C2AE;color:#29231F;">
                        <h6 class="mb-0">Detail Pengiriman & Pembayaran</h6>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="/checkout" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Nama Penerima</label>
                                <input name="name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="address" class="form-control" rows="2" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">No. HP</label>
                                <input name="phone" class="form-control"
                                       placeholder="08xxxxxxxxxx"
                                       pattern="[0-9]{10,15}" required>
                            </div>

                            <label class="form-label fw-semibold">Metode Pembayaran</label>

                            <div class="d-flex gap-2 mb-3">
                                <input type="radio" class="btn-check" name="payment_method"
                                       id="cod" value="cod" checked onchange="toggleEwallet()">
                                <label class="payment-option" for="cod">COD</label>

                                <input type="radio" class="btn-check" name="payment_method"
                                       id="ewallet" value="ewallet" onchange="toggleEwallet()">
                                <label class="payment-option" for="ewallet">QRIS</label>
                            </div>

                            <div class="small mb-3" id="payment-info" style="color:#795548;">
                                💵 Bayar saat kurir mengantar buku.
                            </div>

                            <div id="ewallet-box" style="display:none">
                                <div class="border rounded p-3 mb-3 text-center" style="background:#F8F5EF;">
                                    <img src="/qr.svg" alt="QR" width="140" height="140" class="mb-2">
                                    <p class="mb-1 small">
                                        Scan QRIS di atas, transfer <b>Rp {{ number_format($total) }}</b>.
                                    </p>
                                    <p class="mb-0 small text-muted">Lalu upload bukti di bawah.</p>
                                </div>

                                <label class="form-label small fw-semibold">Bukti Transfer</label>
                                <input type="file" name="proof" id="proof"
                                       class="form-control mb-3" accept="image/*">
                            </div>

                            <button class="btn text-white w-100" style="background:#795548;">
                                Pesan Sekarang
                            </button>

                        </form>
                    </div>
                </div>
            </div>

        </div>

        <script>
            function toggleEwallet() {
                const ew = document.getElementById('ewallet').checked;

                document.getElementById('ewallet-box').style.display = ew ? '' : 'none';
                document.getElementById('proof').required = ew;

                document.getElementById('payment-info').innerHTML = ew
                    ? '💳 Scan QRIS, upload bukti, lalu diverifikasi admin.'
                    : '💵 Bayar saat kurir mengantar buku.';
            }
        </script>

    @else
        <div class="card border-0 shadow-sm text-center p-5">
            <div style="font-size:60px;">🛒</div>
            <h5 class="mt-3" style="color:#29231F;">Keranjang kamu kosong</h5>
            <p class="text-muted">Yuk, temukan buku favoritmu!</p>
            <a href="/" class="btn text-white mx-auto px-4" style="background:#795548;">
                Lihat Buku
            </a>
        </div>
    @endif

</div>

@endsection
