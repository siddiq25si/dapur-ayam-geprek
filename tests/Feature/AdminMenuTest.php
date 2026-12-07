<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_and_edit_forms_offer_the_five_official_categories(): void
    {
        $admin = $this->createAdmin();
        $menu = $this->createMenu();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.menu.create'))
            ->assertOk()
            ->assertSee('Paket Hemat')
            ->assertSee('Paket Geprek')
            ->assertSee('Lauk Tambahan')
            ->assertSee('Minuman')
            ->assertSee('Add On');

        $this->get(route('admin.menu.edit', $menu->id_menu))
            ->assertOk()
            ->assertSee('Paket Hemat')
            ->assertSee('Paket Geprek')
            ->assertSee('Lauk Tambahan')
            ->assertSee('Minuman')
            ->assertSee('Add On');
    }

    public function test_edit_form_requires_a_category_for_legacy_menu_items(): void
    {
        $admin = $this->createAdmin();
        $legacyMenu = $this->createMenu([
            'nama_menu' => 'Menu Kategori Lama',
            'kategori_menu' => 'Paket Kotak',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.menu.edit', $legacyMenu->id_menu))
            ->assertOk()
            ->assertSee('-- Pilih kategori resmi --');
    }

    public function test_admin_menu_index_separates_active_and_archived_items(): void
    {
        $admin = $this->createAdmin();
        $activeMenu = $this->createMenu(['nama_menu' => 'Menu Aktif']);
        $archivedMenu = $this->createMenu([
            'nama_menu' => 'Menu Arsip',
            'is_active' => false,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.menu.index'))
            ->assertOk()
            ->assertSee($activeMenu->nama_menu)
            ->assertDontSee($archivedMenu->nama_menu);

        $this->get(route('admin.menu.index', ['visibility' => 'archived']))
            ->assertOk()
            ->assertSee($archivedMenu->nama_menu)
            ->assertDontSee($activeMenu->nama_menu);
    }

    public function test_admin_can_archive_a_menu_without_removing_its_order_details(): void
    {
        $admin = $this->createAdmin();
        $menu = $this->createMenu(['nama_menu' => 'Menu Ber-riwayat']);
        $customer = $this->createCustomer();
        $order = $this->createOrder($customer);
        $detail = DetailPesanan::create([
            'id_pesanan' => $order->id_pesanan,
            'id_menu' => $menu->id_menu,
            'jumlah' => 1,
            'harga_satuan' => $menu->harga,
            'subtotal' => $menu->harga,
        ]);

        $response = $this->actingAs($admin, 'admin')
            ->put(route('admin.menu.update', $menu->id_menu), [
                'nama_menu' => $menu->nama_menu,
                'kategori_menu' => 'Paket Geprek',
                'harga' => $menu->harga,
                'stok_porsi' => $menu->stok_porsi,
                'status_menu' => 'Tersedia',
                'is_active' => '0',
                'deskripsi' => $menu->deskripsi,
            ]);

        $response->assertRedirect(route('admin.menu.index'));
        $this->assertDatabaseHas('menu', [
            'id_menu' => $menu->id_menu,
            'is_active' => 0,
        ]);
        $this->assertModelExists($detail->fresh());
        $catalog = $this->withSession([])->get(route('menu.katalog'));
        $document = new \DOMDocument;
        $document->loadHTML($catalog->getContent(), LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($document);

        $this->assertSame(0, $xpath->query('//article[contains(., "Menu Ber-riwayat")]')->length);
    }

    public function test_customer_cannot_add_an_archived_menu_to_the_cart(): void
    {
        $menu = $this->createMenu([
            'nama_menu' => 'Menu Arsip',
            'is_active' => false,
        ]);

        $response = $this->from(route('menu.katalog'))
            ->post(route('keranjang.tambah', $menu->id_menu), ['jumlah' => 1]);

        $response->assertRedirect(route('menu.katalog'))
            ->assertSessionHas('error')
            ->assertSessionMissing('keranjang');
    }

    public function test_admin_cannot_delete_a_menu_with_order_details(): void
    {
        $admin = $this->createAdmin();
        $menu = $this->createMenu(['nama_menu' => 'Menu Dengan Riwayat']);
        $customer = $this->createCustomer();
        $order = $this->createOrder($customer);
        $detail = DetailPesanan::create([
            'id_pesanan' => $order->id_pesanan,
            'id_menu' => $menu->id_menu,
            'jumlah' => 1,
            'harga_satuan' => $menu->harga,
            'subtotal' => $menu->harga,
        ]);

        $response = $this->actingAs($admin, 'admin')
            ->delete(route('admin.menu.destroy', $menu->id_menu));

        $response->assertRedirect(route('admin.menu.index'))
            ->assertSessionHas('error');
        $this->assertModelExists($menu->fresh());
        $this->assertModelExists($detail->fresh());
    }

    public function test_admin_cannot_create_a_menu_with_an_unlisted_category(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'admin')
            ->post(route('admin.menu.store'), [
                'nama_menu' => 'Menu Kategori Tidak Valid',
                'kategori_menu' => 'Paket Kotak',
                'harga' => 10000,
                'stok_porsi' => 25,
                'status_menu' => 'Tersedia',
                'is_active' => '1',
                'deskripsi' => 'Menu untuk menguji validasi kategori.',
            ]);

        $response->assertSessionHasErrors('kategori_menu');
        $this->assertDatabaseMissing('menu', ['nama_menu' => 'Menu Kategori Tidak Valid']);
    }

    private function createAdmin(): User
    {
        return User::create([
            'nama' => 'Admin Uji',
            'email' => 'admin-uji@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createMenu(array $attributes = []): Menu
    {
        return Menu::create(array_merge([
            'nama_menu' => 'Menu Uji',
            'kategori_menu' => 'Paket Geprek',
            'harga' => 15000,
            'stok_porsi' => 25,
            'status_menu' => 'Tersedia',
            'deskripsi' => 'Deskripsi menu uji.',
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

    private function createOrder(Pelanggan $customer): Pesanan
    {
        return Pesanan::create([
            'id_pelanggan' => $customer->id_pelanggan,
            'tanggal_pesan' => now(),
            'tanggal_pengantaran' => now()->addDay(),
            'alamat_pengantaran' => 'Alamat pengantaran untuk pengujian.',
            'total_harga' => 15000,
            'status_pesanan' => 'Selesai',
        ]);
    }
}
