@extends('layouts.app')

@section('content')
<style>
    .about-wrapper {
        min-height: calc(100vh - 80px);
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 45px 20px;
    }
    .about-card {
        max-width: 620px;
        width: 100%;
        background: rgba(10, 18, 35, 0.90);
        border: 1px solid rgba(0, 240, 255, 0.30);
        border-radius: 20px;
        padding: 38px 40px;
        box-shadow: 0 0 40px rgba(0, 240, 255, 0.10);
        text-align: center;
    }
    .about-card .tag {
        display: inline-block;
        font-family: 'Orbitron', sans-serif;
        font-size: 11px;
        letter-spacing: 2px;
        color: #00f0ff;
        border: 1px solid rgba(0, 240, 255, 0.40);
        padding: 8px 16px;
        border-radius: 99px;
        margin-bottom: 20px;
    }
    .about-card h1 {
        font-family: 'Orbitron', sans-serif;
        font-size: 24px;
        color: #fff;
        letter-spacing: 1px;
        margin-bottom: 22px;
    }
    .about-card h1 span { color: #00f0ff; text-shadow: 0 0 18px rgba(0, 240, 255, 0.6); }
    .profile-img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #00f0ff;
        box-shadow: 0 0 25px rgba(0, 240, 255, 0.45);
        margin-bottom: 28px;
    }
    .profile-table { width: 100%; text-align: left; border-collapse: collapse; margin-bottom: 28px; }
    .profile-table tr { border-bottom: 1px solid rgba(255, 255, 255, 0.08); }
    .profile-table td { padding: 13px 6px; font-size: 14px; vertical-align: top; }
    .profile-table td:first-child { font-weight: 700; color: #fff; width: 190px; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; }
    .profile-table td:last-child { color: #94a3b8; }
    .btn-edit {
        display: inline-block;
        background: #00f0ff;
        color: #050810;
        font-weight: 800;
        font-size: 13px;
        letter-spacing: 1px;
        padding: 12px 24px;
        border-radius: 10px;
        text-decoration: none;
        box-shadow: 0 0 20px rgba(0, 240, 255, 0.35);
    }
    .btn-edit:hover { background: #fff; }
</style>

@php
    $userAbout = auth()->user();
    // Cek SEMUA kemungkinan nama kolom foto, biar gak salah lagi kayak di Mahasiswa
    // Urutannya: foto -> image -> photo -> profile_photo -> avatar -> profile_image
    $fotoAbout = null;
    if ($userAbout) {
        $fotoAbout = data_get($userAbout, 'foto')
            ?? data_get($userAbout, 'image')
            ?? data_get($userAbout, 'photo')
            ?? data_get($userAbout, 'profile_photo')
            ?? data_get($userAbout, 'avatar')
            ?? data_get($userAbout, 'profile_image');
    }

    // Kalau di DB ada foto, pakai itu. Kalau file-nya udah dihapus, fallback ke avatar.
    // Tambahin ?v=time() biar browser gak nyimpen foto lama (cache)
    if ($fotoAbout) {
        // Kalau isinya udah URL lengkap (http...), pakai langsung
        if (str_starts_with($fotoAbout, 'http')) {
            $fotoUrl = $fotoAbout;
        } else {
            $fotoUrl = asset('storage/' . $fotoAbout) . '?v=' . time();
        }
    } else {
        $fotoUrl = asset('images/foto-bryan.jpg');
    }
@endphp

<div class="about-wrapper">
    <div class="about-card">
        <div class="tag">PROFILE // MAHASISWA</div>
        <h1>ABOUT <span>ME</span></h1>

        <img src="{{ $fotoUrl }}" alt="Foto Profil" class="profile-img" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($userAbout->name ?? 'Bryan') }}&background=00f0ff&color=050810&size=120'">

        <table class="profile-table">
            <tr><td>Nama Lengkap</td><td>{{ $userAbout->name ?? 'Bryan pradika' }}</td></tr>
            <tr><td>NIM</td><td>{{ $userAbout->nim ?? '251011700228' }}</td></tr>
            <tr><td>Program Studi</td><td>{{ $userAbout->program_studi ?? 'Sistem Informasi' }}</td></tr>
            <tr><td>Tempat/Tanggal Lahir</td><td>{{ $userAbout->tempat_lahir ?? 'depok' }}, {{ $userAbout->tanggal_lahir ?? '23 March 2007' }}</td></tr>
            <tr><td>Email</td><td>{{ $userAbout->email ?? 'bryan@gmail.com' }}</td></tr>
            <tr><td>No. Telepon</td><td>{{ $userAbout->no_telepon ?? '081213801264' }}</td></tr>
        </table>

        <a href="{{ route('profile.edit') }}" class="btn-edit">EDIT PROFIL →</a>
    </div>
</div>
@endsection