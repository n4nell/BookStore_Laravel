@extends('layouts.app')

@section('content')

<div class="row justify-content-center align-items-center" style="min-height:80vh;">
    <div class="col-md-5">

        <div class="card border-0 shadow-sm">
            <div class="card-header text-center py-3" style="background:#D7C2AE;color:#29231F;">
                <h4 class="mb-0">Login</h4>
            </div>

            <div class="card-body p-4">
                <form method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button class="btn w-100 text-white" style="background:#4f2e24;">
                        Login
                    </button>
                </form>

                <p class="text-center mt-3 mb-0">
                    Belum punya akun? <a href="/register" style="color:#795548;">Daftar</a>
                </p>
            </div>
        </div>

    </div>
</div>

@endsection