<?php

namespace Tests\Feature;

use App\Models\GaleriKatering;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPengaturanUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_a_gallery_photo_of_five_megabytes(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $photo = UploadedFile::fake()->image('gallery.jpg')->size(5120);

        $response = $this->actingAs($admin, 'admin')
            ->post(route('admin.pengaturan.galeri.upload'), [
                'judul_foto' => 'Dokumentasi Uji',
                'foto_galeri' => [$photo],
            ]);

        $response->assertRedirect(route('admin.pengaturan.index'));
        $gallery = GaleriKatering::firstOrFail();
        Storage::disk('public')->assertExists($gallery->file_foto);
    }

    public function test_admin_cannot_upload_a_gallery_photo_over_five_megabytes(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'admin')
            ->post(route('admin.pengaturan.galeri.upload'), [
                'judul_foto' => 'Dokumentasi Uji',
                'foto_galeri' => [
                    UploadedFile::fake()->image('gallery.jpg')->size(5121),
                ],
            ]);

        $response->assertSessionHasErrors([
            'foto_galeri.0' => 'Ukuran foto maksimal 5 MB.',
        ]);
        $this->assertDatabaseMissing('galeri_katering', [
            'judul_foto' => 'Dokumentasi Uji',
        ]);
        Storage::disk('public')->assertEmpty();
    }

    private function createAdmin(): User
    {
        return User::create([
            'nama' => 'Admin Uji',
            'email' => 'admin-gallery-upload@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
    }
}
