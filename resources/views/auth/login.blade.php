@extends('layouts.app')

@section('content')
<style>
    .login-wrapper { min-height: calc(100vh - 80px); display: flex; justify-content: center; align-items: center; padding: 20px; }
    .login-box {
        width: 380px; background: rgba(10,18,35,0.90); border: 1px solid rgba(0,240,255,0.30);
        padding: 35px 32px; border-radius: 18px; box-shadow: 0 0 40px rgba(0,240,255,0.12);
    }
    .login-box h2 { font-family: 'Orbitron', sans-serif; text-align: center; color: #fff; font-size: 20px; letter-spacing: 1px; margin-bottom: 6px; }
    .login-box .subtitle { text-align: center; color: #64748b; font-size: 13px; margin-bottom: 26px; letter-spacing: 1px; }
    .login-box label { display: block; font-size: 12px; font-weight: 700; letter-spacing: 1px; color: #94a3b8; margin-bottom: 7px; text-transform: uppercase; }
    .login-box input {
        width: 100%; padding: 13px 14px; margin-bottom: 16px; background: #050810; color: #fff;
        border: 1px solid #1e293b; border-radius: 10px; outline: none; font-size: 14px;
    }
    .login-box input:focus { border-color: #00f0ff; box-shadow: 0 0 0 3px rgba(0,240,255,0.15); }
    .login-box button {
        width: 100%; padding: 13px; background: #00f0ff; color: #050810; border: none; border-radius: 10px;
        font-weight: 800; letter-spacing: 1px; cursor: pointer; box-shadow: 0 0 20px rgba(0,240,255,0.35);
    }
    .login-box .error { color: #fda4af; font-size: 13px; margin-bottom: 14px; text-align: center; }
    .login-box p { font-size: 13px; text-align: center; margin-top: 16px; color: #64748b; }
    .login-box p a { color: #00f0ff; text-decoration: none; font-weight: 700; }
</style>

<div class="login-wrapper">
    <div class="login-box">
        <h2>LOGIN</h2>
        <p class="subtitle">SISTEM INFORMASI MAHASISWA</p>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        {{-- CUMA 1 FORM, JANGAN DOBEL --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Biar tau loginnya dari mana: navbar atau checkout --}}
            <input type="hidden" name="redirect" value="{{ request()->query('redirect', 'home') }}">

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required autofocus>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <button type="submit">MASUK -></button>
        </form>

        <p class="register-link">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
    </div>
</div>
@endsection