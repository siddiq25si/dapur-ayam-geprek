<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminMenuController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'visibility' => ['nullable', Rule::in(['active', 'archived'])],
        ]);
        $visibility = $validated['visibility'] ?? 'active';

        $menus = Menu::query()
            ->where('is_active', $visibility === 'active')
            ->withCount('detailPesanan')
            ->latest('id_menu')
            ->filter($request->only(['search', 'kategori']))
            ->paginate(10)
            ->withQueryString();

        $kategoriList = Menu::CATEGORIES;

        return view('admin.menu.index', compact('menus', 'kategoriList', 'visibility'));
    }

    public function create()
    {
        $kategoriList = Menu::CATEGORIES;

        return view('admin.menu.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:150',
            'kategori_menu' => ['required', Rule::in(Menu::CATEGORIES)],
            'harga' => 'required|integer|min:0',
            'stok_porsi' => 'required|integer|min:0',
            'status_menu' => 'required|in:Tersedia,Habis',
            'is_active' => 'required|boolean',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('menu', 'public');
        }

        Menu::create($validated);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu katering baru berhasil ditambahkan!');
    }

    public function edit(Menu $menu)
    {
        $kategoriList = Menu::CATEGORIES;

        return view('admin.menu.edit', compact('menu', 'kategoriList'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:150',
            'kategori_menu' => ['required', Rule::in(Menu::CATEGORIES)],
            'harga' => 'required|integer|min:0',
            'stok_porsi' => 'required|integer|min:0',
            'status_menu' => 'required|in:Tersedia,Habis',
            'is_active' => 'required|boolean',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($menu->foto && Storage::disk('public')->exists($menu->foto)) {
                Storage::disk('public')->delete($menu->foto);
            }
            $validated['foto'] = $request->file('foto')->store('menu', 'public');
        }

        $menu->update($validated);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Data menu "'.$menu->nama_menu.'" berhasil diperbarui!');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->detailPesanan()->exists()) {
            return redirect()->route('admin.menu.index')
                ->with('error', 'Menu "'.$menu->nama_menu.'" memiliki rincian pesanan dan tidak dapat dihapus. Arsipkan menu melalui formulir edit.');
        }

        if ($menu->foto && Storage::disk('public')->exists($menu->foto)) {
            Storage::disk('public')->delete($menu->foto);
        }

        $namaMenu = $menu->nama_menu;
        $menu->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu "'.$namaMenu.'" berhasil dihapus!');
    }
}
