<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuSeederTest extends TestCase
{
    use RefreshDatabase;

    private const OFFICIAL_MENUS = [
        'Paket 1 (Nasi, Ayam Geprek Original, Es Teh Manis)' => [
            'Paket Hemat',
            18000,
            'Paket hemat lengkap nasi putih hangat, ayam geprek original sambal bawang, dan es teh manis segar.',
        ],
        'Paket 2 (Nasi, Ayam Geprek Mozzarella, Es Jeruk)' => [
            'Paket Hemat',
            23000,
            'Paket komplit nasi putih, ayam geprek lelehan keju mozzarella, dan es jeruk segar.',
        ],
        'Nasi Ayam Geprek Original' => [
            'Paket Geprek',
            15000,
            'Ayam goreng krispi dengan sambal bawang khas, disajikan dengan nasi hangat, timun, dan selada segar.',
        ],
        'Nasi Ayam Geprek Sambal Ijo' => [
            'Paket Geprek',
            16000,
            'Ayam geprek krispi berpadu sambal cabai hijau segar yang gurih dan pedas nikmat.',
        ],
        'Nasi Ayam Geprek Mozzarella' => [
            'Paket Geprek',
            20000,
            'Ayam geprek pedas gurih dengan topping lelehan keju mozzarella panggang yang lumer.',
        ],
        'Nasi Ayam Geprek Kremes' => [
            'Paket Geprek',
            17000,
            'Nasi hangat dengan ayam geprek sambal bawang ditambah taburan kremesan renyah gurih.',
        ],
        'Nasi Telur Geprek Krispi' => [
            'Paket Geprek',
            12000,
            'Telur dadar krispi digeprek dengan sambal bawang dadak dan nasi putih hangat.',
        ],
        'Kulit Ayam Crispy' => [
            'Lauk Tambahan',
            10000,
            'Kulit ayam goreng tepung super renyah dan gurih.',
        ],
        'Tempe Mendoan' => [
            'Lauk Tambahan',
            8000,
            'Tempe mendoan hangat digoreng garing di luar dan lembut di dalam.',
        ],
        'Tahu Crispy' => [
            'Lauk Tambahan',
            8000,
            'Potongan tahu goreng renyah cocok sebagai pendamping makan.',
        ],
        'Telur Dadar / Ceplok' => [
            'Lauk Tambahan',
            5000,
            'Pilihan telur dadar gurih atau telur mata sapi.',
        ],
        'Es Teh Manis' => [
            'Minuman',
            5000,
            'Teh manis dingin segar pelepas dahaga.',
        ],
        'Es Jeruk Segar' => [
            'Minuman',
            7000,
            'Perasan jeruk asli dingin yang manis dan menyegarkan.',
        ],
        'Es Lemon Tea' => [
            'Minuman',
            8000,
            'Perpaduan teh pilihan dan kesegaran perasan lemon.',
        ],
        'Air Mineral' => [
            'Minuman',
            4000,
            'Air mineral kemasan dingin/normal.',
        ],
        'Nasi Putih' => [
            'Add On',
            4000,
            'Tambahan 1 porsi nasi putih hangat tabur bawang goreng.',
        ],
        'Ekstra Sambal Bawang / Ijo' => [
            'Add On',
            3000,
            'Tambahan porsi sambal ulek dadakan pilihan (bawang atau cabai hijau).',
        ],
        'Ekstra Kremesan' => [
            'Add On',
            3000,
            'Tambahan taburan kremesan renyah khas Dapur Ayam Geprek.',
        ],
    ];

    public function test_seeder_syncs_official_menu_and_archives_legacy_items_without_deleting_order_history(): void
    {
        $matchingMenu = $this->createMenu([
            'nama_menu' => 'Es Teh Manis',
            'kategori_menu' => 'Minuman',
            'harga' => 4500,
            'stok_porsi' => 11,
            'foto' => 'menu/es-teh-manis.jpg',
        ]);
        $unrelatedLegacyMenu = $this->createMenu(['nama_menu' => 'Menu Lama Tanpa Pesanan']);
        $historicalMenu = $this->createMenu(['nama_menu' => 'Menu Lama Ber-riwayat']);
        $activeOrderMenu = $this->createMenu(['nama_menu' => 'Menu Lama Dalam Pesanan']);

        $customer = $this->createCustomer();
        $completedOrder = $this->createOrder($customer, 'Selesai');
        $activeOrder = $this->createOrder($customer, 'Sedang Dimasak');

        $historicalDetail = DetailPesanan::create([
            'id_pesanan' => $completedOrder->id_pesanan,
            'id_menu' => $historicalMenu->id_menu,
            'jumlah' => 1,
            'harga_satuan' => 10000,
            'subtotal' => 10000,
        ]);
        $activeOrderDetail = DetailPesanan::create([
            'id_pesanan' => $activeOrder->id_pesanan,
            'id_menu' => $activeOrderMenu->id_menu,
            'jumlah' => 1,
            'harga_satuan' => 10000,
            'subtotal' => 10000,
        ]);

        $this->seed(MenuSeeder::class);
        $this->seed(MenuSeeder::class);

        foreach (self::OFFICIAL_MENUS as $name => [$category, $price, $description]) {
            $this->assertDatabaseHas('menu', [
                'nama_menu' => $name,
                'kategori_menu' => $category,
                'harga' => $price,
                'deskripsi' => $description,
                'is_active' => 1,
            ]);
        }

        $this->assertSame(18, Menu::whereIn('nama_menu', array_keys(self::OFFICIAL_MENUS))->count());
        $this->assertSame('menu/es-teh-manis.jpg', $matchingMenu->fresh()->foto);
        $this->assertSame(11, $matchingMenu->fresh()->stok_porsi);
        $this->assertSame(25, Menu::where('nama_menu', 'Paket 1 (Nasi, Ayam Geprek Original, Es Teh Manis)')->value('stok_porsi'));

        $this->assertFalse($unrelatedLegacyMenu->fresh()->is_active);
        $this->assertFalse($historicalMenu->fresh()->is_active);
        $this->assertTrue($activeOrderMenu->fresh()->is_active);
        $this->assertModelExists($historicalMenu->fresh());
        $this->assertModelExists($historicalDetail->fresh());
        $this->assertModelExists($activeOrderDetail->fresh());
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createMenu(array $attributes): Menu
    {
        return Menu::create(array_merge([
            'nama_menu' => 'Menu Uji',
            'kategori_menu' => 'Paket Geprek',
            'harga' => 10000,
            'stok_porsi' => 25,
            'deskripsi' => 'Deskripsi menu uji.',
            'status_menu' => 'Tersedia',
        ], $attributes));
    }

    private function createCustomer(): Pelanggan
    {
        $user = User::create([
            'nama' => 'Pelanggan Uji',
            'email' => 'pelanggan-uji@example.test',
            'password' => 'password',
            'role' => 'pelanggan',
        ]);

        return Pelanggan::create([
            'id_user' => $user->id_user,
            'no_hp' => '081234567890',
            'alamat' => 'Alamat pelanggan untuk pengujian.',
        ]);
    }

    private function createOrder(Pelanggan $customer, string $status): Pesanan
    {
        return Pesanan::create([
            'id_pelanggan' => $customer->id_pelanggan,
            'tanggal_pesan' => now(),
            'tanggal_pengantaran' => now()->addDay(),
            'alamat_pengantaran' => 'Alamat pengantaran untuk pengujian.',
            'total_harga' => 10000,
            'status_pesanan' => $status,
        ]);
    }
}
