
@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h3 style="color:#29231F;">Kelola Kategori</h3>
    <p style="color:#777;">Kelola kategori buku yang tersedia di toko.</p>

    <form method="POST" action="/admin/categories" class="row g-2 mb-4">
        @csrf
        <div class="col-md-5">
            <input name="name" class="form-control" placeholder="Masukkan nama kategori baru" required>
        </div>
        <div class="col-auto">
            <button class="btn text-white px-4" style="background:#4F2E24;">Tambah</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead style="background:#29231F; color:white;">
                <tr>
                    <th style="width:40%;">Nama Kategori</th>
                    <th style="width:20%;">Jumlah Buku</th>
                    <th style="width:40%;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($categories as $c)
                    <tr>
                        <td>{{ $c->name }}</td>
                        <td>{{ $c->books_count }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <form method="POST" action="/admin/categories/{{ $c->id }}" class="d-flex gap-2 flex-grow-1">
                                    @csrf
                                    @method('PUT')

                                    <input name="name" value="{{ $c->name }}" class="form-control form-control-sm">

                                    <button class="btn btn-sm btn-success text-white">
                                        Update
                                    </button>
                                </form>

                                <form method="POST" action="/admin/categories/{{ $c->id }}">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection
