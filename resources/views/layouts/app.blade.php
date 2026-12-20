<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIM Mahasiswa // SYSTEM v2.0</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body {
            min-height: 100vh;
            background-color: #050810;
            background-image:
                linear-gradient(rgba(0,240,255,0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,240,255,0.05) 1px, transparent 1px);
            background-size: 40px 40px;
            color: #e2e8f0;
        }
        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 14px 32px; margin: 14px 18px 0;
            background: rgba(10, 18, 35, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(0,240,255,0.25);
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(0,240,255,0.08);
            position: sticky; top: 14px; z-index: 100;
        }
        nav .logo a {
            font-family: 'Orbitron', sans-serif; font-weight: 700; font-size: 17px;
            color: #fff; text-decoration: none; letter-spacing: 1px;
        }
        nav .logo a span { color: #00f0ff; text-shadow: 0 0 12px #00f0ff; }
        nav ul { list-style: none; display: flex; gap: 6px; align-items: center; }
        nav ul li a {
            color: #94a3b8; text-decoration: none; font-size: 14px; font-weight: 600;
            padding: 8px 14px; border-radius: 8px; text-transform: uppercase; letter-spacing: 0.5px;
        }
        nav ul li a:hover { color: #fff; background: rgba(0,240,255,0.10); }
        nav ul li a.active { color: #00f0ff; background: rgba(0,240,255,0.12); border: 1px solid rgba(0,240,255,0.3); }
        nav ul li a.btn-keranjang-nav { background: #00f0ff; color: #050810 !important; font-weight: 800; }
        nav ul li a.btn-keranjang-nav:hover { background: #fff; }
        nav ul li button { background: none; border: 1px solid rgba(255,80,80,0.5); color: #fca5a5; font-size: 13px; font-weight: 700; padding: 8px 14px; border-radius: 8px; cursor: pointer; }
    </style>
</head>
<body>

<nav>
    <div class="logo"><a href="{{ route('home') }}">UAS<span>_Bryan Pradika</span></a></div>
    <ul>
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
        @guest
    <li><a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">Register</a></li>
    {{-- LOGIN DARI NAVBAR -> KE HOME / WELCOME DASHBOARD --}}
    <li><a href="{{ route('login') }}?redirect=home" class="{{ request()->routeIs('login') ? 'active' : '' }}">Login</a></li>
@endguest
        @auth
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>

            @if(auth()->user()->role === 'super_admin' || auth()->user()->role === 'admin')
                <li><a href="{{ route('mahasiswa.index') }}" class="{{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">Mahasiswa</a></li>
                <li><a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Product</a></li>
            @endif

            <li><a href="{{ route('riwayat') }}" class="{{ request()->routeIs('riwayat*') ? 'active' : '' }}">Riwayat</a></li>

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">LOGOUT</button>
                </form>
            </li>
        @endauth

        {{-- TOMBOL KERANJANG - MUNCUL BUAT SEMUA: GUEST, USER, ADMIN --}}
        <li>
            <a href="{{ route('cart.index') }}" class="btn-keranjang-nav {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                🛒 KERANJANG (<span id="cart-count">{{ count(session('cart', [])) }}</span>)
            </a>
        </li>
    </ul>
</nav>

@yield('content')

</body>
</html>