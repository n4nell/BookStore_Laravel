
@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h3 style="color:#29231F;">Kelola Buku</h3>
    <p style="color:#777;">Kelola data buku yang tersedia di toko.</p>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header" style="background:#795548; color:#fff;">
            Tambah Buku
        </div>

        <div class="card-body" style="background:#FFFFFF;">
            <form method="POST" action="/admin/books">
                @csrf

                <div class="row g-3">
                    <div class="col-md-3">
                        <select name="category_id" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <input name="title" class="form-control" placeholder="Judul buku" required>
                    </div>

                    <div class="col-md-2">
                        <input name="author" class="form-control" placeholder="Penulis" required>
                    </div>

                    <div class="col-md-2">
                        <input name="price" type="number" min="0" class="form-control" placeholder="Harga" required>
                    </div>

                    <div class="col-md-2">
                        <input name="stock" type="number" min="0" class="form-control" placeholder="Stok" required>
                    </div>

                    <div class="col-md-10">
                        <textarea name="synopsis" class="form-control" rows="2" placeholder="Sinopsis buku..."></textarea>
                    </div>

                    <div class="col-md-2 d-flex align-items-start">
                        <button class="btn text-white w-100" style="background:#795548;">
                            + Tambah Buku
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">

            <thead style="background:#D7C2AE; color:#29231F;">
                <tr>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th style="width:180px;">Aksi</th>
                </tr>
            </thead>

            <tbody style="background:#FFFFFF; color:#29231F;">
                @foreach($books as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category->name ?? '-' }}</td>
                        <td>Rp {{ number_format($book->price) }}</td>
                        <td>{{ $book->stock }}</td>

                        <td>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-success text-white"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#edit{{ $book->id }}">
                                    Edit
                                </button>

                                <form method="POST" action="/admin/books/{{ $book->id }}">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <tr class="collapse" id="edit{{ $book->id }}">
                        <td colspan="6" style="background:#F8F5EF;">
                            <form method="POST" action="/admin/books/{{ $book->id }}">
                                @csrf
                                @method('PUT')

                                <div class="row g-2">
                                    <div class="col-md-3">
                                        <select name="category_id" class="form-select form-select-sm" required>
                                            @foreach($categories as $c)
                                                <option value="{{ $c->id }}" @selected($book->category_id == $c->id)>
                                                    {{ $c->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <input name="title" value="{{ $book->title }}" class="form-control form-control-sm" placeholder="Judul" required>
                                    </div>

                                    <div class="col-md-2">
                                        <input name="author" value="{{ $book->author }}" class="form-control form-control-sm" placeholder="Penulis" required>
                                    </div>

                                    <div class="col-md-2">
                                        <input name="price" type="number" min="0" value="{{ $book->price }}" class="form-control form-control-sm" placeholder="Harga" required>
                                    </div>

                                    <div class="col-md-2">
                                        <input name="stock" type="number" min="0" value="{{ $book->stock }}" class="form-control form-control-sm" placeholder="Stok" required>
                                    </div>

                                    <div class="col-12">
                                        <textarea name="synopsis" class="form-control form-control-sm" rows="2" placeholder="Sinopsis">{{ $book->synopsis }}</textarea>
                                    </div>

                                    <div class="col-12">
                                        <button class="btn btn-sm text-white px-4" style="background:#795548;">
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>

</div>

@endsection
