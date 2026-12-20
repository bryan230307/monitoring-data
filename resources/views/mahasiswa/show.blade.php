<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Mahasiswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        h2 {
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        .foto {
            text-align: center;
            margin-bottom: 25px;
        }

        .foto img {
            width: 160px;
            height: 160px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .info {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .info strong {
            display: inline-block;
            width: 150px;
            color: #334155;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 16px;
            background: #1e3a8a;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .tanpa-foto {
            color: #64748b;
            font-style: italic;
        }
    </style>
</head>

<body>
    <div class="container">

        <h2>Detail Mahasiswa</h2>

        {{-- Foto mahasiswa --}}
        <div class="foto">
            @if ($mahasiswa->image)
                <img
                    src="{{ asset('storage/' . $mahasiswa->image) }}"
                    alt="Foto {{ $mahasiswa->nama_mahasiswa }}"
                >
            @else
                <p class="tanpa-foto">Belum ada gambar mahasiswa.</p>
            @endif
        </div>

        {{-- Informasi mahasiswa --}}
        <div class="info">
            <strong>NIM:</strong>
            {{ $mahasiswa->nim }}
        </div>

        <div class="info">
            <strong>Nama Mahasiswa:</strong>
            {{ $mahasiswa->nama_mahasiswa }}
        </div>

        <div class="info">
            <strong>Alamat:</strong>
            {{ $mahasiswa->alamat ?? '-' }}
        </div>

        {{-- Tombol kembali --}}
        <a href="{{ route('mahasiswa.index') }}" class="btn">
            ← Kembali ke Daftar Mahasiswa
        </a>

    </div>
</body>
</html>