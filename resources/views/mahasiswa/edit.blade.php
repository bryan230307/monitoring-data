@extends('layouts.app')

@section('content')
<style>
    .edit-wrapper {
        min-height: calc(100vh - 80px);
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 40px 20px 60px;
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

    .back-link {
        display: inline-block;
        color: #00f0ff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-bottom: 18px;
    }

    .back-link:hover { color: #fff; }

    .edit-card .tag {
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

    .edit-card h2 {
        font-family: 'Orbitron', sans-serif;
        font-size: 22px;
        color: #fff;
        letter-spacing: 1px;
        margin-bottom: 6px;
    }

    .edit-card .subtitle {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 26px;
    }

    .alert-error {
        background: rgba(255, 80, 80, 0.10);
        border: 1px solid rgba(255, 80, 80, 0.40);
        color: #fda4af;
        padding: 12px 14px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .alert-error ul { margin: 0; padding-left: 18px; }

    .form-group { margin-bottom: 18px; }

    .form-group label {
        display: block;
        margin-bottom: 7px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: #94a3b8;
    }

    .form-group input[type="text"],
    .form-group input[type="file"] {
        width: 100%;
        padding: 12px 14px;
        background: #050810;
        color: #fff;
        border: 1px solid #1e293b;
        border-radius: 10px;
        outline: none;
        font-size: 14px;
        font-family: Arial, sans-serif;
    }

    .form-group input:focus {
        border-color: #00f0ff;
        box-shadow: 0 0 0 3px rgba(0, 240, 255, 0.15);
    }

    .form-group input::placeholder { color: #475569; }

    .form-group input[type="file"] {
        color: #94a3b8;
        cursor: pointer;
        font-size: 13px;
    }

    .form-group input[type="file"]::-webkit-file-upload-button {
        background: #00f0ff;
        color: #050810;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 12px;
        margin-right: 10px;
        cursor: pointer;
    }

    .error-text {
        color: #fda4af;
        font-size: 12px;
        margin-top: 6px;
        display: block;
    }

    .foto-row {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .foto-row img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid rgba(0, 240, 255, 0.50);
        box-shadow: 0 0 18px rgba(0, 240, 255, 0.25);
        flex-shrink: 0;
    }

    .foto-hint {
        font-size: 11px;
        color: #64748b;
        margin-top: 8px;
    }

    .btn-row {
        display: flex;
        gap: 10px;
        margin-top: 8px;
    }

    .btn-primary {
        background: #00f0ff;
        color: #050810;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 13px;
        letter-spacing: 1px;
        cursor: pointer;
        text-decoration: none;
        box-shadow: 0 0 18px rgba(0, 240, 255, 0.30);
    }

    .btn-primary:hover { background: #fff; }

    .btn-secondary {
        display: inline-block;
        background: transparent;
        color: #94a3b8;
        border: 1px solid #334155;
        padding: 12px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13px;
        text-decoration: none;
    }

    .btn-secondary:hover { color: #fff; border-color: #94a3b8; }

    @media(max-width: 600px) {
        .edit-card { padding: 28px 20px; }
        .foto-row { flex-direction: column; align-items: flex-start; }
    }
</style>

@php
    $fotoMhs = data_get($mahasiswa, 'image') ?? data_get($mahasiswa, 'foto') ?? data_get($mahasiswa, 'photo') ?? data_get($mahasiswa, 'gambar');
    $fotoUrl = $fotoMhs ? asset('storage/' . $fotoMhs) : null;
@endphp

<div class="edit-wrapper">
    <div class="edit-card">
        <a href="{{ route('mahasiswa.index') }}" class="back-link">← KEMBALI</a>

        <div>
            <span class="tag">DATA // MAHASISWA</span>
        </div>
        <h2>EDIT MAHASISWA</h2>
        <p class="subtitle">Ubah data mahasiswa: {{ data_get($mahasiswa, 'nama_mahasiswa') ?? data_get($mahasiswa, 'nama') }}</p>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" value="{{ old('nim', data_get($mahasiswa, 'nim')) }}" placeholder="Masukkan NIM" required>
            </div>

            <div class="form-group">
                <label for="nama_mahasiswa">Nama Mahasiswa</label>
                <input type="text" id="nama_mahasiswa" name="nama_mahasiswa" value="{{ old('nama_mahasiswa', data_get($mahasiswa, 'nama_mahasiswa') ?? data_get($mahasiswa, 'nama')) }}" placeholder="Masukkan nama mahasiswa" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <input type="text" id="alamat" name="alamat" value="{{ old('alamat', data_get($mahasiswa, 'alamat')) }}" placeholder="Masukkan alamat">
            </div>

            <div class="form-group">
                <label for="image">Gambar Mahasiswa</label>
                <div class="foto-row">
                    @if($fotoUrl)
                        <img id="previewImg" src="{{ $fotoUrl }}" alt="Foto Mahasiswa">
                    @else
                        <img id="previewImg" src="https://ui-avatars.com/api/?name={{ urlencode(data_get($mahasiswa, 'nama_mahasiswa', 'M')) }}&background=00f0ff&color=050810&size=70" alt="Foto Mahasiswa">
                    @endif
                    <input type="file" name="image" id="image" accept="image/*" onchange="previewImage(event)">
                </div>
                @error('image')
                    <span class="error-text">{{ $message }}</span>
                @enderror
                <div class="foto-hint">Kosongkan jika tidak ingin mengganti foto. Foto lama akan tetap dipakai.</div>
            </div>

            <div class="btn-row">
                <button type="submit" class="btn-primary">UPDATE →</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection