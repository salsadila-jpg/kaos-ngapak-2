<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Pesanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_berhasil_membuat_pesanan_dan_mengurangi_stok(): void
    {
        $user = User::factory()->create();

        $produk = Product::create([
            'name' => 'Kaos Ngapak',
            'description' => 'Kaos khas Ngapak',
            'category' => 'konveksi',
            'price' => 50000,
            'stock' => 10,
            'image' => null,
        ]);

        $response = $this->actingAs($user)
            ->withSession([
                'checkout_produk' => [
                    $produk->id => [
                        'id' => $produk->id,
                        'jumlah' => 2,
                    ],
                ],
            ])
            ->post('/checkout', [
                'alamat' => 'Purwokerto',
            ]);

        $pesanan = Pesanan::first();

        $this->assertNotNull(
            $pesanan,
            'Checkout tidak berhasil membuat pesanan.'
        );

        $response->assertRedirect(
            route('pesanan.detail', $pesanan->id)
        );

        $this->assertDatabaseHas('pesanan', [
            'id_pengguna' => $user->id,
            'alamat' => 'Purwokerto',
            'status_pesanan' => 'menunggu',
            'total_harga' => 100000,
        ]);

        $this->assertDatabaseHas('detail_pesanan', [
            'id_pesanan' => $pesanan->id,
            'product_id' => $produk->id,
            'jumlah' => 2,
            'subtotal' => 100000,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $produk->id,
            'stock' => 8,
        ]);

        $this->assertFalse(
            session()->has('checkout_produk')
        );
    }
}
