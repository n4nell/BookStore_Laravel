@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h3 style="color:#29231F;">Admin Dashboard</h3>
    <p style="color:#777;">Selamat datang di halaman admin BookStore.</p>

    <div class="row mt-4">

        <div class="col-md-4 mb-3">
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-body">
                    <h4 style="color:#4F2E24;">{{ $bookCount }}</h4>
                    <p class="mb-0">Total Buku</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-body">
                    <h4 style="color:#4F2E24;">{{ $orderCount }}</h4>
                    <p class="mb-0">Total Pesanan</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-body">
                    <h4 style="color:#4F2E24;">{{ $pendingCount }}</h4>
                    <p class="mb-0">Pesanan Aktif</p>
                </div>
            </div>
        </div>

    </div>

    <h5 class="mt-4 mb-3" style="color:#29231F;">Menu Admin</h5>

    <div class="list-group">
        <a href="/admin/categories" class="list-group-item list-group-item-action">
            Kelola Kategori
        </a>
        <a href="/admin/books" class="list-group-item list-group-item-action">
            Kelola Buku
        </a>
        <a href="/admin/orders" class="list-group-item list-group-item-action">
            List Pesanan
        </a>
    </div>

</div>

@endsection
