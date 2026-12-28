<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Kaos Ngapak</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f6f8f6;
            color: #292929;
        }

        header {
            background: #c62828;
            color: white;
            padding: 20px 8%;
            font-size: 23px;
            font-weight: bold;
        }

        .container {
            max-width: 900px;
            margin: 35px auto;
            padding: 20px;
        }

        h2 {
            margin-bottom: 25px;
            color: #1f4d31;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        h3 {
            margin-bottom: 20px;
            color: #1f7a45;
            font-size: 18px;
        }

        .info, .produk {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 15px;
            margin-bottom: 10px;
            background: #f7f8f7;
            border-radius: 7px;
        }

        .label, .produk p { color: #777; }
        .produk p { margin-top: 8px; }

        .harga, .total span:last-child {
            color: #c62828;
            font-weight: bold;
        }

        .harga { white-space: nowrap; }

        .total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
            padding: 16px 15px;
            background: #eef9f1;
            border-radius: 7px;
            color: #1f7a45;
        }

        .status {
            display: inline-block;
            background: #fff0f0;
            color: #c62828;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            background: #c62828;
            color: white;
            padding: 13px 22px;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 10px;
            font-weight: bold;
            text-align: center;
        }

        .whatsapp-card {
            width: 100%;
            margin: 25px 0;
            padding: 30px 35px 28px;
            background: #ffffff;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 3px 14px rgba(0,0,0,0.08);
        }

        .whatsapp-icon {
            width: 112px;
            height: 112px;
            margin: 0 auto 22px;
            display: block;
            border-radius: 50%;
            object-fit: contain;
            object-position: center;
        }

        .whatsapp-header {
            margin-bottom: 10px;
            color: #292929;
            font-family: Georgia, serif;
            font-size: 24px;
            font-weight: bold;
        }

        .whatsapp-copy {
            margin-bottom: 24px;
            color: #555;
            font-family: Georgia, serif;
            font-size: 15px;
            line-height: 1.5;
        }

        .whatsapp-actions {
            display: flex;
            align-items: center;
            gap: 18px;
            max-width: 520px;
            margin: 0 auto;
        }

        .admin-avatar-wrap {
            width: 60px;
            height: 60px;
            flex: 0 0 60px;
            border-radius: 50%;
            overflow: hidden;
        }

        .admin-avatar {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            object-position: center;
            transform: scale(1.28);
        }

        .btn-whatsapp {
            flex: 1;
            background: #d71920;
            margin-top: 0;
            padding: 14px 18px;
            border-radius: 9px;
        }

        .btn-whatsapp-disabled {
            opacity: 0.55;
            cursor: not-allowed;
            pointer-events: none;
        }

        @media (max-width: 600px) {
            .container { padding: 15px; }
            .card { padding: 20px; }
            .info, .produk { flex-direction: column; }
            .whatsapp-card { padding: 26px 20px 22px; }
            .whatsapp-icon { width: 96px; height: 96px; font-size: 56px; }
            .whatsapp-header { font-size: 22px; }
            .whatsapp-actions { gap: 12px; }
            .admin-avatar-wrap { width: 54px; height: 54px; flex-basis: 54px; }
            .btn-whatsapp { padding: 13px 10px; }
            .total { font-size: 18px; }
        }
    </style>
</head>

<body>
<header>KAOS NGAPAK</header>

<div class="container">
    <h2>Detail Pesanan</h2>

    <div class="card">
        <h3>Informasi Pesanan</h3>

        <div class="info">
            <span class="label">ID Pesanan</span>
            <strong>#{{ $pesanan->id }}</strong>
        </div>

        <div class="info">
            <span class="label">Tanggal Pesanan</span>
            <span>{{ $pesanan->tanggal_pesanan->format('d-m-Y H:i') }}</span>
        </div>

        <div class="info">
            <span class="label">Status</span>
            <span class="status">{{ ucfirst($pesanan->status_pesanan) }}</span>
        </div>

        <div class="info">
            <span class="label">Alamat Pengiriman</span>
            <span>{{ $pesanan->alamat }}</span>
        </div>
    </div>

    <div class="card">
        <h3>Produk Pesanan</h3>

        @forelse ($pesanan->detailPesanan as $detail)
            <div class="produk">
                <div>
                    <strong>
                        {{ $detail->produk?->name ?? 'Informasi produk pesanan lama tidak tersedia' }}
                    </strong>

                    <p>Jumlah: {{ $detail->jumlah }}</p>

                    @if ($detail->produk)
                        <p>
                            Harga satuan:
                            Rp{{ number_format($detail->produk->price, 0, ',', '.') }}
                        </p>
                    @else
                        <p>Harga satuan tidak tercatat.</p>
                    @endif
                </div>

                <div class="harga">
                    Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                </div>
            </div>
        @empty
            <p>Belum ada detail produk untuk pesanan ini.</p>
        @endforelse

        <div class="total">
            <span>Total Pesanan</span>
            <span>
                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <a href="{{ route('pesanan.index') }}" class="btn">
        Kembali ke Daftar Pesanan
    </a>

        <div class="whatsapp-card">
            <img src="{{ asset('images/whatsapp-admin-icon-transparent.png') }}"
                 alt="WhatsApp"
                 class="whatsapp-icon">

            <div class="whatsapp-header">Konfirmasi Pesanan</div>

            <p class="whatsapp-copy">
                Silakan hubungi Admin via WhatsApp
            </p>

            <div class="whatsapp-actions">
                <span class="admin-avatar-wrap">
                    <img src="{{ asset('images/admin-avatar-transparent.png') }}"
                         alt="Admin"
                         class="admin-avatar">
                </span>

                @if ($whatsappUrl)
                    <a href="{{ $whatsappUrl }}"
                       class="btn btn-whatsapp"
                       target="_blank"
                       rel="noopener noreferrer">
                        Hubungi Admin di sini
                    </a>
                @else
                    <span class="btn btn-whatsapp btn-whatsapp-disabled"
                          aria-disabled="true">
                        Hubungi Admin di sini
                    </span>
                @endif
            </div>
        </div>
</div>
</body>
</html>
