@extends('desain.layout')

@section('judul', 'Detail Pengajuan Desain')

@section('isi')
@php
    $nomorWa = '+6285712131914'; // ganti dengan nomor WhatsApp toko
    $pesan = "Halo, saya mau konfirmasi pengajuan desain.\n"
           . "Nama desain: {$desain->nama_desain}\n"
           . "Deskripsi: {$desain->deskripsi}\n"
           . "Nama: {$desain->pengguna?->name}";
@endphp

<h1>Detail pengajuan desain</h1>

<div class="kartu">
    <img src="{{ $desain->gambar_desain }}" width="300" style="border-radius: 12px; max-width: 100%;">

    <table style="margin-top: 16px;">
        <tr><th>Nama desain</th><td>{{ $desain->nama_desain }}</td></tr>
        <tr><th>Deskripsi</th><td>{{ $desain->deskripsi }}</td></tr>
        <tr><th>Nama pelanggan</th><td>{{ $desain->pengguna?->name }}</td></tr>
        <tr><th>Email pelanggan</th><td>{{ $desain->pengguna?->email }}</td></tr>
        <tr><th>Tanggal</th><td>{{ $desain->created_at->format('d/m/Y H:i') }}</td></tr>
        <tr><th>Status</th><td><span class="status status-{{ $desain->status }}">{{ ucfirst($desain->status) }}</span></td></tr>
    </table>

    <div class="aksi" style="margin-top: 20px;">
        <a href="{{ route('desain.index') }}" class="tombol">Kembali</a>
        <a href="https://wa.me/{{ $nomorWa }}?text={{ rawurlencode($pesan) }}" target="_blank" class="tombol tombol-merah">
            Konfirmasi Desain Via WhatsApp
        </a>
        @if ($desain->status == 'menunggu')
            <a href="{{ route('desain.edit', $desain) }}" class="tombol tombol-merah">Ubah</a>
        @endif
    </div>
</div>
@endsection