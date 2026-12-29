@extends('layouts.shop')

@push('styles')
<style>
    .pm-judul { margin: 8px 0 16px; }
    .pm-card { background:#fff; border:1px solid #f0dede; border-radius:16px; padding:18px 20px; margin-bottom:14px; box-shadow:0 2px 10px rgba(0,0,0,.04); }
    .pm-atas { display:flex; justify-content:space-between; align-items:flex-start; gap:10px; }
    .pm-nama { font-weight:700; font-size:16px; }
    .pm-info { color:#777; font-size:13px; margin-top:2px; }
    .pm-badge { padding:4px 12px; border-radius:999px; font-size:12px; font-weight:600; white-space:nowrap; }
    .pm-menunggu { background:#fff4d6; color:#8a6500; }
    .pm-diproses { background:#e3efff; color:#1f5fbf; }
    .pm-selesai { background:#dff6e4; color:#1d7a3a; }
    .pm-dibatalkan { background:#fde4e4; color:#b4141d; }
    .pm-produk { list-style:none; padding:10px 0; margin:12px 0; border-top:1px solid #f1f1f1; border-bottom:1px solid #f1f1f1; font-size:14px; }
    .pm-bawah { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:10px; }
    .pm-total { font-weight:700; color:var(--red); font-size:16px; }
    .pm-form { display:flex; gap:8px; }
    .pm-form select { padding:8px 12px; border:1px solid #ddd; border-radius:999px; font:inherit; font-size:13px; background:#fff; }
    .pm-form button { padding:8px 18px; border:0; border-radius:999px; background:var(--red); color:#fff; font:inherit; font-size:13px; font-weight:600; cursor:pointer; }
    .pm-halaman { display:flex; justify-content:space-between; margin-top:10px; }
</style>
@endpush

@section('content')
<h2 class="pm-judul">Pesanan masuk</h2>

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