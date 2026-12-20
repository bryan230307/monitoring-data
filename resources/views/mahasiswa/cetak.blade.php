<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa - Cetak</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }

        body {
            background: #050810;
            color: #0f172a;
            padding: 30px;
        }

        .cetak-wrapper {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(0, 240, 255, 0.40);
            box-shadow: 0 0 35px rgba(0, 240, 255, 0.20);
        }

        .header {
            background: #050810;
            background-image:
                linear-gradient(rgba(0,240,255,0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,240,255,0.07) 1px, transparent 1px);
            background-size: 28px 28px;
            padding: 28px 32px;
            text-align: center;
            border-bottom: 3px solid #00f0ff;
        }

        .header .tag {
            display: inline-block;
            font-size: 10px;
            letter-spacing: 2px;
            color: #00f0ff;
            border: 1px solid rgba(0, 240, 255, 0.50);
            padding: 6px 12px;
            border-radius: 99px;
            margin-bottom: 10px;
        }

        .header h2 {
            color: #fff;
            font-size: 24px;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .header p {
            color: #94a3b8;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        .content { padding: 28px 32px 32px; }

        .info {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #64748b;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        table thead th {
            background: #0a1223;
            color: #00f0ff;
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-align: left;
            padding: 12px 12px;
            border: 1px solid #0a1223;
        }

        table tbody td {
            padding: 11px 12px;
            border: 1px solid #e2e8f0;
            color: #1e293b;
            vertical-align: middle;
        }

        table tbody tr:nth-child(even) td {
            background: #f8fafc;
        }

        table tbody td:first-child {
            text-align: center;
            color: #64748b;
            width: 50px;
        }

        table tbody td:nth-child(3) {
            font-weight: 700;
            white-space: nowrap;
        }

        /* Foto di tabel cetak */
        .foto-cetak {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #00f0ff;
            display: block;
            margin: 0 auto;
        }

        .no-foto {
            font-size: 11px;
            color: #94a3b8;
            text-align: center;
            display: block;
        }

        .footer {
            margin-top: 22px;
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #64748b;
            padding-top: 14px;
            border-top: 1px solid #e2e8f0;
        }

        .footer b { color: #0f172a; }

        @media print {
            body { background: #fff; padding: 0; }
            .cetak-wrapper { box-shadow: none; border: none; border-radius: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="cetak-wrapper">
        <div class="header">
            <div class="tag">DATA // MAHASISWA</div>
            <h2>DATA MAHASISWA</h2>
            <p>SISTEM INFORMASI MAHASISWA</p>
        </div>

        <div class="content">
            <div class="info">
                <span>Total Mahasiswa: <b>{{ count($mahasiswas ?? $mahasiswa ?? []) }} Mahasiswa</b></span>
                <span>Tanggal Cetak: {{ now()->format('d-m-Y H:i') }}</span>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Jurusan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswas ?? $mahasiswa ?? [] as $index => $m)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="text-align:center; width:80px;">
                            @php
                                $fotoCetak = data_get($m, 'image') ?? data_get($m, 'foto') ?? data_get($m, 'photo') ?? data_get($m, 'gambar');
                            @endphp
                            @if($fotoCetak)
                                <img src="{{ asset('storage/' . $fotoCetak) }}" alt="Foto {{ data_get($m, 'nama_mahasiswa') }}" class="foto-cetak">
                            @else
                                <span class="no-foto">Belum ada foto</span>
                            @endif
                        </td>
                        <td>{{ data_get($m, 'nim') }}</td>
                        <td>{{ data_get($m, 'nama_mahasiswa') ?? data_get($m, 'nama') ?? data_get($m, 'name') }}</td>
                        <td>{{ data_get($m, 'jurusan') ?? data_get($m, 'program_studi') ?? data_get($m, 'prodi') ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:#64748b; padding:20px;">Belum ada data mahasiswa.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="footer">
                <span>Dicetak oleh: <b>{{ auth()->user()->name ?? 'Admin' }}</b></span>
                <span>SIM // MAHASISWA</span>
            </div>
        </div>
    </div>

    <p class="no-print" style="text-align:center; margin-top:16px; color:#64748b; font-size:12px;">Tekan Ctrl + P untuk mencetak / simpan sebagai PDF</p>

</body>
</html>