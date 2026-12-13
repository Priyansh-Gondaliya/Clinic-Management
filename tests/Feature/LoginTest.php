<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class LoginTest extends TestCase
{
    private const USERNAME = 'test-user';

    private const PASSWORD = 'test-password';

    private const LIMITER_KEY = 'clinic-login:127.0.0.1';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'auth.single.username' => self::USERNAME,
            'auth.single.password_hash' => Hash::make(self::PASSWORD),
        ]);

        RateLimiter::clear(self::LIMITER_KEY);
    }

    public function test_guests_cannot_reach_clinic_pages(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/patients')->assertRedirect('/login');
        $this->get('/reports/overview')->assertRedirect('/login');
    }

    public function test_login_page_loads(): void
    {
        $this->get('/login')->assertOk()->assertSee('Sign in');
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->post('/login', ['username' => self::USERNAME, 'password' => 'wrong-password'])
            ->assertSessionHasErrors('username');

        $this->get('/')->assertRedirect('/login');
    }

    public function test_wrong_username_is_rejected(): void
    {
        $this->post('/login', ['username' => 'someone_else', 'password' => self::PASSWORD])
            ->assertSessionHasErrors('username');

        $this->get('/')->assertRedirect('/login');
    }

    public function test_correct_credentials_log_in(): void
    {
        $this->post('/login', ['username' => self::USERNAME, 'password' => self::PASSWORD])
            ->assertRedirect('/');

        $this->get('/')->assertOk();
    }

    public function test_logout_ends_the_session(): void
    {
        $this->post('/login', ['username' => self::USERNAME, 'password' => self::PASSWORD]);

        $this->post('/logout')->assertRedirect('/login');
        $this->get('/')->assertRedirect('/login');
    }

    public function test_repeated_failures_are_throttled(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->post('/login', ['username' => self::USERNAME, 'password' => 'wrong-password'])
                ->assertSessionHasErrors('username');
        }

        $this->post('/login', ['username' => self::USERNAME, 'password' => self::PASSWORD])
            ->assertSessionHasErrors('username');

        $this->get('/')->assertRedirect('/login');
    }

    public function test_changing_the_password_ends_existing_sessions(): void
    {
        $this->post('/login', ['username' => self::USERNAME, 'password' => self::PASSWORD]);

        config(['auth.single.password_hash' => Hash::make('a-new-password')]);

        $this->get('/')->assertRedirect('/login');
    }
}
