<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Transaksi #{{ $order->id }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #e2e8f0; padding: 30px 20px; display: flex; justify-content: center; }
        .struk { width: 100%; max-width: 580px; background: #fff; border-radius: 16px; padding: 32px; color: #0f172a; }
        .header { text-align: center; border-bottom: 2px dashed #cbd5e1; padding-bottom: 18px; margin-bottom: 18px; }
        .header h1 { font-family: 'Orbitron', sans-serif; font-size: 20px; letter-spacing: 1px; }
        .header h1 span { color: #00b8cc; }
        .header p { color: #64748b; font-size: 12px; margin-top: 4px; }
        .info { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 13px; margin-bottom: 18px; }
        .info div span { color: #64748b; display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
        .info div b { font-size: 14px; }
        .status { display: inline-block; background: #dcfce7; color: #166534; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 99px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; margin-bottom: 18px; }
        table thead th { text-align: left; border-bottom: 2px solid #0f172a; padding: 8px 4px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
        table tbody td { padding: 10px 4px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        table tbody td:last-child, table thead th:last-child { text-align: right; }
        .total-box { border-top: 2px dashed #cbd5e1; padding-top: 14px; font-size: 13px; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 6px; color: #475569; }
        .total-row.grand { font-size: 16px; font-weight: 800; color: #0f172a; margin-top: 10px; }
        .footer { text-align: center; margin-top: 22px; border-top: 2px dashed #cbd5e1; padding-top: 14px; color: #64748b; font-size: 12px; }
        .btn-print { display: block; width: 100%; background: #00f0ff; color: #050810; font-weight: 800; padding: 12px; border-radius: 10px; border: none; cursor: pointer; margin-top: 20px; font-size: 14px; }
        .btn-back { display: block; text-align: center; color: #64748b; font-size: 13px; margin-top: 10px; text-decoration: none; }
        @media print {
            body { background: #fff; padding: 0; }
            .btn-print, .btn-back { display: none !important; }
            .struk { border-radius: 0; padding: 20px; max-width: 100%; }
        }
    </style>
</head>
<body>

<div class="struk">
    <div class="header">
        <h1>SIM<span>//MAHASISWA</span> - TOKO</h1>
        <p>Jl. Pendidikan No. 1, Bogor, Jawa Barat<br>Telp: (0251) 123-456 | Email: toko@simmahasiswa.id</p>
    </div>

    <div class="info">
        <div><span>No. Transaksi</span><b>#TRX-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</b></div>
        <div><span>Tanggal</span><b>{{ $order->created_at->format('d-m-Y H:i') }}</b></div>
        <div><span>Nama Pembeli</span><b>{{ $order->nama_pembeli }}</b></div>
        <div><span>Status</span><span class="status">✓ {{ $order->status }}</span></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th style="text-align:center;">Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>
                    <b>{{ $item->product->name ?? 'Produk dihapus' }}</b><br>
                    <span style="color:#64748b; font-size:11px;">{{ $item->product->descriptions ?? '' }}</span>
                </td>
                <td style="text-align:center;">{{ $item->qty }} pcs</td>
                <td>Rp {{ number_format($item->harga) }}</td>
                <td>Rp {{ number_format($item->harga * $item->qty) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-box">
        <div class="total-row"><span>Total Item</span><span>{{ $order->items->sum('qty') }} pcs</span></div>
        <div class="total-row"><span>Metode Pembayaran</span><span>Transfer / Cash</span></div>
        <div class="total-row grand"><span>TOTAL BAYAR</span><span>Rp {{ number_format($order->total_harga) }}</span></div>
    </div>

    <div class="footer">
        Terima kasih sudah berbelanja di SIM//MAHASISWA TOKO<br>
        Barang yang sudah dibeli tidak dapat dikembalikan.<br><br>
        <b>*** BUKTI TRANSAKSI RESMI ***</b><br>
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </div>

    <button onclick="window.print()" class="btn-print">🖨️ CETAK / SIMPAN PDF</button>
    <a href="{{ route('riwayat') }}" class="btn-back">← Kembali ke Riwayat</a>
</div>

</body>
</html>