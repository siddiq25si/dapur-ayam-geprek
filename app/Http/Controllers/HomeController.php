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
        $menuFavorit = Menu::active()
            ->where('status_menu', 'Tersedia')
            ->where('stok_porsi', '>', 0)
            ->latest('id_menu')
            ->take(3)
            ->get();

        $menuCarousel = Menu::active()
            ->whereNotNull('foto')
            ->where('foto', '!=', '')
            ->latest('id_menu')
            ->get(['id_menu', 'nama_menu', 'kategori_menu', 'harga', 'foto', 'stok_porsi', 'status_menu']);

        $menuUnggulan = $menuFavorit->first(fn (Menu $menu): bool => filled($menu->foto))
            ?? $menuCarousel->first();

        if ($menuUnggulan?->foto) {
            $menuCarousel = $menuCarousel
                ->reject(fn (Menu $menu): bool => $menu->is($menuUnggulan))
                ->prepend($menuUnggulan)
                ->values();
        }

        $pengaturan = PengaturanWeb::first();
        $galeris = GaleriKatering::latest('id_galeri')->take(6)->get();

        return view('home', compact('menuFavorit', 'menuCarousel', 'pengaturan', 'galeris'));
    }

    public function menu(Request $request)
    {
        $menus = Menu::active()
            ->where(function ($query) use ($request) {
                $query->filter($request->only(['search', 'kategori']));
            })
            ->latest('id_menu')
            ->paginate(6)
            ->withQueryString();

        $pengaturan = PengaturanWeb::first();
        $kategoriList = Menu::CATEGORIES;

        return view('menu.index', compact('menus', 'kategoriList', 'pengaturan'));
    }
}
