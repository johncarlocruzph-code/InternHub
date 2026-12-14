<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\DtrEntry;
use App\Models\User;
use App\Support\StudentId;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    private function makeEntry(User $owner): DtrEntry
    {
        $entry = new DtrEntry();
        $entry->user_id = $owner->id;
        $entry->entry_date = '2026-12-01';
        $entry->time_in = '08:00';
        $entry->time_out = '17:00';
        $entry->task_description = 'Test task';
        $entry->save();

        return $entry;
    }

    private function makeDocument(User $owner): Document
    {
        $document = new Document();
        $document->user_id = $owner->id;
        $document->title = 'Test report';
        $document->type = 'weekly_report';
        $document->path = 'documents/does-not-exist.pdf';
        $document->save();

        return $document;
    }

    private function registrationData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Secure User',
            'email' => 'secure@example.com',
            'student_id' => '2026-09998',
            'required_hours' => 486,
            'password' => 'Str0ng#Password2026',
            'password_confirmation' => 'Str0ng#Password2026',
        ], $overrides);
    }

    public function test_guest_is_redirected_from_dtr_page(): void
    {
        $this->get('/dtr')->assertRedirect('/login');
    }

    public function test_student_cannot_open_admin_panel(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_open_admin_panel(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_student_cannot_edit_another_students_dtr_entry(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $entry = $this->makeEntry($owner);

        $this->actingAs($other)->get(route('dtr.edit', $entry))->assertForbidden();
    }

    public function test_student_cannot_delete_another_students_dtr_entry(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $entry = $this->makeEntry($owner);

        $this->actingAs($other)->delete(route('dtr.destroy', $entry))->assertForbidden();

        $this->assertDatabaseHas('dtr_entries', ['id' => $entry->id]);
    }

    public function test_student_cannot_download_another_students_document(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $document = $this->makeDocument($owner);

        $this->actingAs($other)->get(route('documents.download', $document))->assertForbidden();
    }

    public function test_student_cannot_use_admin_review_route(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $entry = $this->makeEntry($owner);

        $this->actingAs($other)
            ->patch(route('admin.dtr.review', $entry), ['status' => 'approved'])
            ->assertForbidden();
    }

    public function test_weak_password_is_rejected_on_registration(): void
    {
        $this->post('/register', $this->registrationData([
            'email' => 'weak@example.com',
            'student_id' => '2026-09997',
            'password' => 'weakpass',
            'password_confirmation' => 'weakpass',
        ]))->assertSessionHasErrors('password');
    }

    public function test_student_id_must_match_the_format(): void
    {
        $this->post('/register', $this->registrationData([
            'email' => 'format@example.com',
            'student_id' => '12345',
        ]))->assertSessionHasErrors('student_id');
    }

    public function test_required_hours_must_be_provided(): void
    {
        $data = $this->registrationData(['email' => 'hours@example.com', 'student_id' => '2026-09996']);
        unset($data['required_hours']);

        $this->post('/register', $data)->assertSessionHasErrors('required_hours');
    }

    public function test_student_id_is_stored_encrypted(): void
    {
        $this->post('/register', $this->registrationData());

        $user = User::where('email', 'secure@example.com')->first();

        $this->assertNotNull($user);
        $this->assertNotSame('2026-09998', $user->student_id);
        $this->assertSame('2026-09998', StudentId::reveal($user->student_id));
        $this->assertSame(486, (int) $user->required_hours);
    }
}
