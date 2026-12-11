<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function cart(): array
    {
        return session('cart', []);
    }

    public function add(Book $book)
    {
        // Kurangi stok langsung saat masuk keranjang
        if ($book->stock < 1) {
            return back()->with('error', 'Stok habis.');
        }

        $cart = $this->cart();
        $cart[$book->id] = ($cart[$book->id] ?? 0) + 1;
        session(['cart' => $cart]);

        $book->decrement('stock');

        return back()->with('success', 'Buku masuk keranjang.');
    }

    public function index()
    {
        $books = Book::findMany(array_keys($this->cart()));

        return view('cart', ['books' => $books, 'cart' => $this->cart()]);
    }

    public function updateQty(Book $book, Request $request)
    {
        $newQty = $request->validate(['qty' => 'required|integer|min:1'])['qty'];

        $cart  = $this->cart();
        $oldQty = $cart[$book->id] ?? 0;

        if (!$oldQty) {
            return back()->with('error', 'Buku tidak ada di keranjang.');
        }

        $diff = $newQty - $oldQty; // positif = perlu stok lebih, negatif = kembalikan stok

        if ($diff > 0 && $book->stock < $diff) {
            return back()->with('error', 'Stok '.$book->title.' hanya tersisa '.$book->stock.'.');
        }

        $cart[$book->id] = $newQty;
        session(['cart' => $cart]);

        // Sesuaikan stok DB
        if ($diff > 0) {
            $book->decrement('stock', $diff);
        } elseif ($diff < 0) {
            $book->increment('stock', abs($diff));
        }

        return back()->with('success', 'Jumlah diubah.');
    }

    public function remove(Book $book)
    {
        $cart = $this->cart();
        if (isset($cart[$book->id])) {
            // Kembalikan stok saat dihapus dari keranjang
            $book->increment('stock', $cart[$book->id]);
            unset($cart[$book->id]);
            session(['cart' => $cart]);
        }

        return back();
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required',
            'address'        => 'required',
            'phone'          => 'required|regex:/^[0-9]+$/|between:10,15',
            'payment_method' => 'required|in:cod,ewallet',
            'proof'          => 'required_if:payment_method,ewallet|nullable|image|max:2048',
        ]);

        $cart = $this->cart();
        if (! $cart) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $books = Book::findMany(array_keys($cart));
        $total = $books->sum(fn ($b) => $b->price * $cart[$b->id]);

        $proof = null;
        if ($request->hasFile('proof')) {
            $proof = $request->file('proof')->store('proofs', 'public');
        }
        unset($data['proof']);

        $order = Order::create($data + [
            'user_id' => auth()->id(),
            'total'   => $total,
            'proof'   => $proof,
            'status'  => $data['payment_method'] === 'ewallet' ? 'verifying' : 'pending',
        ]);

        foreach ($books as $book) {
            OrderItem::create([
                'order_id' => $order->id,
                'book_id'  => $book->id,
                'qty'      => $cart[$book->id],
                'price'    => $book->price,
            ]);
            // Stok sudah dikurangi saat add to cart, jadi tidak dikurangi lagi di sini
        }

        session()->forget('cart');

        $msg = $data['payment_method'] === 'ewallet'
            ? 'Pesanan dibuat. Menunggu verifikasi bukti transfer.'
            : 'Pesanan dibuat. Pembayaran saat buku diterima (COD).';

        return redirect('/orders')->with('success', $msg);
    }

    public function uploadProof(Order $order, Request $request)
    {
        abort_if($order->user_id !== auth()->id(), 403);

        if ($order->proof) {
            \Storage::disk('public')->delete($order->proof);
        }

        $order->update([
            'proof'  => $request->file('proof')->store('proofs', 'public'),
            'status' => 'verifying',
        ]);

        return back()->with('success', 'Bukti dikirim. Menunggu verifikasi admin.');
    }

    public function orders()
    {
        return view('orders', [
            'orders' => Order::with('items.book')->where('user_id', auth()->id())->latest()->get(),
        ]);
    }
}
