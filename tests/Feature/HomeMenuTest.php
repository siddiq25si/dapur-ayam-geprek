<?php

namespace Tests\Feature;

use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeMenuTest extends TestCase
{
    use RefreshDatabase;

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

        $document = new \DOMDocument();
        $document->loadHTML($response->getContent(), LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($document);

        $this->assertSame(2, $xpath->query('//article//button[@disabled]')->length);
        $this->assertSame(1, $xpath->query('//article//form[contains(@action, "/keranjang/tambah/")]')->length);
    }
}
