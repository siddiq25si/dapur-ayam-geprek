<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_and_admin_can_log_in_without_replacing_each_other(): void
    {
        $admin = $this->makeUser('admin@example.test', 'admin');
        $customer = $this->makeUser('customer@example.test', 'pelanggan');
        $cart = [
            1 => ['id_menu' => 1, 'nama_menu' => 'Paket Ayam', 'harga' => 25000, 'jumlah' => 2],
        ];

        $this->withSession(['keranjang' => $cart])
            ->post(route('admin.login.post'), ['email' => $admin->email, 'password' => 'kata-sandi'])
            ->assertRedirect(route('admin.dashboard'));

        $response = $this->post(route('login.post'), ['email' => $customer->email, 'password' => 'kata-sandi']);

        $response->assertRedirect(route('home'))
            ->assertSessionHas('keranjang', $cart);
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertAuthenticatedAs($customer, 'pelanggan');

        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Riwayat Pesanan')
            ->assertSee('Panel Admin');
    }

    public function test_customer_logout_preserves_admin_session_and_cart(): void
    {
        $admin = $this->makeUser('admin@example.test', 'admin');
        $customer = $this->makeUser('customer@example.test', 'pelanggan');
        $cart = [
            1 => ['id_menu' => 1, 'nama_menu' => 'Paket Ayam', 'harga' => 25000, 'jumlah' => 2],
        ];

        $this->withSession(['keranjang' => $cart])
            ->post(route('admin.login.post'), ['email' => $admin->email, 'password' => 'kata-sandi']);
        $this->post(route('login.post'), ['email' => $customer->email, 'password' => 'kata-sandi']);

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('home'))
            ->assertSessionHas('keranjang', $cart);
        $this->assertGuest('pelanggan');
        $this->assertAuthenticatedAs($admin, 'admin');
    }

    public function test_admin_logout_preserves_customer_session(): void
    {
        $admin = $this->makeUser('admin@example.test', 'admin');
        $customer = $this->makeUser('customer@example.test', 'pelanggan');

        $this->post(route('login.post'), ['email' => $customer->email, 'password' => 'kata-sandi']);
        $this->post(route('admin.login.post'), ['email' => $admin->email, 'password' => 'kata-sandi']);

        $response = $this->post(route('admin.logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest('admin');
        $this->assertAuthenticatedAs($customer, 'pelanggan');
    }

    public function test_guest_requests_are_redirected_to_the_login_page_for_the_required_guard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('checkout.index'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_can_open_admin_login_without_being_redirected(): void
    {
        $customer = $this->makeUser('customer@example.test', 'pelanggan');

        $this->actingAs($customer, 'pelanggan')
            ->get(route('admin.login'))
            ->assertOk();

        $this->assertAuthenticatedAs($customer, 'pelanggan');
        $this->assertGuest('admin');
    }

    public function test_login_endpoints_reject_the_other_account_role(): void
    {
        $admin = $this->makeUser('admin@example.test', 'admin');
        $customer = $this->makeUser('customer@example.test', 'pelanggan');

        $this->post(route('admin.login.post'), ['email' => $customer->email, 'password' => 'kata-sandi'])
            ->assertSessionHasErrors('email');
        $this->assertGuest('admin');

        $this->post(route('login.post'), ['email' => $admin->email, 'password' => 'kata-sandi'])
            ->assertSessionHasErrors('email');
        $this->assertGuest('pelanggan');
    }

    public function test_login_and_registration_pages_remain_available_when_admin_is_logged_in(): void
    {
        $admin = $this->makeUser('admin@example.test', 'admin');

        $this->actingAs($admin, 'admin')
            ->get(route('login'))
            ->assertOk();

        $this->get(route('register'))
            ->assertOk();
    }

    public function test_registration_logs_in_customer_without_replacing_admin(): void
    {
        $admin = $this->makeUser('admin@example.test', 'admin');

        $response = $this->actingAs($admin, 'admin')
            ->post(route('register.post'), [
                'nama' => 'Pelanggan Baru',
                'email' => 'baru@example.test',
                'no_hp' => '081234567890',
                'alamat' => 'Jalan Melati Nomor 12, Bandung',
                'password' => 'kata-sandi',
                'password_confirmation' => 'kata-sandi',
            ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertAuthenticatedAs(User::where('email', 'baru@example.test')->firstOrFail(), 'pelanggan');
        $this->assertDatabaseHas('pelanggan', [
            'no_hp' => '081234567890',
            'alamat' => 'Jalan Melati Nomor 12, Bandung',
        ]);
    }

    private function makeUser(string $email, string $role): User
    {
        return User::create([
            'nama' => ucfirst($role),
            'email' => $email,
            'password' => Hash::make('kata-sandi'),
            'role' => $role,
        ]);
    }
}
