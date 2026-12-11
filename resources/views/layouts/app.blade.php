<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#F5EFE6;">

<nav class="navbar navbar-expand-lg navbar-dark" style="background:#4f2e24;">
    <div class="container">
        <a class="navbar-brand" href="{{ auth()->check() && auth()->user()->is_admin ? '/admin' : '/' }}">BookStore</a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                @auth
                    @if(auth()->user()->is_admin)
                        <li class="nav-item"><a class="nav-link" href="/admin">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="/admin/categories">Kategori</a></li>
                        <li class="nav-item"><a class="nav-link" href="/admin/books">Buku</a></li>
                        <li class="nav-item"><a class="nav-link" href="/admin/orders">Pesanan</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="/">Buku</a></li>
                        <li class="nav-item"><a class="nav-link" href="/about">About Us</a></li>
                        <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
                        <li class="nav-item"><a class="nav-link" href="/orders">Pesanan Saya</a></li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav align-items-lg-center">
                @auth
                    @if(!auth()->user()->is_admin)
                        <li class="nav-item">
                            <a class="nav-link" href="/cart">🛒 Keranjang ({{ count(session('cart', [])) }})</a>
                        </li>
                    @endif

                    <li class="nav-item ms-lg-3">
                        <form method="POST" action="{{ auth()->user()->is_admin ? '/admin/logout' : '/logout' }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-light">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-sm btn-outline-light" href="/register">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>