<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_account_cannot_log_in(): void
    {
        $pending = User::factory()->create(['account_status' => 'pending']);

        $this->post('/login', [
            'email' => $pending->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_rejected_account_cannot_log_in(): void
    {
        $rejected = User::factory()->create(['account_status' => 'rejected']);

        $this->post('/login', [
            'email' => $rejected->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_approved_account_can_log_in(): void
    {
        $approved = User::factory()->create();

        $this->post('/login', [
            'email' => $approved->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
    }

    public function test_admin_can_approve_a_pending_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pending = User::factory()->create(['account_status' => 'pending']);

        $this->actingAs($admin)
            ->patch(route('admin.users.review', $pending), ['status' => 'approved'])
            ->assertRedirect(route('admin.users'));

        $this->assertSame('approved', $pending->fresh()->account_status);
    }

    public function test_student_cannot_approve_accounts(): void
    {
        $student = User::factory()->create();
        $pending = User::factory()->create(['account_status' => 'pending']);

        $this->actingAs($student)
            ->patch(route('admin.users.review', $pending), ['status' => 'approved'])
            ->assertForbidden();

        $this->assertSame('pending', $pending->fresh()->account_status);
    }
}
