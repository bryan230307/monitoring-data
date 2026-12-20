<nav class="navbar">
    <a href="{{ route('dashboard') }}"
       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>

    <a href="{{ route('mahasiswa.index') }}"
       class="{{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">Mahasiswa</a>

    <a href="{{ route('products.index') }}"
       class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Product</a>

    <a href="{{ route('about') }}"
       class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>

    <a href="{{ route('profile.edit') }}"
       class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">Profil</a>

    <span class="spacer"></span>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</nav>