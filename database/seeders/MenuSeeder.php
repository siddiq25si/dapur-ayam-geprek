<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    private const MENUS = [
        [
            'nama_menu' => 'Paket 1 (Nasi, Ayam Geprek Original, Es Teh Manis)',
            'kategori_menu' => 'Paket Hemat',
            'harga' => 18000,
            'deskripsi' => 'Paket hemat lengkap nasi putih hangat, ayam geprek original sambal bawang, dan es teh manis segar.',
        ],
        [
            'nama_menu' => 'Paket 2 (Nasi, Ayam Geprek Mozzarella, Es Jeruk)',
            'kategori_menu' => 'Paket Hemat',
            'harga' => 23000,
            'deskripsi' => 'Paket komplit nasi putih, ayam geprek lelehan keju mozzarella, dan es jeruk segar.',
        ],
        [
            'nama_menu' => 'Nasi Ayam Geprek Original',
            'kategori_menu' => 'Paket Geprek',
            'harga' => 15000,
            'deskripsi' => 'Ayam goreng krispi dengan sambal bawang khas, disajikan dengan nasi hangat, timun, dan selada segar.',
        ],
        [
            'nama_menu' => 'Nasi Ayam Geprek Sambal Ijo',
            'kategori_menu' => 'Paket Geprek',
            'harga' => 16000,
            'deskripsi' => 'Ayam geprek krispi berpadu sambal cabai hijau segar yang gurih dan pedas nikmat.',
        ],
        [
            'nama_menu' => 'Nasi Ayam Geprek Mozzarella',
            'kategori_menu' => 'Paket Geprek',
            'harga' => 20000,
            'deskripsi' => 'Ayam geprek pedas gurih dengan topping lelehan keju mozzarella panggang yang lumer.',
        ],
        [
            'nama_menu' => 'Nasi Ayam Geprek Kremes',
            'kategori_menu' => 'Paket Geprek',
            'harga' => 17000,
            'deskripsi' => 'Nasi hangat dengan ayam geprek sambal bawang ditambah taburan kremesan renyah gurih.',
        ],
        [
            'nama_menu' => 'Nasi Telur Geprek Krispi',
            'kategori_menu' => 'Paket Geprek',
            'harga' => 12000,
            'deskripsi' => 'Telur dadar krispi digeprek dengan sambal bawang dadak dan nasi putih hangat.',
        ],
        [
            'nama_menu' => 'Kulit Ayam Crispy',
            'kategori_menu' => 'Lauk Tambahan',
            'harga' => 10000,
            'deskripsi' => 'Kulit ayam goreng tepung super renyah dan gurih.',
        ],
        [
            'nama_menu' => 'Tempe Mendoan',
            'kategori_menu' => 'Lauk Tambahan',
            'harga' => 8000,
            'deskripsi' => 'Tempe mendoan hangat digoreng garing di luar dan lembut di dalam.',
        ],
        [
            'nama_menu' => 'Tahu Crispy',
            'kategori_menu' => 'Lauk Tambahan',
            'harga' => 8000,
            'deskripsi' => 'Potongan tahu goreng renyah cocok sebagai pendamping makan.',
        ],
        [
            'nama_menu' => 'Telur Dadar / Ceplok',
            'kategori_menu' => 'Lauk Tambahan',
            'harga' => 5000,
            'deskripsi' => 'Pilihan telur dadar gurih atau telur mata sapi.',
        ],
        [
            'nama_menu' => 'Es Teh Manis',
            'kategori_menu' => 'Minuman',
            'harga' => 5000,
            'deskripsi' => 'Teh manis dingin segar pelepas dahaga.',
        ],
        [
            'nama_menu' => 'Es Jeruk Segar',
            'kategori_menu' => 'Minuman',
            'harga' => 7000,
            'deskripsi' => 'Perasan jeruk asli dingin yang manis dan menyegarkan.',
        ],
        [
            'nama_menu' => 'Es Lemon Tea',
            'kategori_menu' => 'Minuman',
            'harga' => 8000,
            'deskripsi' => 'Perpaduan teh pilihan dan kesegaran perasan lemon.',
        ],
        [
            'nama_menu' => 'Air Mineral',
            'kategori_menu' => 'Minuman',
            'harga' => 4000,
            'deskripsi' => 'Air mineral kemasan dingin/normal.',
        ],
        [
            'nama_menu' => 'Nasi Putih',
            'kategori_menu' => 'Add On',
            'harga' => 4000,
            'deskripsi' => 'Tambahan 1 porsi nasi putih hangat tabur bawang goreng.',
        ],
        [
            'nama_menu' => 'Ekstra Sambal Bawang / Ijo',
            'kategori_menu' => 'Add On',
            'harga' => 3000,
            'deskripsi' => 'Tambahan porsi sambal ulek dadakan pilihan (bawang atau cabai hijau).',
        ],
        [
            'nama_menu' => 'Ekstra Kremesan',
            'kategori_menu' => 'Add On',
            'harga' => 3000,
            'deskripsi' => 'Tambahan taburan kremesan renyah khas Dapur Ayam Geprek.',
        ],
    ];

    public function run(): void
    {
        $officialMenuNames = array_column(self::MENUS, 'nama_menu');

        DB::transaction(function () use ($officialMenuNames): void {
            foreach (self::MENUS as $menuData) {
                $menu = Menu::firstOrNew(['nama_menu' => $menuData['nama_menu']]);

                if (! $menu->exists) {
                    $menu->stok_porsi = 25;
                    $menu->status_menu = 'Tersedia';
                }

                $menu->fill([
                    'kategori_menu' => $menuData['kategori_menu'],
                    'harga' => $menuData['harga'],
                    'deskripsi' => $menuData['deskripsi'],
                    'is_active' => true,
                ]);
                $menu->save();
            }

            Menu::query()
                ->whereNotIn('nama_menu', $officialMenuNames)
                ->whereDoesntHave('detailPesanan', function (Builder $detailQuery): void {
                    $detailQuery->whereHas('pesanan', function (Builder $orderQuery): void {
                        $orderQuery->whereNotIn('status_pesanan', ['Selesai', 'Dibatalkan']);
                    });
                })
                ->update(['is_active' => false]);
        });
    }
}
