@extends('layouts.app')

@php
    $user = $user ?? auth()->user();
    // Cek semua kemungkinan nama kolom foto - biar nyambung sama About
    $fotoProfil = data_get($user, 'foto')
        ?? data_get($user, 'image')
        ?? data_get($user, 'photo')
        ?? data_get($user, 'profile_photo')
        ?? data_get($user, 'avatar');

    if ($fotoProfil && !str_starts_with($fotoProfil, 'http')) {
        $fotoUrl = asset('storage/' . $fotoProfil) . '?v=' . time();
    } elseif ($fotoProfil) {
        $fotoUrl = $fotoProfil;
    } else {
        $fotoUrl = asset('images/foto-bryan.jpg');
    }
@endphp

@section('content')
<style>
    .edit-wrapper {
        min-height: calc(100vh - 80px);
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 40px 20px 60px;
        gap: 20px;
    }

    .edit-card {
        max-width: 680px;
        width: 100%;
        background: rgba(10, 18, 35, 0.90);
        border: 1px solid rgba(0, 240, 255, 0.30);
        border-radius: 20px;
        padding: 32px 36px;
        box-shadow: 0 0 40px rgba(0, 240, 255, 0.10);
    }

    .edit-card h2 {
        font-family: 'Orbitron', sans-serif;
        font-size: 18px;
        color: #fff;
        letter-spacing: 1px;
        margin-bottom: 4px;
    }

    .edit-card h2 span { color: #00f0ff; }

    .edit-card .subtitle {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 26px;
    }

    .edit-card h3 {
        font-size: 14px;
        color: #fff;
        margin: 26px 0 16px;
        padding-top: 22px;
        border-top: 1px solid rgba(255,255,255,0.08);
        letter-spacing: 0.5px;
    }

    .edit-card label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #94a3b8;
        margin-bottom: 7px;
        text-transform: uppercase;
    }

    .edit-card input,
    .edit-card select {
        width: 100%;
        padding: 12px 14px;
        margin-bottom: 16px;
        background: #050810;
        color: #fff;
        border: 1px solid #1e293b;
        border-radius: 10px;
        outline: none;
        font-size: 14px;
    }

    .edit-card input:focus,
    .edit-card select:focus {
        border-color: #00f0ff;
        box-shadow: 0 0 0 3px rgba(0, 240, 255, 0.15);
    }

    .edit-card input::placeholder { color: #475569; }

    .row-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .foto-row {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 8px;
    }

    .foto-row img {
        width: 64px;
        height: 64px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #00f0ff;
        box-shadow: 0 0 18px rgba(0, 240, 255, 0.4);
        flex-shrink: 0;
    }

    .foto-row input[type="file"] {
        margin: 0;
        padding: 8px;
        font-size: 12px;
        color: #94a3b8;
        cursor: pointer;
    }

    .foto-hint {
        font-size: 11px;
        color: #64748b;
        margin-bottom: 22px;
    }

    .btn-simpan {
        background: #00f0ff;
        color: #050810;
        border: none;
        font-weight: 800;
        font-size: 13px;
        letter-spacing: 1px;
        padding: 12px 26px;
        border-radius: 10px;
        cursor: pointer;
        box-shadow: 0 0 20px rgba(0, 240, 255, 0.35);
    }

    .btn-simpan:hover { background: #fff; }

    .success {
        background: rgba(0, 240, 255, 0.12);
        border: 1px solid rgba(0, 240, 255, 0.35);
        color: #a5f3fc;
        font-size: 13px;
        padding: 10px 14px;
        border-radius: 10px;
        margin-bottom: 18px;
    }

    .error { color: #fda4af; font-size: 12px; margin-top: -10px; margin-bottom: 12px; }

    @media(max-width: 600px) {
        .edit-card { padding: 28px 20px; }
        .row-2 { grid-template-columns: 1fr; }
    }
</style>

<div class="edit-wrapper">

    {{-- ===== CARD 1 : INFORMASI PROFIL ===== --}}
    <div class="edit-card">
        <h2>INFORMASI <span>PROFIL</span></h2>
        <p class="subtitle">Ubah data akun dan biodata kamu.</p>

        @if(session('status') == 'profile-updated')
            <div class="success">Profil berhasil disimpan.</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <label>Foto Profil</label>
            <div class="foto-row">
                <img id="previewFoto" src="{{ $fotoUrl }}" alt="Foto Profil" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name ?? 'Bryan') }}&background=00f0ff&color=050810&size=64'">
                <input type="file" name="foto" id="foto" accept="image/*" onchange="previewFotoProfil(event)">
            </div>
            <div class="foto-hint">Kosongkan jika tidak ingin mengganti foto. Foto lama akan tetap dipakai.</div>
            @error('foto') <div class="error">{{ $message }}</div> @enderror

            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" placeholder="Bryan pradika" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" placeholder="bryan@gmail.com" required>
            @error('email') <div class="error">{{ $message }}</div> @enderror

            <h3>BIODATA</h3>

            <div class="row-2">
                <div>
                    <label>NIM</label>
                    <input type="text" name="nim" value="{{ old('nim', data_get($user, 'nim', '251011700228')) }}" placeholder="251011700228">
                </div>
                <div>
                    <label>Program Studi</label>
                    <select name="program_studi">
                        @php $prodi = old('program_studi', data_get($user, 'program_studi', 'Sistem Informasi')); @endphp
                        <option value="Sistem Informasi" {{ $prodi == 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
                        <option value="Teknik Informatika" {{ $prodi == 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                        <option value="Manajemen" {{ $prodi == 'Manajemen' ? 'selected' : '' }}>Manajemen</option>
                        <option value="Akuntansi" {{ $prodi == 'Akuntansi' ? 'selected' : '' }}>Akuntansi</option>
                    </select>
                </div>
            </div>

            <div class="row-2">
                <div>
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', data_get($user, 'tempat_lahir', 'depok')) }}" placeholder="depok">
                </div>
                <div>
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', data_get($user, 'tanggal_lahir', '2007-03-23')) }}">
                </div>
            </div>

            <label>No. Telepon</label>
            <input type="text" name="no_telepon" value="{{ old('no_telepon', data_get($user, 'no_telepon', '081213801264')) }}" placeholder="081213801264">

            <button type="submit" class="btn-simpan">SIMPAN →</button>
        </form>
    </div>

    {{-- ===== CARD 2 : UBAH PASSWORD ===== --}}
    @if(Route::has('password.update'))
    <div class="edit-card">
        <h2>UBAH <span>PASSWORD</span></h2>
        <p class="subtitle">Pastikan password baru kamu aman dan mudah diingat.</p>

        @if(session('status') == 'password-updated')
            <div class="success">Password berhasil diubah.</div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')

            <label>Password Lama</label>
            <input type="password" name="current_password" placeholder="Masukkan password lama" required>
            @error('current_password') <div class="error">{{ $message }}</div> @enderror

            <label>Password Baru</label>
            <input type="password" name="password" placeholder="Masukkan password baru" required>
            @error('password') <div class="error">{{ $message }}</div> @enderror

            <label>Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi password baru" required>

            <button type="submit" class="btn-simpan">UBAH PASSWORD →</button>
        </form>
    </div>
    @endif

</div>

<script>
    function previewFotoProfil(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewFoto').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection