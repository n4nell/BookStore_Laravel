@extends('layouts.app')

@section('content')
<a href="/" class="btn btn-sm btn-brown-outline mb-3">&larr; Kembali ke Daftar Buku</a>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <div class="row g-4">
            {{-- "Sampul" buku --}}
            <div class="col-md-3 text-center">
                <div class="rounded d-flex align-items-center justify-content-center"
                     style="height:280px; background:linear-gradient(145deg,#4f2e24,#7b4a3a); color:#fff;">
                    <div>
                        <div style="font-size:64px;">📖</div>
                        <h5 class="mt-2 mb-0 px-2">{{ $book->title }}</h5>
                        <small>{{ $book->author }}</small>
                    </div>
                </div>
                <p class="small text-muted mt-2">{{ $book->category->name }}</p>
            </div>

            {{-- Info --}}
            <div class="col-md-9">
                <h3 class="mb-1">{{ $book->title }}</h3>
                <p class="text-muted mb-3">oleh <b>{{ $book->author }}</b></p>

                <div class="row mb-3">
                    <div class="col-4">
                        <div class="border rounded p-2 text-center">
                            <div class="fw-bold fs-5" style="color:#4f2e24;">Rp {{ number_format($book->price) }}</div>
                            <small class="text-muted">Harga</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border rounded p-2 text-center">
                            <div class="fw-bold fs-5" style="color:#4f2e24;">{{ $book->stock }}</div>
                            <small class="text-muted">Stok</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border rounded p-2 text-center">
                            <div class="fw-bold fs-5" style="color:#4f2e24;">{{ $book->category->name }}</div>
                            <small class="text-muted">Kategori</small>
                        </div>
                    </div>
                </div>

                <h5 style="color:#4f2e24;">Sinopsis</h5>
                <p style="white-space:pre-line; text-align:justify;">{{ $book->synopsis ?: 'Sinopsis belum tersedia.' }}</p>

                @auth
                    <form method="POST" action="/cart/{{ $book->id }}" class="mt-3">
                        @csrf
                        <button class="btn btn-brown px-4" @disabled($book->stock < 1)>
                            {{ $book->stock < 1 ? 'Stok Habis' : '🛒 Add to Cart' }}
                        </button>
                    </form>
                @else
                    <a href="/login" class="btn btn-brown-outline px-4 mt-3">Login untuk Beli</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
