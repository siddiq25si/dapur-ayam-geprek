<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\PengaturanWeb;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PelangganPesananController extends Controller
{
    public function index()
    {
        $pelanggan = Auth::guard('pelanggan')->user()->pelanggan;

        $pesanans = $pelanggan
            ? Pesanan::with(['detailPesanan.menu', 'pembayaran'])
                ->where('id_pelanggan', $pelanggan->id_pelanggan)
                ->latest('tanggal_pesan')
                ->paginate(8)
            : collect();

        return view('pelanggan.pesanan.index', compact('pesanans'));
    }

    public function show(Pesanan $pesanan)
    {
        $pelanggan = Auth::guard('pelanggan')->user()->pelanggan;

        if (!$pelanggan || $pesanan->id_pelanggan !== $pelanggan->id_pelanggan) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $pesanan->load(['pelanggan.user', 'detailPesanan.menu', 'pembayaran']);
        $pengaturan = PengaturanWeb::first();

        return view('pelanggan.pesanan.show', compact('pesanan', 'pengaturan'));
    }

    public function uploadBukti(Request $request, Pesanan $pesanan)
    {
        $pelanggan = Auth::guard('pelanggan')->user()->pelanggan;

        if (!$pelanggan || $pesanan->id_pelanggan !== $pelanggan->id_pelanggan) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        if ($pesanan->status_pesanan === 'Dibatalkan') {
            return back()->with('error', 'Pesanan yang telah dibatalkan tidak dapat dibayar.');
        }

        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'bukti_transfer.required' => 'Silakan pilih foto bukti transfer terlebih dahulu.',
            'bukti_transfer.image'    => 'File harus berupa gambar (JPG, PNG, atau WEBP).',
            'bukti_transfer.max'      => 'Ukuran foto bukti transfer maksimal 2 MB.',
        ]);

        // Hapus bukti transfer lama jika pelanggan mengunggah ulang (misal setelah ditolak)
        if ($pesanan->pembayaran && $pesanan->pembayaran->bukti_transfer) {
            if (Storage::disk('public')->exists($pesanan->pembayaran->bukti_transfer)) {
                Storage::disk('public')->delete($pesanan->pembayaran->bukti_transfer);
            }
        }

        $path = $request->file('bukti_transfer')->store('pembayaran', 'public');

        Pembayaran::updateOrCreate(
            ['id_pesanan' => $pesanan->id_pesanan],
            [
                'tanggal_bayar'     => now(),
                'jumlah_bayar'      => $pesanan->total_harga,
                'bukti_transfer'    => $path,
                'status_verifikasi' => 'Menunggu Verifikasi',
            ]
        );

        return redirect()->route('pelanggan.pesanan.show', $pesanan->id_pesanan)
            ->with('success', 'Bukti transfer berhasil diunggah! Admin akan segera memverifikasi pembayaran Anda.');
    }
}
