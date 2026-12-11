@extends('layouts.app')

@section('content')
    <h3 class="mb-3">Daftar Buku</h3>

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul / penulis...">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><button class="btn w-100" style="background-color: #4f2e24; color: white;">Cari</button></div>
    </form>

    <div class="row">
        @forelse($books as $book)
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h6 class="card-title">{{ $book->title }}</h6>
                        <p class="mb-1 text-muted small">{{ $book->author }}</p>
                        <span class="badge bg-secondary">{{ $book->category->name }}</span>
                        <p class="fw-bold mt-2">Rp {{ number_format($book->price) }}</p>
                        <span class="small text-muted">Stok: {{ $book->stock }}</span>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <div class="d-flex gap-1">
                            <a href="/books/{{ $book->id }}" class="btn btn-sm btn-brown-outline w-50">Detail</a>
                            @auth
                                <form method="POST" action="/cart/{{ $book->id }}" class="w-50">
                                    @csrf
                                    <button class="btn btn-sm btn-brown w-100" @disabled($book->stock < 1)>Add to Cart</button>
                                </form>
                            @else
                                <a href="/login" class="btn btn-sm btn-brown-outline w-50">Login untuk Beli</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p>Buku tidak ditemukan.</p>
        @endforelse
    </div>
@endsection
