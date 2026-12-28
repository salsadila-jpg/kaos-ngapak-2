<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    /**
     * Menampilkan daftar pesanan milik pengguna.
     */
    public function index()
    {
        $pesanan = Pesanan::where('id_pengguna', Auth::id())
            ->latest('tanggal_pesanan')
            ->paginate(10);

        return view('pesanan.index', compact('pesanan'));
    }

    /**
     * Menampilkan detail pesanan.
     */
    public function show($id)
    {
        $pesanan = Pesanan::with('detailPesanan.produk')
            ->where('id_pengguna', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        $whatsappEnabled = (bool) config('services.admin_whatsapp.enabled');
        $whatsappNumber = preg_replace('/\D+/', '', (string) config('services.admin_whatsapp.number'));
        $messageLines = [
            'Halo Admin Kaos Ngapak, saya ingin konfirmasi pesanan.',
            '',
            'ID Pesanan: #' . $pesanan->id,
            'Tanggal: ' . $pesanan->tanggal_pesanan->format('d-m-Y H:i'),
            'Alamat: ' . $pesanan->alamat,
            '',
            'Detail Produk:',
        ];

        foreach ($pesanan->detailPesanan as $detail) {
            $productName = $detail->produk?->name ?? 'Produk tidak tersedia';
            $messageLines[] = '- ' . $productName
                . ' x' . $detail->jumlah
                . ' (Rp' . number_format($detail->subtotal, 0, ',', '.') . ')';
        }

        $messageLines[] = '';
        $messageLines[] = 'Total: Rp' . number_format($pesanan->total_harga, 0, ',', '.');

        $whatsappUrl = $whatsappEnabled && $whatsappNumber
            ? 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode(implode("\n", $messageLines))
            : null;

        return view('pesanan.detail', compact('pesanan', 'whatsappUrl'));
    }
}
