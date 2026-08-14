<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('admin.username', 'test-admin');
        config()->set('admin.password_hash', Hash::make('test-password'));
    }

    public function test_admin_login_page_is_available(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Sign in to your account');
    }

    public function test_admin_dashboard_redirects_guests_to_login(): void
    {
        $this->get('/admin')
            ->assertRedirect('/admin/login');
    }

    public function test_admin_can_log_in_with_valid_credentials(): void
    {
        $this->post('/admin/login', [
            'username' => 'test-admin',
            'password' => 'test-password',
        ])->assertRedirect('/admin');

        $this->assertTrue(session('admin_authenticated'));

        if (! in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            return;
        }

        $this->get('/admin')
            ->assertOk()
            ->assertSeeTextInOrder(['Dashboard', 'Categories', 'Products', 'Settings']);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->from('/admin/login')->post('/admin/login', [
            'username' => 'test-admin',
            'password' => 'incorrect-password',
        ])->assertRedirect('/admin/login')->assertSessionHasErrors('username');

        $this->assertFalse((bool) session('admin_authenticated', false));
    }

    public function test_admin_can_log_out(): void
    {
        $this->withSession([
            'admin_authenticated' => true,
            'admin_username' => 'test-admin',
        ])->post('/admin/logout')->assertRedirect('/admin/login');

        $this->assertFalse((bool) session('admin_authenticated', false));
    }
}
