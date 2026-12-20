<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function index()
    {
        return view('cart.index');
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'gambar' => $product->gambar,
                'qty' => 1,
            ];
        }

        session(['cart' => $cart]);
        return redirect()->route('cart.index')->with('success', $product->name . ' masuk keranjang!');
    }

    public function remove($id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);
        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang');
    }

    public function checkout()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('success', 'Keranjang masih kosong!');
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
        return redirect()->route('riwayat')->with('success', 'Checkout berhasil! Pesanan masuk ke riwayat.');
    }

    public function riwayat()
    {
        $orders = Order::with('items.product')->where('user_id', Auth::id())->latest()->get();
        return view('cart.riwayat', compact('orders'));
    }

    // CETAK BUKTI - HARUS DI SINI, BUKAN DI Api/CartController
    public function cetakBukti($id)
    {
        $order = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('cart.cetak', compact('order'));
    }
}