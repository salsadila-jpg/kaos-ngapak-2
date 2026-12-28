<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - Kaos Ngapak</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 30px 15px;
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        h2 {
            margin-top: 0;
            color: #198754;
        }

        .deskripsi {
            color: #666;
            margin-bottom: 25px;
        }

        .pesanan {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 18px;
            margin-bottom: 15px;
        }

        .baris {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .status {
            display: inline-block;
            background: #fff3cd;
            color: #856404;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 13px;
        }

        .detail {
            display: inline-block;
            background: #198754;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
            margin-top: 5px;
        }

        .detail:hover {
            background: #146c43;
        }

        .kosong {
            padding: 35px 15px;
            text-align: center;
            color: #777;
            border: 1px dashed #ccc;
            border-radius: 8px;
        }

        .kembali {
            display: inline-block;
            margin-bottom: 20px;
            color: #198754;
            text-decoration: none;
        }

        .kembali:hover {
            text-decoration: underline;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 18px;
            }

            .baris {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <a href="{{ route('catalog.index') }}" class="kembali">
            &larr; Kembali ke Katalog
        </a>

        <h2>Pesanan Saya</h2>

        <p class="deskripsi">
            Berikut adalah daftar pesanan yang pernah kamu buat.
        </p>

        @forelse ($pesanan as $item)

            <div class="pesanan">

                <div class="baris">
                    <strong>
                        Pesanan #{{ $item->id }}
                    </strong>

                    <span class="status">
                        {{ ucfirst($item->status_pesanan) }}
                    </span>
                </div>

                <div class="baris">
                    <span>Tanggal Pesanan</span>

                    <strong>
                        {{ $item->tanggal_pesanan?->format('d-m-Y H:i') ?? '-' }}
                    </strong>
                </div>

                <div class="baris">
                    <span>Total Harga</span>

                    <strong>
                        Rp{{ number_format((float) $item->total_harga, 0, ',', '.') }}
                    </strong>
                </div>

                <a
                    href="{{ route('pesanan.detail', $item->id) }}"
                    class="detail"
                >
                    Lihat Detail
                </a>

            </div>

        @empty

            <div class="kosong">
                <p>Kamu belum memiliki pesanan.</p>
            </div>

        @endforelse

        <div class="pagination">
            {{ $pesanan->links() }}
        </div>

    </div>
</body>
</html>