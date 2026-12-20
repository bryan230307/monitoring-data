@extends('layouts.app')

@section('content')
<style>
    .cart-wrapper { max-width: 900px; margin: 0 auto; padding: 30px 20px 60px; }
    .cart-card { background: rgba(10,18,35,0.90); border: 1px solid rgba(0,240,255,0.30); border-radius: 20px; padding: 28px; }
    .cart-card h2 { font-family: 'Orbitron', sans-serif; color: #fff; font-size: 20px; margin-bottom: 20px; }
    .cart-item { display: flex; gap: 14px; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.08); padding: 14px 0; }
    .cart-item img { width: 70px; height: 70px; object-fit: cover; border-radius: 10px; border: 1px solid rgba(0,240,255,0.40); background: #1e293b; }
    .cart-item .info { flex: 1; }
    .cart-item .info b { color: #fff; font-size: 14px; display: block; }
    .cart-item .info span { color: #94a3b8; font-size: 12px; display: block; }
    .cart-item .subtotal { color: #00f0ff; font-weight: 800; font-size: 14px; white-space: nowrap; }
    .btn-hapus { background: #dc2626; color: #fff; font-size: 12px; font-weight: 800; padding: 7px 12px; border: none; border-radius: 8px; cursor: pointer; }
    .btn-hapus:hover { background: #ef4444; }
    .total-row { display: flex; justify-content: space-between; color: #fff; font-weight: 800; font-size: 16px; margin: 20px 0; }
    .btn-checkout { background: #00f0ff; color: #050810; font-weight: 800; padding: 12px 24px; border-radius: 10px; border: none; cursor: pointer; width: 100%; font-size: 14px; }
    .btn-lanjut { display: block; text-align: center; color: #00f0ff; text-decoration: none; font-size: 13px; margin-top: 12px; }
    .alert-success { background: rgba(0,240,255,0.10); border: 1px solid rgba(0,240,255,0.35); color: #a5f3fc; padding: 11px 14px; border-radius: 10px; font-size: 13px; margin-bottom: 18px; }
    .empty { color: #64748b; text-align: center; padding: 30px; }
</style>

<div class="cart-wrapper">
    <div class="cart-card">
        <h2>🛒 KERANJANG BELANJA</h2>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div id="cart-list">
            <div class="empty">⏳ Loading keranjang dari API...</div>
        </div>

        <div id="cart-footer" style="display:none;">
            <div class="total-row">
                <span>TOTAL:</span>
                <span id="cart-total">Rp 0</span>
            </div>
            <button onclick="checkoutAPI()" id="btn-checkout" class="btn-checkout">CHECKOUT SEKARANG</button>
            <a href="{{ route('home') }}" class="btn-lanjut">← Lanjut Belanja</a>
        </div>

        <div id="cart-empty" style="display:none;">
            <div class="empty">Keranjang masih kosong.<br><a href="{{ route('home') }}" style="color:#00f0ff;">← Balik belanja dulu</a></div>
        </div>
    </div>
</div>

<script>
    function loadCart() {
        fetch('/api/cart', {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin',
        })
        .then(res => res.json())
        .then(data => {
            const list = document.getElementById('cart-list');
            const footer = document.getElementById('cart-footer');
            const empty = document.getElementById('cart-empty');
            const items = data.items || [];

            if (items.length === 0) {
                list.innerHTML = '';
                footer.style.display = 'none';
                empty.style.display = 'block';
                // Update angka di navbar jadi 0
                const badge = document.getElementById('cart-count');
                if (badge) badge.textContent = '0';
                return;
            }

            empty.style.display = 'none';
            footer.style.display = 'block';
            document.getElementById('cart-total').textContent = data.total_format;

            list.innerHTML = items.map(item => `
                <div class="cart-item">
                    ${item.gambar ? `<img src="${item.gambar}">` : `<img src="https://via.placeholder.com/70?text=No+Image">`}
                    <div class="info">
                        <b>${item.name}</b>
                        <span>${item.price_format} x ${item.qty} pcs</span>
                    </div>
                    <div class="subtotal">Rp ${(item.price * item.qty).toLocaleString('id-ID')}</div>
                    <button type="button" onclick="hapusAPI(${item.id}, this)" class="btn-hapus">Hapus</button>
                </div>
            `).join('');
        })
        .catch(err => {
            document.getElementById('cart-list').innerHTML = '<div class="empty" style="color:#fda4af;">Gagal ambil keranjang: ' + err + '</div>';
        });
    }

    loadCart();

    // INI FUNGSI HAPUSNYA - PASTIIN ADA DI FILE INI
    async function hapusAPI(id, btn) {
        console.log('Klik hapus id:', id); // cek di console browser (F12)
        if (!confirm('Yakin hapus produk ini dari keranjang?')) return;

        if (btn) {
            btn.textContent = 'Menghapus...';
            btn.disabled = true;
        }

        try {
            const res = await fetch(`/api/cart/remove/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                credentials: 'same-origin',
            });

            console.log('Status hapus:', res.status);
            const data = await res.json();
            console.log('Respon hapus:', data);

            if (!res.ok) {
                alert(data.message || 'Gagal hapus, status: ' + res.status);
                if (btn) { btn.textContent = 'Hapus'; btn.disabled = false; }
                return;
            }

            alert(data.message);
            loadCart(); // load ulang tanpa reload halaman
        } catch (e) {
            alert('Gagal konek ke API: ' + e);
            if (btn) { btn.textContent = 'Hapus'; btn.disabled = false; }
        }
    }

    async function checkoutAPI() {
        const btn = document.getElementById('btn-checkout');
        btn.textContent = 'Memproses...';
        btn.disabled = true;

        try {
            const res = await fetch('/api/cart/checkout', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                credentials: 'same-origin',
            });

            const data = await res.json();

            if (res.status === 401 && data.need_login) {
            alert('Silakan login dulu untuk checkout!');
            // Login dari checkout -> balik ke keranjang
            window.location.href = '/login?redirect=cart';
            return;
            }

            alert(data.message);
            if (res.ok) window.location.href = '/riwayat';
            else { btn.textContent = 'CHECKOUT SEKARANG'; btn.disabled = false; }
        } catch (e) {
            alert('Gagal konek ke API: ' + e);
            btn.textContent = 'CHECKOUT SEKARANG';
            btn.disabled = false;
        }
    }
</script>
@endsection