<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        // Simpan dulu isi keranjang sebelum regenerate, biar 100% aman nggak hilang
        $cart = $request->session()->get('cart', []);

        $request->session()->regenerate();

        // Balikin lagi keranjangnya setelah regenerate
        if (!empty($cart)) {
            $request->session()->put('cart', $cart);
        }

        // CEK DARIMANA LOGIN-NYA
        // - Kalau dari tombol CHECKOUT di keranjang -> redirect = 'cart'
        // - Kalau dari navbar LOGIN -> redirect = 'home' (default)
        // Cek dari input POST dulu, kalau nggak ada cek dari query URL (?redirect=...)
        $redirect = $request->input('redirect') ?? $request->query('redirect', 'home');

        if ($redirect === 'cart') {
            // Dari tombol CHECKOUT -> balik ke keranjang, keranjang masih ada
            return redirect()->to('/cart');
        }

        // DEFAULT: Dari navbar LOGIN -> ke halaman Welcome / Dashboard (Home)
        return redirect()->to(route('home'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}