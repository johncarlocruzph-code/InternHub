<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register_and_wait_for_approval(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'student_id' => '2026-09999',
            'required_hours' => 486,
            'password' => 'Str0ng#Password2026',
            'password_confirmation' => 'Str0ng#Password2026',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));

        $this->assertSame('pending', User::where('email', 'test@example.com')->first()->account_status);
    }
}
