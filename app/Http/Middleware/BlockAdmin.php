<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Admin dilarang mengakses halaman user (belanja, keranjang, pesanan)
class BlockAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->user()?->is_admin) {
            return redirect('/admin');
        }

        return $next($request);
    }
}
