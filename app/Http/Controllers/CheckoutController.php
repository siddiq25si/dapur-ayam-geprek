<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('menu.katalog')
                ->with('error', 'Keranjang belanja masih kosong. Silakan pilih menu terlebih dahulu.');
        }

        $totalHarga = 0;
        foreach ($keranjang as $item) {
            $totalHarga += $item['harga'] * $item['jumlah'];
        }

        $pelanggan = Auth::guard('pelanggan')->user()->pelanggan;

        return view('checkout.index', compact('keranjang', 'totalHarga', 'pelanggan'));
    }

    public function store(Request $request)
    {
        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('menu.katalog')
                ->with('error', 'Keranjang belanja Anda kosong.');
        }

        $validated = $request->validate([
            'no_hp'               => 'required|string|max:20',
            'tanggal_pengantaran' => 'required|date|after:now',
            'alamat_pengantaran'  => 'required|string|min:10',
        ], [
            'tanggal_pengantaran.after' => 'Jadwal pengantaran harus lebih dari waktu saat ini.',
        ]);

        try {
            $user = Auth::guard('pelanggan')->user();
            $pesanan = DB::transaction(function () use ($keranjang, $validated, $user) {

                // Pastikan profil pelanggan tersedia dan perbarui kontak/alamat terbaru
                $pelanggan = Pelanggan::updateOrCreate(
                    ['id_user' => $user->id_user],
                    [
                        'no_hp'  => $validated['no_hp'],
                        'alamat' => $validated['alamat_pengantaran'],
                    ]
                );

                $totalHarga = 0;
                $itemsValid = [];

                // Validasi stok terbaru & hitung total harga
                foreach ($keranjang as $idMenu => $item) {
                    $menu = Menu::where('id_menu', $idMenu)->lockForUpdate()->first();

                    if (!$menu || $menu->status_menu !== 'Tersedia' || $menu->stok_porsi < $item['jumlah']) {
                        throw new \Exception('Stok menu "' . ($item['nama_menu'] ?? 'pilihan') . '" tidak mencukupi.');
                    }

                    $subtotal = $menu->harga * $item['jumlah'];
                    $totalHarga += $subtotal;

                    $itemsValid[] = [
                        'menu'         => $menu,
                        'jumlah'       => $item['jumlah'],
                        'harga_satuan' => $menu->harga,
                        'subtotal'     => $subtotal,
                    ];
                }

                // 1. Simpan header pesanan
                $pesanan = Pesanan::create([
                    'id_pelanggan'        => $pelanggan->id_pelanggan,
                    'tanggal_pesan'       => now(),
                    'tanggal_pengantaran' => $validated['tanggal_pengantaran'],
                    'alamat_pengantaran'  => $validated['alamat_pengantaran'],
                    'total_harga'         => $totalHarga,
                    'status_pesanan'      => 'Menunggu Konfirmasi',
                ]);

                // 2. Simpan detail item pesanan & potong stok porsi menu
                foreach ($itemsValid as $valid) {
                    DetailPesanan::create([
                        'id_pesanan'   => $pesanan->id_pesanan,
                        'id_menu'      => $valid['menu']->id_menu,
                        'jumlah'       => $valid['jumlah'],
                        'harga_satuan' => $valid['harga_satuan'],
                        'subtotal'     => $valid['subtotal'],
                    ]);

                    $valid['menu']->decrement('stok_porsi', $valid['jumlah']);

                    if ($valid['menu']->fresh()->stok_porsi <= 0) {
                        $valid['menu']->update(['status_menu' => 'Habis']);
                    }
                }

                return $pesanan;
            });

            // Kosongkan session keranjang setelah pesanan tersimpan
            session()->forget('keranjang');

            return redirect()->route('pelanggan.pesanan.show', $pesanan->id_pesanan)
                ->with('success', 'Pesanan #' . $pesanan->id_pesanan . ' berhasil dibuat! Silakan unggah bukti transfer pembayaran.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
