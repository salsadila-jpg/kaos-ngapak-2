@extends('layouts.shop')

@section('content')
<h2>Pesanan masuk</h2>

@forelse ($pesanan as $item)
    <div style="background:#fff; border:1px solid #eee; border-radius:12px; padding:16px; margin-bottom:12px;">
        <strong>#{{ $item->id }} · {{ $item->pengguna?->name }}</strong><br>
        {{ $item->tanggal_pesanan?->format('d/m/Y H:i') }}<br>
        Alamat: {{ $item->alamat }}

        <ul>
            @foreach ($item->detailPesanan as $detail)
                <li>{{ $detail->produk?->name ?? 'Produk tidak tersedia' }} x{{ $detail->jumlah }}</li>
            @endforeach
        </ul>

        <p><strong>Total: Rp {{ number_format($item->total_harga, 0, ',', '.') }}</strong></p>

        <form method="POST" action="{{ route('admin.pesanan.update', $item) }}">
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
