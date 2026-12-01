<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_registration_link_back_to_the_homepage(): void
    {
        $homeLink = 'href="'.route('home').'">Kembali ke beranda</a>';

        foreach (['login', 'register'] as $page) {
            $this->get(route($page))->assertOk()->assertSee($homeLink, false);
        }
    }

    public function test_registration_creates_a_pending_customer(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'PELANGGAN@example.test',
            'password' => 'contoh-sandi-pelanggan',
            'password_confirmation' => 'contoh-sandi-pelanggan',
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);

        $response->assertRedirect(route('account.status'));

        $customer = User::where('email', 'pelanggan@example.test')->firstOrFail();
        $this->assertSame('customer', $customer->role);
        $this->assertSame('pending', $customer->approval_status);
        $this->assertTrue(Hash::check('contoh-sandi-pelanggan', $customer->password));
        $this->assertAuthenticatedAs($customer);

        $this->get(route('account.status'))->assertOk()->assertSee('Menunggu verifikasi');
    }

    public function test_registration_rejects_an_email_already_in_use(): void
    {
        User::factory()->create(['email' => 'pelanggan@example.test']);

        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'PELANGGAN@example.test',
            'password' => 'contoh-sandi-pelanggan',
            'password_confirmation' => 'contoh-sandi-pelanggan',
        ])->assertRedirect(route('register'))->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_a_pending_customer_can_sign_in_but_cannot_review_accounts(): void
    {
        $customer = User::factory()->create(['email' => 'pelanggan@example.test']);
        $otherCustomer = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $customer->email,
            'password' => 'password',
        ])->assertRedirect(route('account.status'));

        $this->get(route('account.status'))
            ->assertOk()
            ->assertSee($customer->email)
            ->assertDontSee($otherCustomer->email);

        $this->get(route('admin.accounts.index'))->assertForbidden();
        $this->patch(route('admin.accounts.update', $otherCustomer), [
            'decision' => 'approved',
        ])->assertForbidden();

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->get(route('account.status'))->assertRedirect(route('login'));
    }

    public function test_an_admin_can_review_each_pending_customer_once(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'approval_status' => 'approved']);
        $accepted = User::factory()->create(['email' => 'diterima@example.test']);
        $rejected = User::factory()->create(['email' => 'ditolak@example.test']);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.accounts.index'));

        $this->get(route('admin.accounts.index'))
            ->assertOk()
            ->assertSee($accepted->email)
            ->assertSee($rejected->email)
            ->assertDontSee($admin->email);

        $this->patch(route('admin.accounts.update', $accepted), [
            'decision' => 'approved',
        ])->assertRedirect(route('admin.accounts.index'));

        $this->patch(route('admin.accounts.update', $rejected), [
            'decision' => 'rejected',
        ])->assertRedirect(route('admin.accounts.index'));

        $this->patch(route('admin.accounts.update', $accepted), [
            'decision' => 'rejected',
        ])->assertSessionHasErrors('decision');

        $this->patch(route('admin.accounts.update', $admin), [
            'decision' => 'rejected',
        ])->assertNotFound();

        $this->actingAs($accepted->fresh())->get(route('account.status'))->assertSee('Diterima');
        $this->actingAs($rejected->fresh())->get(route('account.status'))->assertSee('Ditolak');
    }

    public function test_the_admin_command_creates_an_approved_admin(): void
    {
        $this->artisan('cafe:create-admin', ['email' => 'admin@example.test'])
            ->expectsQuestion('Kata sandi admin (minimal 8 karakter)', 'contoh-sandi-admin')
            ->assertSuccessful();

        $admin = User::where('email', 'admin@example.test')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertSame('approved', $admin->approval_status);
        $this->assertTrue(Hash::check('contoh-sandi-admin', $admin->password));
    }
}
