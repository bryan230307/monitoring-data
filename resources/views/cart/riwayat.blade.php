@extends('layouts.app')

@section('content')
<style>
    .riwayat-wrapper { max-width: 900px; margin: 0 auto; padding: 30px 20px 60px; }
    .riwayat-card { background: rgba(10,18,35,0.90); border: 1px solid rgba(0,240,255,0.30); border-radius: 20px; padding: 28px; }
    .riwayat-card h2 { font-family: 'Orbitron', sans-serif; color: #fff; font-size: 20px; margin-bottom: 20px; }
    .order-box { border: 1px solid rgba(0,240,255,0.20); border-radius: 14px; padding: 16px; margin-bottom: 16px; }
    .order-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; color: #fff; font-size: 13px; font-weight: 700; margin-bottom: 10px; }
    .order-head span:last-child { color: #00f0ff; white-space: nowrap; }
    .item { display: flex; gap: 12px; align-items: center; padding: 10px 0; border-top: 1px solid rgba(255,255,255,0.06); }
    .item img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; flex-shrink: 0; background: #1e293b; }
    .item div { flex: 1; min-width: 0; }
    .item b { color: #fff; font-size: 13px; display: block; }
    .item small { color: #94a3b8; font-size: 12px; display: block; }
    .order-footer { display: flex; justify-content: flex-end; margin-top: 12px; border-top: 1px solid rgba(255,255,255,0.06); padding-top: 12px; }
    .btn-cetak { display: inline-block; background: #00f0ff; color: #050810; font-weight: 800; font-size: 12px; padding: 8px 16px; border-radius: 8px; text-decoration: none; }
    .btn-cetak:hover { background: #fff; }
    .alert-success { background: rgba(0,240,255,0.10); border: 1px solid rgba(0,240,255,0.35); color: #a5f3fc; padding: 11px 14px; border-radius: 10px; font-size: 13px; margin-bottom: 18px; }
    .empty { color: #64748b; text-align: center; padding: 30px; }
</style>

<div class="riwayat-wrapper">
    <div class="riwayat-card">
        <h2>📦 RIWAYAT PEMBELIAN</h2>

        @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif

        @forelse($orders as $order)
        {{-- 1 order = 1 kotak, jangan ada </div> yang kelewat --}}
        <div class="order-box">
            <div class="order-head">
                <span>Order #{{ $order->id }} • {{ $order->created_at->format('d-m-Y H:i') }} • {{ $order->status }}</span>
                <span>Total: Rp {{ number_format($order->total_harga) }}</span>
            </div>

            @foreach($order->items as $item)
            <div class="item">
                @if($item->product && $item->product->gambar)
                    <img src="{{ asset('storage/' . $item->product->gambar) }}" alt="{{ $item->product->name }}">
                @else
                    <img src="https://via.placeholder.com/50?text=No" alt="No Image">
                @endif
                <div>
                    <b>{{ $item->product->name ?? 'Produk dihapus' }}</b>
                    <small>Rp {{ number_format($item->harga) }} x {{ $item->qty }} = Rp {{ number_format($item->harga * $item->qty) }}</small>
                </div>
            </div>
            @endforeach

            <div class="order-footer">
                <a href="{{ route('riwayat.cetak', $order->id) }}" target="_blank" class="btn-cetak">🖨️ CETAK BUKTI</a>
            </div>
        </div>
        @empty
        <div class="empty">Belum ada riwayat pembelian.<br><a href="{{ route('home') }}" style="color:#00f0ff;">Belanja dulu →</a></div>
        @endforelse
    </div>
</div>
@endsection