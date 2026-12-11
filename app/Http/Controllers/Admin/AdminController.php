<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'bookCount' => \App\Models\Book::count(),
            'orderCount' => Order::count(),
            'pendingCount' => Order::whereIn('status', ['pending', 'awaiting_proof', 'verifying'])->count(),
        ]);
    }

    public function orders()
    {
        return view('admin.orders', ['orders' => Order::with(['user', 'items.book'])->latest()->get()]);
    }

    // COD: admin konfirmasi uang sudah DITERIMA saat buku diantar (anti-tipu)
    public function confirmPayment(Order $order)
    {
        if ($order->payment_method === 'cod' && $order->status === 'pending') {
            $order->update(['status' => 'paid']);
        }

        return back()->with('success', 'Pembayaran COD diterima.');
    }

    // Verifikasi bukti transfer e-wallet: diterima
    public function verify(Order $order)
    {
        $order->update(['status' => 'paid']);

        return back()->with('success', 'Bukti pembayaran diverifikasi.');
    }

    // Verifikasi bukti: ditolak, user upload ulang
    public function reject(Order $order)
    {
        if ($order->proof) {
            \Storage::disk('public')->delete($order->proof);
            $order->update(['proof' => null, 'status' => 'awaiting_proof']);
        }

        return back()->with('success', 'Bukti ditolak, user diminta upload ulang.');
    }

    // COD: buku sudah dikirim & dibayar ditempat, atau e-wallet sudah terkirim
    public function complete(Order $order)
    {
        $order->update(['status' => 'completed']);

        return back();
    }
}
