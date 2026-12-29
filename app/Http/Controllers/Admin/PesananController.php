<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with('pengguna', 'detailPesanan.produk')
            ->latest('tanggal_pesanan')
            ->paginate(10);

        return view('admin.pesanan.index', compact('pesanan'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status_pesanan' => 'required|in:menunggu,diproses,selesai,dibatalkan',
        ]);

        $pesanan->update($data);

        return back();
    }
}