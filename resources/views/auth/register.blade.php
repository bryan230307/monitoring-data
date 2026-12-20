@extends('layouts.app')

@section('content')
<style>
    .reg-wrapper { min-height: calc(100vh - 80px); display: flex; justify-content: center; align-items: center; padding: 20px; }
    .reg-box { width: 380px; background: rgba(10,18,35,0.90); border: 1px solid rgba(0,240,255,0.30); padding: 32px; border-radius: 18px; box-shadow: 0 0 40px rgba(0,240,255,0.12); }
    .reg-box h2 { font-family: 'Orbitron', sans-serif; text-align: center; color: #fff; font-size: 20px; margin-bottom: 22px; }
    .reg-box label { display: block; font-size: 12px; font-weight: 700; letter-spacing: 1px; color: #94a3b8; margin-bottom: 6px; text-transform: uppercase; }
    .reg-box input { width: 100%; padding: 12px 14px; margin-bottom: 14px; background: #050810; color: #fff; border: 1px solid #1e293b; border-radius: 10px; outline: none; }
    .reg-box input:focus { border-color: #00f0ff; }
    .reg-box button { width: 100%; padding: 13px; background: #00f0ff; color: #050810; border: none; border-radius: 10px; font-weight: 800; cursor: pointer; }
    .reg-box p { text-align: center; font-size: 13px; margin-top: 14px; color: #64748b; }
    .reg-box p a { color: #00f0ff; text-decoration: none; font-weight: 700; }
    .error { color: #fda4af; font-size: 12px; margin-bottom: 8px; }
</style>
<div class="reg-wrapper">
    <div class="reg-box">
        <h2>REGISTER</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label>Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email') <div class="error">{{ $message }}</div> @enderror
            <label>Password</label>
            <input type="password" name="password" required>
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required>
            <button type="submit">DAFTAR →</button>
        </form>
        <p>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
    </div>
</div>
@endsection