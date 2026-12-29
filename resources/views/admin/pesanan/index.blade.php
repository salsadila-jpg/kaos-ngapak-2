@extends('layouts.shop')

@section('content')
<style>
    .pm-card { background:#fff; border:1px solid #f0dede; border-radius:16px; padding:18px 20px; margin-bottom:14px; box-shadow:0 2px 10px rgba(0,0,0,.04); }
    .pm-atas, .pm-bawah { display:flex; flex-wrap:wrap; justify-content:space-between; gap:10px; }
    .pm-bawah { align-items:center; }
    .pm-nama { font-weight:700; }
    .pm-info { color:#777; font-size:13px; }
    .pm-badge { align-self:flex-start; padding:4px 12px; border-radius:999px; font-size:12px; font-weight:600; }
    .pm-menunggu { background:#fff4d6; color:#8a6500; }
    .pm-diproses { background:#e3efff; color:#1f5fbf; }
    .pm-selesai { background:#dff6e4; color:#1d7a3a; }
    .pm-dibatalkan { background:#fde4e4; color:#b4141d; }
    .pm-produk { list-style:none; padding:10px 0; margin:12px 0; border-top:1px solid #f1f1f1; border-bottom:1px solid #f1f1f1; font-size:14px; }
    .pm-total { font-weight:700; color:#d7121f; }
    .pm-form { display:flex; gap:8px; }
    .pm-form select, .pm-form button { padding:8px 16px; border-radius:999px; border:1px solid #ddd; font:inherit; font-size:13px; background:#fff; }
    .pm-form button { background:#d7121f; border-color:#d7121f; color:#fff; font-weight:600; cursor:pointer; }
</style>

<h2>Pesanan masuk</h2>

@forelse ($pesanan as $item)
    <div class="pm-card">
        <div class="pm-atas">
            <div>
                <div class="pm-nama">#{{ $item->id }} · {{ $item->pengguna?->name }}</div>
                <div class="pm-info">{{ $item->tanggal_pesanan?->format('d/m/Y H:i') }}</div>
                <div class="pm-info">Alamat: {{ $item->alamat }}</div>
            </div>
            <span class="pm-badge pm-{{ $item->status_pesanan }}">{{ ucfirst($item->status_pesanan) }}</span>
        </div>

        <ul class="pm-produk">
            @foreach ($item->detailPesanan as $detail)
                <li>{{ $detail->produk?->name ?? 'Produk tidak tersedia' }} <strong>x{{ $detail->jumlah }}</strong></li>
            @endforeach
        </ul>

        <div class="pm-bawah">
            <span class="pm-total">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</span>
            <form method="POST" action="{{ route('admin.pesanan.update', $item) }}" class="pm-form">
                @csrf
                @method('PATCH')
                <select name="status_pesanan">
                    @foreach (['menunggu', 'diproses', 'selesai', 'dibatalkan'] as $status)
                        <option value="{{ $status }}" @selected($item->status_pesanan === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button type="submit">Simpan</button>
            </form>
        </div>
    </div>
@empty
    <p>Belum ada pesanan.</p>
@endforelse

@if ($pesanan->previousPageUrl())
    <a href="{{ $pesanan->previousPageUrl() }}">Sebelumnya</a>
@endif
@if ($pesanan->hasMorePages())
    <a href="{{ $pesanan->nextPageUrl() }}">Berikutnya</a>
@endif
<div style="height:90px"></div>
@endsection