<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMenuUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_menu_with_a_five_megabyte_photo(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $photo = UploadedFile::fake()->image('menu.jpg')->size(5120);

        $response = $this->actingAs($admin, 'admin')
            ->post(route('admin.menu.store'), $this->menuAttributes([
                'foto' => $photo,
            ]));

        $response->assertRedirect(route('admin.menu.index'));
        $menu = Menu::where('nama_menu', 'Menu Upload')->firstOrFail();
        Storage::disk('public')->assertExists($menu->foto);
    }

    public function test_admin_cannot_create_a_menu_with_a_photo_over_five_megabytes(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'admin')
            ->post(route('admin.menu.store'), $this->menuAttributes([
                'foto' => UploadedFile::fake()->image('menu.jpg')->size(5121),
            ]));

        $response->assertSessionHasErrors([
            'foto' => 'Ukuran foto maksimal 5 MB.',
        ]);
        $this->assertDatabaseMissing('menu', ['nama_menu' => 'Menu Upload']);
        Storage::disk('public')->assertEmpty();
    }

    public function test_admin_can_update_a_menu_with_a_five_megabyte_photo(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $menu = $this->createMenu();
        $photo = UploadedFile::fake()->image('menu-update.jpg')->size(5120);

        $response = $this->actingAs($admin, 'admin')
            ->put(route('admin.menu.update', $menu->id_menu), $this->menuAttributes([
                'foto' => $photo,
            ]));

        $response->assertRedirect(route('admin.menu.index'));
        $menu->refresh();
        Storage::disk('public')->assertExists($menu->foto);
    }

    public function test_admin_cannot_update_a_menu_with_a_photo_over_five_megabytes(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $menu = $this->createMenu();

        $response = $this->actingAs($admin, 'admin')
            ->put(route('admin.menu.update', $menu->id_menu), $this->menuAttributes([
                'foto' => UploadedFile::fake()->image('menu-update.jpg')->size(5121),
            ]));

        $response->assertSessionHasErrors([
            'foto' => 'Ukuran foto maksimal 5 MB.',
        ]);
        $this->assertSame('Menu Upload', $menu->fresh()->nama_menu);
        Storage::disk('public')->assertEmpty();
    }

    private function createAdmin(): User
    {
        return User::create([
            'nama' => 'Admin Uji',
            'email' => 'admin-upload@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
    }

    private function createMenu(): Menu
    {
        return Menu::create($this->menuAttributes());
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function menuAttributes(array $overrides = []): array
    {
        return array_merge([
            'nama_menu' => 'Menu Upload',
            'kategori_menu' => 'Paket Geprek',
            'harga' => 15000,
            'stok_porsi' => 25,
            'status_menu' => 'Tersedia',
            'is_active' => '1',
            'deskripsi' => 'Menu untuk menguji batas ukuran foto.',
        ], $overrides);
    }
}
