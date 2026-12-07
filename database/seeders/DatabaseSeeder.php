<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use App\Models\PengaturanWeb;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'nama' => 'Admin Dapur Geprek',
            'email' => 'admin@dapurgeprek.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Akun Pelanggan Contoh + Profil
        $userPelanggan = User::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);

        Pelanggan::create([
            'id_user' => $userPelanggan->id_user,
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Umban Sari No. 15, Rumbai, Pekanbaru',
        ]);

        // 3. Pengaturan Web Toko
        PengaturanWeb::create([
            'jam_buka' => '08:00 - 20:00 WIB (Setiap Hari)',
            'no_whatsapp' => '6281234567890',
            'status_halal' => 'Tersertifikasi Halal MUI',
        ]);

        $this->call(MenuSeeder::class);
    }
}
