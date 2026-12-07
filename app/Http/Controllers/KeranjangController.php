<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = session('keranjang', []);
        $totalHarga = 0;

        foreach ($keranjang as $item) {
            $totalHarga += $item['harga'] * $item['jumlah'];
        }

        return view('keranjang.index', compact('keranjang', 'totalHarga'));
    }

    public function tambah(Request $request, Menu $menu)
    {
        $request->validate([
            'jumlah' => 'nullable|integer|min:1',
        ]);

        $jumlahTambah = (int) ($request->jumlah ?? 1);

        if (! $menu->is_active || $menu->status_menu !== 'Tersedia' || $menu->stok_porsi < 1) {
            return back()->with('error', 'Maaf, stok menu "'.$menu->nama_menu.'" sedang habis.');
        }

        $keranjang = session('keranjang', []);
        $jumlahSaatIni = $keranjang[$menu->id_menu]['jumlah'] ?? 0;
        $jumlahBaru = $jumlahSaatIni + $jumlahTambah;

        if ($jumlahBaru > $menu->stok_porsi) {
            return back()->with('error', 'Jumlah yang dipilih melebihi ketersediaan menu. Kurangi jumlah porsi atau pilih menu lain.');
        }

        $keranjang[$menu->id_menu] = [
            'id_menu' => $menu->id_menu,
            'nama_menu' => $menu->nama_menu,
            'harga' => $menu->harga,
            'foto' => $menu->foto,
            'jumlah' => $jumlahBaru,
        ];

        session(['keranjang' => $keranjang]);

        return back()->with('success', '"'.$menu->nama_menu.'" berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, $id_menu)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $keranjang = session('keranjang', []);

        if (! isset($keranjang[$id_menu])) {
            return back()->with('error', 'Item tidak ditemukan di keranjang.');
        }

        $menu = Menu::find($id_menu);
        if (! $menu || ! $menu->is_active || $menu->status_menu !== 'Tersedia' || $menu->stok_porsi < 1) {
            return back()->with('error', 'Menu tersebut tidak lagi tersedia untuk dipesan.');
        }

        if ($request->jumlah > $menu->stok_porsi) {
            return back()->with('error', 'Jumlah yang dipilih melebihi ketersediaan menu "'.$menu->nama_menu.'". Kurangi jumlah porsi atau pilih menu lain.');
        }

        $keranjang[$id_menu]['jumlah'] = (int) $request->jumlah;
        session(['keranjang' => $keranjang]);

        return back()->with('success', 'Jumlah porsi di keranjang berhasil diperbarui.');
    }

    public function hapus($id_menu)
    {
        $keranjang = session('keranjang', []);

        if (isset($keranjang[$id_menu])) {
            unset($keranjang[$id_menu]);
            session(['keranjang' => $keranjang]);
        }

        return back()->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}
