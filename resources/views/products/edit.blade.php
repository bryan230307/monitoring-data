@extends('layouts.app')

@section('content')
<style>
    .mhs-wrapper { min-height: calc(100vh - 80px); padding: 40px 20px 60px; display: flex; justify-content: center; align-items: flex-start; }
    .mhs-card { max-width: 700px; width: 100%; background: rgba(10, 18, 35, 0.90); border: 1px solid rgba(0, 240, 255, 0.30); border-radius: 20px; padding: 32px 36px; box-shadow: 0 0 40px rgba(0, 240, 255, 0.10); }
    .back-link { display: inline-block; color: #00f0ff; text-decoration: none; font-size: 13px; font-weight: 700; margin-bottom: 16px; }
    .mhs-card h2 { font-family: 'Orbitron', sans-serif; font-size: 22px; color: #fff; margin-bottom: 22px; }
    .form-group { margin-bottom: 16px; }
    .form-group label { display: block; color: #cbd5e1; font-size: 13px; font-weight: 700; margin-bottom: 6px; }
    .form-group input, .form-group textarea { width: 100%; background: #050810; border: 1px solid rgba(0,240,255,0.30); color: #fff; padding: 11px 14px; border-radius: 10px; font-size: 14px; outline: none; box-sizing: border-box; }
    .form-group input:focus, .form-group textarea:focus { border-color: #00f0ff; }
    .btn-simpan { background: #00f0ff; color: #050810; font-weight: 800; font-size: 13px; padding: 11px 22px; border-radius: 10px; border: none; cursor: pointer; }
    .btn-batal { display: inline-block; color: #fda4af; border: 1px solid rgba(255,80,80,0.5); padding: 11px 22px; border-radius: 10px; text-decoration: none; font-size: 13px; font-weight: 700; margin-left: 8px; }
    .preview-img { width: 100px; height: 100px; object-fit: cover; border-radius: 10px; border: 1px solid rgba(0,240,255,0.40); margin-top: 8px; }
    .error { color: #fda4af; font-size: 12px; margin-top: 4px; }
</style>

<div class="mhs-wrapper">
    <div class="mhs-card">
        <a href="{{ route('products.index') }}" class="back-link">← KEMBALI</a>
        <h2>EDIT PRODUK - {{ $product->name }}</h2>

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="descriptions" rows="3">{{ old('descriptions', $product->descriptions) }}</textarea>
            </div>
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" required>
            </div>
            <div class="form-group">
                <label>Stok (pcs)</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required>
            </div>
            <div class="form-group">
                <label>Gambar Produk</label>
                <input type="file" name="gambar" accept="image/*">
                @if($product->gambar)
                    <div style="color:#94a3b8; font-size:12px; margin-top:6px;">Gambar sekarang:</div>
                    <img src="{{ asset('storage/' . $product->gambar) }}" class="preview-img">
                @else
                    <div style="color:#64748b; font-size:12px; margin-top:6px;">Belum ada foto - pilih file untuk menambah gambar</div>
                @endif
                @error('gambar')<div class="error">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn-simpan">UPDATE PRODUK</button>
            <a href="{{ route('products.index') }}" class="btn-batal">BATAL</a>
        </form>
    </div>
</div>
@endsection