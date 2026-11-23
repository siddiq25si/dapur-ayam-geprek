<?php

namespace App\Http\Controllers;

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

        return view('home', compact('menuFavorit', 'pengaturan'));
    }

    public function menu(Request $request)
    {
        $menus = Menu::where('status_menu', 'Tersedia')
            ->where(function ($query) use ($request) {
                $query->filter($request->only(['search', 'kategori']));
            })
            ->latest('id_menu')
            ->paginate(6)
            ->withQueryString();

        $kategoriList = ['Paket Kotak', 'Paket Acara', 'Lauk Tambahan', 'Minuman'];

        return view('menu.index', compact('menus', 'kategoriList'));
    }
}
