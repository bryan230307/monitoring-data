@extends('layouts.app')

@section('content')
<style>
    .toko-wrapper { max-width: 1100px; margin: 0 auto; padding: 30px 20px 60px; }
    .toko-wrapper h2 { font-family: 'Orbitron', sans-serif; color: #00f0ff; font-size: 20px; margin-bottom: 20px; }
    .grid-produk { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .card-produk { background: rgba(10,18,35,0.90); border: 1px solid rgba(0,240,255,0.30); border-radius: 16px; padding: 14px; }
    .card-produk img { width: 100%; height: 180px; object-fit: cover; border-radius: 10px; background: #1e293b; }
    .no-img { width: 100%; height: 180px; background: #334155; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 14px; }
    .card-produk h3 { color: #fff; font-size: 14px; margin: 12px 0 4px; }
    .card-produk p { color: #94a3b8; font-size: 12px; min-height: 32px; }
    .harga { color: #00f0ff; font-weight: 800; font-size: 14px; }
    .stok { color: #64748b; font-size: 11px; }
    .btn-keranjang { display: block; width: 100%; background: #00f0ff; color: #050810; font-weight: 800; font-size: 13px; padding: 10px; border-radius: 10px; border: none; cursor: pointer; margin-top: 10px; text-align: center; }
    .btn-keranjang:hover { background: #fff; }
    .btn-keranjang:disabled { background: #64748b; cursor: not-allowed; }
    @media(max-width: 700px){ .grid-produk{ grid-template-columns: repeat(2, 1fr); } }
</style>

<div class="toko-wrapper">
    <h2>DAFTAR PRODUCT</h2>
    <div class="grid-produk" id="grid-produk">
        <p style="color:#94a3b8;" id="loading">⏳ Loading produk dari API...</p>
    </div>
</div>

<script>
    // 1. LOAD LIST PRODUK DARI API - GET /api/products
    // Sama polanya kayak API Mahasiswa: return langsung array JSON
    fetch('/api/products')
        .then(res => res.json())
        .then(products => {
            const grid = document.getElementById('grid-produk');

            if (!products || products.length === 0) {
                grid.innerHTML = '<p style="color:#94a3b8;">Belum ada produk.</p>';
                return;
            }

            grid.innerHTML = products.map(p => `
                <div class="card-produk">
                    ${p.gambar ? `<img src="${p.gambar}" alt="${p.name}">` : `<div class="no-img">No Image</div>`}
                    <h3>${p.name}</h3>
                    <p>${p.descriptions ?? '-'}</p>
                    <div class="harga">${p.price_format}</div>
                    <div class="stok">Stok: ${p.stock}</div>
                    <button onclick="tambahKeranjang(${p.id}, this)" class="btn-keranjang" ${p.stock <= 0 ? 'disabled' : ''}>${p.stock <= 0 ? 'Stok Habis' : '+ Keranjang'}</button>
                </div>
            `).join('');
        })
        .catch(err => {
            document.getElementById('grid-produk').innerHTML = '<p style="color:#fda4af;">Gagal ambil data dari API: ' + err + '</p>';
        });

    // 2. MASUKKAN PRODUK KE KERANJANG VIA API - POST /api/cart/add/{id}
    async function tambahKeranjang(id, btn) {
    btn.textContent = 'Menambahkan...';
    btn.disabled = true;

    const res = await fetch(`/api/cart/add/${id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        credentials: 'same-origin',
    });

    const data = await res.json();

    if (res.ok) {
        // Update angka di navbar
        const badge = document.getElementById('cart-count');
        if (badge) badge.textContent = data.count;

        // PRODUK MASUK DULU KE HALAMAN KERANJANG
        window.location.href = '/cart';
    } else {
        alert(data.message || 'Gagal tambah keranjang');
        btn.textContent = '+ Keranjang';
        btn.disabled = false;
    }
}
</script>
@endsection