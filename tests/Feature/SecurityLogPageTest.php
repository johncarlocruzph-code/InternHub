<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityLogPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_security_log(): void
    {
        $this->get('/admin/security-log')->assertRedirect('/login');
    }

    public function test_student_cannot_open_security_log(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)->get('/admin/security-log')->assertForbidden();
    }

    public function test_admin_can_open_security_log(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin/security-log')->assertOk();
    }
}
