<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PelangganPesananUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_upload_a_payment_photo_of_five_megabytes(): void
    {
        Storage::fake('public');
        [$customerUser, $order] = $this->createCustomerAndOrder();
        $photo = UploadedFile::fake()->image('payment.jpg')->size(5120);

        $response = $this->actingAs($customerUser, 'pelanggan')
            ->post(route('pelanggan.pembayaran.upload', $order->id_pesanan), [
                'bukti_transfer' => $photo,
            ]);

        $response->assertRedirect();
        $payment = Pembayaran::where('id_pesanan', $order->id_pesanan)->firstOrFail();
        Storage::disk('public')->assertExists($payment->bukti_transfer);
    }

    public function test_customer_cannot_upload_a_payment_photo_over_five_megabytes(): void
    {
        Storage::fake('public');
        [$customerUser, $order] = $this->createCustomerAndOrder();

        $response = $this->actingAs($customerUser, 'pelanggan')
            ->post(route('pelanggan.pembayaran.upload', $order->id_pesanan), [
                'bukti_transfer' => UploadedFile::fake()->image('payment.jpg')->size(5121),
            ]);

        $response->assertSessionHasErrors([
            'bukti_transfer' => 'Ukuran foto maksimal 5 MB.',
        ]);
        $this->assertDatabaseMissing('pembayaran', ['id_pesanan' => $order->id_pesanan]);
        Storage::disk('public')->assertEmpty();
    }

    /**
     * @return array{0: User, 1: Pesanan}
     */
    private function createCustomerAndOrder(): array
    {
        $user = User::create([
            'nama' => 'Pelanggan Uji',
            'email' => 'pelanggan-upload@example.test',
            'password' => 'password',
            'role' => 'pelanggan',
        ]);
        $customer = Pelanggan::create([
            'id_user' => $user->id_user,
            'no_hp' => '081234567890',
            'alamat' => 'Alamat untuk pengujian.',
        ]);
        $order = Pesanan::create([
            'id_pelanggan' => $customer->id_pelanggan,
            'tanggal_pesan' => now(),
            'tanggal_pengantaran' => now()->addDay(),
            'alamat_pengantaran' => 'Alamat pengantaran untuk pengujian.',
            'total_harga' => 15000,
            'status_pesanan' => 'Menunggu Konfirmasi',
        ]);

        return [$user, $order];
    }
}
