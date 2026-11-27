<?php

namespace App\Http\Controllers;

use App\Models\GaleriKatering;
use App\Models\PengaturanWeb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = PengaturanWeb::firstOrCreate(
            [],
            [
                'jam_buka'     => '08:00 - 20:00 WIB (Setiap Hari)',
                'no_whatsapp'  => '6281234567890',
                'status_halal' => 'Tersertifikasi Halal MUI',
            ]
        );

        $galeris = GaleriKatering::latest('id_galeri')->get();

        return view('admin.pengaturan.index', compact('pengaturan', 'galeris'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'jam_buka'     => 'required|string|max:100',
            'no_whatsapp'  => 'required|string|max:20',
            'status_halal' => 'required|string|max:100',
        ]);

        $pengaturan = PengaturanWeb::first();
        $pengaturan->update($validated);

        return redirect()->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan toko berhasil diperbarui!');
    }

    public function uploadGaleri(Request $request)
    {
        $request->validate([
            'judul_foto'    => 'nullable|string|max:100',
            'foto_galeri'   => 'required|array|min:1|max:10',
            'foto_galeri.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'foto_galeri.required'   => 'Silakan pilih minimal 1 foto untuk diunggah.',
            'foto_galeri.max'        => 'Maksimal 10 foto dalam satu kali unggah.',
            'foto_galeri.*.image'    => 'Semua file yang dipilih harus berupa gambar.',
            'foto_galeri.*.mimes'    => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto_galeri.*.max'      => 'Ukuran setiap foto maksimal 2 MB.',
        ]);

        $jumlahUpload = 0;

        if ($request->hasFile('foto_galeri')) {
            foreach ($request->file('foto_galeri') as $file) {
                $path = $file->store('galeri', 'public');

                GaleriKatering::create([
                    'judul_foto' => $request->judul_foto ?: 'Dokumentasi Katering Dapur Ayam Geprek',
                    'file_foto'  => $path,
                ]);

                $jumlahUpload++;
            }
        }

        return redirect()->route('admin.pengaturan.index')
            ->with('success', $jumlahUpload . ' foto dokumentasi berhasil diunggah ke galeri!');
    }

    public function hapusGaleri(GaleriKatering $galeri)
    {
        if ($galeri->file_foto && Storage::disk('public')->exists($galeri->file_foto)) {
            Storage::disk('public')->delete($galeri->file_foto);
        }

        $galeri->delete();

        return redirect()->route('admin.pengaturan.index')
            ->with('success', 'Foto berhasil dihapus dari galeri!');
    }
}
