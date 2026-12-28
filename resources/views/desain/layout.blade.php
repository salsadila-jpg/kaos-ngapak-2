@extends('layouts.shop')

@section('title')@yield('judul') - Kaos Ngapak @endsection

@section('body_class', 'warm')

@push('styles')
<style>
    h1 { font-family: 'Libre Baskerville', serif; font-size: 22px; margin: 0 0 20px; }
    .judul-halaman { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
    .judul-halaman h1 { margin: 0; }
    .judul-halaman a { font-size: 22px; }
    .baris { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 20px; }
    .baris h1 { margin: 0; }
    .kartu { background: #fff; border: 1px solid #eadfdc; border-radius: 16px; padding: 24px; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; font-size: 14px; color: #555; padding: 12px; border-bottom: 1px solid #eee; }
    td { padding: 12px; border-bottom: 1px solid #f2f2f2; vertical-align: middle; }
    .gambar-kecil { width: 56px; height: 56px; object-fit: cover; border-radius: 8px; }
    .tombol { display: inline-block; padding: 8px 18px; border-radius: 999px; font-size: 14px; font-weight: 600; cursor: pointer; border: 1px solid #ddd; background: #fff; color: #222; font-family: inherit; }
    .tombol-merah { background: var(--red); border-color: var(--red); color: #fff; }
    .tombol-hapus { border-color: var(--red); color: var(--red); }
    .tombol-penuh { display: block; width: 100%; padding: 14px; border: none; border-radius: 12px; background: var(--red); color: #fff; font-family: 'Libre Baskerville', serif; font-size: 15px; text-align: center; cursor: pointer; margin-top: 24px; }
    .aksi { display: flex; gap: 6px; }
    .aksi form { margin: 0; }
    .status { padding: 4px 12px; border-radius: 999px; font-size: 13px; font-weight: 600; }
    .status-menunggu { background: #fff4d6; color: #8a6500; }
    .status-diterima { background: #ddf5e3; color: #1d7a3a; }
    .status-ditolak { background: #fde0e0; color: #b3141a; }
    .kotak-unggah { display: block; border: 1px solid #eadfdc; border-radius: 16px; background: #fff; padding: 32px 20px; text-align: center; font-family: 'Libre Baskerville', serif; cursor: pointer; }
    .kotak-unggah p { margin: 8px 0; font-size: 14px; }
    .kotak-unggah .pilih-file { display: inline-block; background: var(--red); color: #fff; padding: 6px 18px; border-radius: 6px; font-size: 13px; }
    .kotak-unggah input[type=file] { display: none; }
    .kotak-unggah .format { color: #999; font-size: 12px; margin-top: 14px; }
    .kotak-unggah .nama-file { color: var(--red); font-size: 13px; }
    .isi-desain label { display: block; font-family: 'Libre Baskerville', serif; font-weight: 700; margin: 18px 0 6px; font-size: 14px; }
    .isi-desain input, .isi-desain select, .isi-desain textarea { width: 100%; padding: 10px 12px; border: 1px solid #eadfdc; border-radius: 10px; font-size: 15px; font-family: inherit; background: #fff; }
    .error { color: var(--red); font-size: 13px; margin-top: 4px; }
    .sukses { background: #ddf5e3; color: #1d7a3a; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; }
</style>
@endpush

@section('content')
<div class="isi-desain">
    @if (session('sukses'))
        <div class="sukses">{{ session('sukses') }}</div>
    @endif

    @yield('isi')
</div>
@endsection