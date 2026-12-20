@extends('layouts.app')

@section('content')
<style>
    .dash-wrapper { min-height: calc(100vh - 80px); display: flex; justify-content: center; padding: 50px 20px; }
    .dash-card { max-width: 760px; width: 100%; background: rgba(10,18,35,0.85); border: 1px solid rgba(0,240,255,0.25); border-radius: 18px; padding: 40px; box-shadow: 0 0 35px rgba(0,240,255,0.08); }
    .dash-card .tag { display: inline-block; font-family: 'Orbitron', sans-serif; font-size: 11px; letter-spacing: 2px; color: #00f0ff; border: 1px solid rgba(0,240,255,0.4); padding: 7px 14px; border-radius: 99px; margin-bottom: 18px; }
    .dash-card h1 { font-family: 'Orbitron', sans-serif; font-size: 26px; color: #fff; margin-bottom: 8px; }
    .dash-card h1 span { color: #00f0ff; }
    .dash-card p { color: #94a3b8; font-size: 14px; line-height: 1.6; }
    .dash-card .line { width: 80px; height: 2px; background: linear-gradient(90deg, #00f0ff, transparent); margin: 22px 0; }
    .menu-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; }
    .menu-item { background: #050810; border: 1px solid #1e293b; border-radius: 12px; padding: 20px 14px; text-decoration: none; text-align: center; }
    .menu-item:hover { border-color: #00f0ff; box-shadow: 0 0 20px rgba(0,240,255,0.15); }
    .menu-item b { display: block; color: #fff; font-size: 15px; margin-bottom: 4px; }
    .menu-item small { color: #64748b; font-size: 12px; }
    @media(max-width: 600px){ .menu-grid{ grid-template-columns: 1fr; } .dash-card{ padding: 28px 20px; } }
</style>
<div class="dash-wrapper">
    <div class="dash-card">
        <div class="tag">DASHBOARD // ONLINE</div>
        <h1>SELAMAT DATANG,<br><span>{{ auth()->user()->name }}</span></h1>
        <p>Anda berhasil masuk ke Sistem Informasi Mahasiswa. Pilih modul di bawah untuk melanjutkan.</p>
        <div class="line"></div>
        <div class="menu-grid">
            <a href="{{ route('mahasiswa.index') }}" class="menu-item"><b>MAHASISWA</b><small>Kelola data mahasiswa</small></a>
            <a href="{{ route('products.index') }}" class="menu-item"><b>PRODUCT</b><small>Kelola data product</small></a>
            <a href="{{ route('about') }}" class="menu-item"><b>ABOUT</b><small>Tentang sistem</small></a>
        </div>
    </div>
</div>
@endsection