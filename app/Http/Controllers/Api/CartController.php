<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // GET /api/cart - Lihat isi keranjang
    public function index()
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);

        return response()->json([
            'items' => array_values($cart),
            'total' => $total,
            'total_format' => 'Rp ' . number_format($total),
            'count' => count($cart),
        ]);
    }

    // POST /api/cart/add/{id} - Masukkan produk ke keranjang
    public function add($id)
    {
        $product = Product::findOrFail($id);

        if ($product->stock <= 0) {
            return response()->json(['message' => 'Stok habis!'], 400);
        }

        $cart = session('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'price_format' => 'Rp ' . number_format($product->price),
                'gambar' => $product->gambar ? asset('storage/' . $product->gambar) : null,
                'qty' => 1,
            ];
        }

        session(['cart' => $cart]);

        return response()->json([
            'message' => $product->name . ' masuk keranjang!',
            'cart' => array_values($cart),
            'count' => count($cart),
        ]);
    }

    // DELETE /api/cart/remove/{id} - Hapus 1 produk dari keranjang
    public function remove($id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);

        return response()->json(['message' => 'Produk dihapus dari keranjang']);
    }

    // POST /api/cart/checkout - Wajib login, tapi keranjang jangan dihapus kalau belum login
public function checkout()
{
    // Kalau belum login, jangan hapus keranjang, suruh login dulu
    if (!Auth::check()) {
        return response()->json([
            'message' => 'Silakan login dulu untuk checkout!',
            'redirect' => route('login'),
            'need_login' => true,
        ], 401);
    }

    $cart = session('cart', []);

    if (empty($cart)) {
        return response()->json(['message' => 'Keranjang masih kosong!'], 400);
    }

    $total = collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);

    $order = Order::create([
        'user_id' => Auth::id(),
        'nama_pembeli' => Auth::user()->name ?? 'Guest',
        'no_hp' => null,
        'alamat' => null,
        'total_harga' => $total,
        'status' => 'Selesai',
    ]);

    foreach ($cart as $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $item['id'],
            'qty' => $item['qty'],
            'harga' => $item['price'],
        ]);

        $p = Product::find($item['id']);
        if ($p) $p->decrement('stock', $item['qty']);
    }

    session()->forget('cart');

    return response()->json([
        'message' => 'Checkout berhasil! Pesanan masuk ke riwayat.',
        'order_id' => $order->id,
        'total_harga' => $total,
    ]);
}
}