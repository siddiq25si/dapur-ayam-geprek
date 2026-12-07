<?php

namespace Tests\Feature;

use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_carousel_includes_all_menu_photos_and_marks_unavailable_items(): void
    {
        Menu::create([
            'nama_menu' => 'Ayam Geprek Original',
            'kategori_menu' => 'Paket Kotak',
            'harga' => 18000,
            'stok_porsi' => 12,
            'foto' => 'menu/ayam-geprek.jpg',
            'status_menu' => 'Tersedia',
        ]);
        Menu::create([
            'nama_menu' => 'Es Jeruk',
            'kategori_menu' => 'Minuman',
            'harga' => 7000,
            'stok_porsi' => 20,
            'foto' => 'menu/es-jeruk.jpg',
            'status_menu' => 'Tersedia',
        ]);
        Menu::create([
            'nama_menu' => 'Paket Ayam Habis',
            'kategori_menu' => 'Paket Kotak',
            'harga' => 25000,
            'stok_porsi' => 0,
            'foto' => 'menu/ayam-habis.jpg',
            'status_menu' => 'Habis',
        ]);
        Menu::create([
            'nama_menu' => 'Paket Ayam Tidak Tersedia',
            'kategori_menu' => 'Paket Acara',
            'harga' => 30000,
            'stok_porsi' => 5,
            'foto' => 'menu/ayam-tidak-tersedia.jpg',
            'status_menu' => 'Habis',
        ]);
        Menu::create([
            'nama_menu' => 'Menu Tanpa Foto',
            'kategori_menu' => 'Minuman',
            'harga' => 5000,
            'stok_porsi' => 10,
            'status_menu' => 'Tersedia',
        ]);
        Menu::create([
            'nama_menu' => 'Menu Arsip',
            'kategori_menu' => 'Paket Geprek',
            'harga' => 15000,
            'stok_porsi' => 25,
            'foto' => 'menu/menu-arsip.jpg',
            'status_menu' => 'Tersedia',
            'is_active' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertDontSee('10 porsi')
            ->assertDontSee('Sisa 5');

        $document = new \DOMDocument;
        $document->loadHTML($response->getContent(), LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($document);
        $slidesElement = $xpath->query('//script[@data-hero-slides]')->item(0);

        $this->assertNotNull($slidesElement);

        $slides = json_decode($slidesElement->textContent, true, 512, JSON_THROW_ON_ERROR);
        $slideNames = array_column($slides, 'name');
        sort($slideNames);

        $this->assertSame([
            'Ayam Geprek Original',
            'Es Jeruk',
            'Paket Ayam Habis',
            'Paket Ayam Tidak Tersedia',
        ], $slideNames);
        $this->assertSame('Es Jeruk', $slides[0]['name']);
        $slideStatuses = array_column($slides, 'status', 'name');
        $this->assertSame('Stok Habis', $slideStatuses['Paket Ayam Habis']);
        $this->assertSame('Tidak Tersedia', $slideStatuses['Paket Ayam Tidak Tersedia']);
        $this->assertSame(1, $xpath->query('//button[@aria-label="Menu sebelumnya"]')->length);
        $this->assertSame(1, $xpath->query('//button[@aria-label="Menu berikutnya"]')->length);
    }

    public function test_home_shows_a_fallback_without_carousel_controls_when_no_menu_photos_exist(): void
    {
        Menu::create([
            'nama_menu' => 'Menu Tanpa Foto',
            'kategori_menu' => 'Minuman',
            'harga' => 5000,
            'stok_porsi' => 10,
            'status_menu' => 'Tersedia',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Foto menu belum tersedia')
            ->assertDontSee('Menu berikutnya')
            ->assertDontSee('Menu sebelumnya');
    }

    public function test_home_hides_carousel_controls_when_only_one_menu_photo_exists(): void
    {
        Menu::create([
            'nama_menu' => 'Ayam Geprek Original',
            'kategori_menu' => 'Paket Kotak',
            'harga' => 18000,
            'stok_porsi' => 12,
            'foto' => 'menu/ayam-geprek.jpg',
            'status_menu' => 'Tersedia',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertDontSee('Menu berikutnya')
            ->assertDontSee('Menu sebelumnya');
    }

    public function test_catalog_includes_unavailable_menus_without_showing_available_stock_counts(): void
    {
        Menu::create([
            'nama_menu' => 'Paket Ayam Habis',
            'kategori_menu' => 'Paket Kotak',
            'harga' => 25000,
            'stok_porsi' => 0,
            'status_menu' => 'Habis',
        ]);
        Menu::create([
            'nama_menu' => 'Paket Ayam Tidak Tersedia',
            'kategori_menu' => 'Paket Acara',
            'harga' => 30000,
            'stok_porsi' => 5,
            'status_menu' => 'Habis',
        ]);
        Menu::create([
            'nama_menu' => 'Paket Ayam Sambal',
            'kategori_menu' => 'Paket Kotak',
            'harga' => 28000,
            'stok_porsi' => 8,
            'status_menu' => 'Tersedia',
        ]);

        $response = $this->get(route('menu.katalog'));

        $response->assertOk()
            ->assertSee('Paket Ayam Habis')
            ->assertSee('Stok Habis')
            ->assertSee('Paket Ayam Tidak Tersedia')
            ->assertSee('Tidak Tersedia')
            ->assertSee('Paket Ayam Sambal')
            ->assertDontSee('porsi tersedia')
            ->assertDontSee('8 porsi');

        $document = new \DOMDocument;
        $document->loadHTML($response->getContent(), LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($document);

        $this->assertSame(2, $xpath->query('//article//button[@disabled]')->length);
        $this->assertSame(1, $xpath->query('//article//form[contains(@action, "/keranjang/tambah/")]')->length);
    }

    public function test_catalog_shows_only_active_menus_and_filters_by_each_official_category(): void
    {
        $menusByCategory = [
            'Paket Hemat' => 'Menu Paket Hemat',
            'Paket Geprek' => 'Menu Paket Geprek',
            'Lauk Tambahan' => 'Menu Lauk Tambahan',
            'Minuman' => 'Menu Minuman',
            'Add On' => 'Menu Add On',
        ];

        foreach ($menusByCategory as $category => $name) {
            Menu::create([
                'nama_menu' => $name,
                'kategori_menu' => $category,
                'harga' => 10000,
                'stok_porsi' => 25,
                'status_menu' => 'Tersedia',
            ]);
        }

        Menu::create([
            'nama_menu' => 'Menu Arsip Pelanggan',
            'kategori_menu' => 'Paket Geprek',
            'harga' => 10000,
            'stok_porsi' => 25,
            'status_menu' => 'Tersedia',
            'is_active' => false,
        ]);

        $response = $this->get(route('menu.katalog'));

        $response->assertOk()
            ->assertSee('Menu Paket Hemat')
            ->assertSee('Menu Paket Geprek')
            ->assertSee('Menu Lauk Tambahan')
            ->assertSee('Menu Minuman')
            ->assertSee('Menu Add On')
            ->assertDontSee('Menu Arsip Pelanggan');

        $this->get(route('menu.katalog', ['kategori' => 'Add On']))
            ->assertOk()
            ->assertSee('Menu Add On')
            ->assertDontSee('Menu Paket Hemat')
            ->assertDontSee('Menu Arsip Pelanggan');
    }
}
