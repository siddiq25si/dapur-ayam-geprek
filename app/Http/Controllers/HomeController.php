<?php

namespace App\Http\Controllers;

use App\Models\GaleriKatering;
use App\Models\Menu;
use App\Models\PengaturanWeb;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $menuFavorit = Menu::where('status_menu', 'Tersedia')
            ->where('stok_porsi', '>', 0)
            ->latest('id_menu')
            ->take(3)
            ->get();

        $pengaturan = PengaturanWeb::first();
        $galeris = GaleriKatering::latest('id_galeri')->take(6)->get();

        return view('home', compact('menuFavorit', 'pengaturan', 'galeris'));
    }

    public function menu(Request $request)
    {
        $menus = Menu::where(function ($query) use ($request) {
                $query->filter($request->only(['search', 'kategori']));
            })
            ->latest('id_menu')
            ->paginate(6)
            ->withQueryString();

        $pengaturan = PengaturanWeb::first();
        $kategoriList = ['Paket Kotak', 'Paket Acara', 'Lauk Tambahan', 'Minuman'];

        return view('menu.index', compact('menus', 'kategoriList', 'pengaturan'));
    }
}