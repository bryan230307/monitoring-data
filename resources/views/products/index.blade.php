@extends('layouts.app')

@section('content')
<style>
    .mhs-wrapper {
        min-height: calc(100vh - 80px);
        padding: 40px 20px 60px;
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    .mhs-card {
        max-width: 1000px;
        width: 100%;
        background: rgba(10, 18, 35, 0.90);
        border: 1px solid rgba(0, 240, 255, 0.30);
        border-radius: 20px;
        padding: 32px 36px;
        box-shadow: 0 0 40px rgba(0, 240, 255, 0.10);
    }

    .back-link {
        display: inline-block;
        color: #00f0ff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-bottom: 16px;
    }

    .back-link:hover { color: #fff; }

    .mhs-card .tag {
        display: inline-block;
        font-family: 'Orbitron', sans-serif;
        font-size: 11px;
        letter-spacing: 2px;
        color: #00f0ff;
        border: 1px solid rgba(0, 240, 255, 0.40);
        padding: 7px 14px;
        border-radius: 99px;
        margin-bottom: 14px;
    }

    .mhs-card h2 {
        font-family: 'Orbitron', sans-serif;
        font-size: 22px;
        color: #fff;
        letter-spacing: 1px;
        margin-bottom: 6px;
    }

    .mhs-card .welcome {
        color: #94a3b8;
        font-size: 14px;
        margin-bottom: 22px;
    }

    .mhs-card .welcome b { color: #fff; }
    .mhs-card .welcome span { color: #00f0ff; font-size: 12px; }

    .action-top {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .btn-tambah {
        display: inline-block;
        background: #00f0ff;
        color: #050810;
        font-weight: 800;
        font-size: 13px;
        letter-spacing: 0.5px;
        padding: 10px 18px;
        border-radius: 10px;
        text-decoration: none;
        box-shadow: 0 0 18px rgba(0, 240, 255, 0.30);
    }

    .btn-tambah:hover { background: #fff; }

    .btn-pdf {
        display: inline-block;
        background: transparent;
        color: #fda4af;
        border: 1px solid rgba(255, 80, 80, 0.50);
        font-weight: 700;
        font-size: 13px;
        padding: 10px 18px;
        border-radius: 10px;
        text-decoration: none;
    }

    .btn-pdf:hover { background: rgba(255, 80, 80, 0.12); }

    .table-wrap { overflow-x: auto; border-radius: 12px; border: 1px solid #1e293b; }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    table thead th {
        background: #050810;
        color: #00f0ff;
        font-family: 'Orbitron', sans-serif;
        font-size: 11px;
        letter-spacing: 1px;
        text-transform: uppercase;
        text-align: left;
        padding: 14px 14px;
        border-bottom: 1px solid rgba(0, 240, 255, 0.30);
        white-space: nowrap;
    }

    table tbody td {
        padding: 14px;
        color: #cbd5e1;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        vertical-align: middle;
    }

    table tbody tr:last-child td { border-bottom: none; }
    table tbody tr:hover { background: rgba(0, 240, 255, 0.04); }

    table tbody td:first-child { color: #64748b; }
    table tbody td:nth-child(3) { color: #a5f3fc; font-weight: 700; }
    table tbody td:nth-child(4) { color: #fff; font-weight: 600; }

    .foto-mhs {
        width: 52px;
        height: 52px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid rgba(0, 240, 255, 0.40);
    }

    .no-foto {
        font-size: 12px;
        color: #64748b;
    }

    .empty {
        text-align: center !important;
        color: #64748b !important;
        padding: 30px !important;
    }

    .btn-aksi { display: inline-flex; gap: 6px; }

    .btn-edit {
        background: #f59e0b;
        color: #050810;
        font-size: 12px;
        font-weight: 800;
        padding: 7px 12px;
        border-radius: 8px;
        text-decoration: none;
    }

    .btn-hapus {
        background: #dc2626;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        padding: 7px 12px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    .alert-success {
        background: rgba(0, 240, 255, 0.10);
        border: 1px solid rgba(0, 240, 255, 0.35);
        color: #a5f3fc;
        padding: 11px 14px;
        border-radius: 10px;
        font-size: 13px;
        margin-bottom: 18px;
    }

    @media(max-width: 700px) {
        .mhs-card { padding: 26px 18px; }
    }
</style>

<div class="mhs-wrapper">
    <div class="mhs-card">
        <a href="{{ route('home') }}" class="back-link">← HOME</a>

        <div>
            <span class="tag">DATA // PRODUK - VIA API</span>
        </div>
        <h2>DATA PRODUK</h2>
        <p class="welcome">Selamat datang, <b>{{ auth()->user()->name ?? 'Bryan pradik' }}</b> <span>(Role: {{ auth()->user()->role ?? 'super_admin' }})</span></p>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="action-top">
            <a href="{{ route('products.create') }}" class="btn-tambah">+ TAMBAH PRODUK</a>
            <a href="{{ route('product.cetak') }}" class="btn-pdf" target="_blank">CETAK PDF</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Tanggal Input</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="produk-body">
                    <tr>
                        <td colspan="8" class="empty">⏳ Loading data dari API...</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
    // Data produk diambil dari API project sendiri: GET /api/products
    // Sama polanya kayak API Mahasiswa: return-nya langsung array JSON
    fetch('/api/products')
        .then(res => res.json())
        .then(products => {
            const tbody = document.getElementById('produk-body');

            if (!products || products.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="empty">Belum ada data produk.</td></tr>';
                return;
            }

            tbody.innerHTML = products.map((p, index) => `
                <tr>
                    <td>${index + 1}</td>
                    <td>${p.gambar ? `<img src="${p.gambar}" alt="${p.name}" class="foto-mhs">` : `<span class="no-foto">Belum ada foto</span>`}</td>
                    <td>${p.name}</td>
                    <td>${p.descriptions ?? '-'}</td>
                    <td>${p.price_format}</td>
                    <td>${p.stock} pcs</td>
                    <td>${p.created_at}</td>
                    <td>
                        <div class="btn-aksi">
                            <a href="/products/${p.id}/edit" class="btn-edit">Edit</a>
                            <form action="/products/${p.id}" method="POST" onsubmit="return confirm('Yakin mau hapus produk ini?')" style="display:inline;">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn-hapus">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `).join('');
        })
        .catch(err => {
            document.getElementById('produk-body').innerHTML = '<tr><td colspan="8" class="empty" style="color:#fda4af !important;">Gagal ambil data dari API: ' + err + '</td></tr>';
        });
</script>
@endsection