<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Employee;
use App\Models\EmployeeFile;
use App\Models\Language;
use App\Models\LeaveRequest;
use App\Models\Page;
use App\Models\Photo;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkspaceWorkflowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_setup_uses_the_token_and_closes_registration(): void
    {
        config(['workspace.setup_token' => 'workspace-test-token-for-setup-only']);
        $details = ['name' => 'First Administrator', 'email' => 'administrator@example.test',
            'password' => 'test-admin-password', 'password_confirmation' => 'test-admin-password'];

        $this->get('/setup')->assertOk();
        $this->post('/setup', $details + ['token' => 'incorrect'])->assertForbidden();
        $this->post('/setup', $details + ['token' => config('workspace.setup_token')])->assertRedirect('/login');
        $this->assertTrue(User::firstOrFail()->isAdmin());
        $this->get('/setup')->assertNotFound();
    }

    public function test_author_previews_and_publishes_a_page(): void
    {
        $language = Language::create(['name' => 'Français', 'code' => 'fr', 'rtl' => 0, 'is_default' => 1]);
        $author = $this->userWithRole('author');
        $form = ['title' => 'Guide de l’équipe', 'slug' => 'guide-equipe', 'body' => '<p>Bienvenue.</p>',
            'language_id' => $language->id, 'publication' => 'draft'];

        $this->actingAs($author)->post(route('page.store'), $form)->assertSessionHasNoErrors();
        $page = Page::where('slug', 'guide-equipe')->firstOrFail();
        $this->get(route('page.preview', $page))->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->get('/guide-equipe')->assertNotFound();
        $form['publication'] = 'published';
        $this->put(route('page.update', $page), $form)->assertSessionHasNoErrors();
        $this->get('/guide-equipe')->assertOk()->assertSee('Bienvenue.');
        $this->get(route('users.index'))->assertForbidden();
    }

    public function test_staff_leave_is_reviewed_once(): void
    {
        $staff = $this->userWithRole('employee');
        $employee = $this->employee($staff, 'staff@example.test');
        $another = $this->userWithRole('employee');
        $this->employee($another, 'another@example.test');
        $admin = $this->userWithRole('administrator');

        $this->actingAs($staff)->post(route('staff.leave'), ['type' => 'Annuel', 'start_date' => '2027-02-03',
            'end_date' => '2027-02-06', 'reason' => 'Congé planifié.'])->assertSessionHasNoErrors();
        $leave = LeaveRequest::firstOrFail();
        $this->assertEquals($employee->id, $leave->employee_id);
        $this->actingAs($another)->patch(route('staff.leave.cancel', $leave))->assertNotFound();
        $this->actingAs($admin)->patch(route('leave-requests.decide', $leave), ['status' => 'approved'])->assertRedirect();
        $this->patch(route('leave-requests.decide', $leave), ['status' => 'rejected', 'decision_note' => 'Test'])->assertConflict();
        $this->assertEquals($admin->id, $leave->fresh()->decided_by);
        $this->actingAs($staff)->get(route('staff.index'))->assertOk()->assertSee('Approuvée');
    }

    public function test_documents_are_private_and_media_can_be_published(): void
    {
        Storage::fake('employee-documents');
        Storage::fake('site-media');
        $staff = $this->userWithRole('employee');
        $employee = $this->employee($staff, 'staff@example.test');
        $another = $this->userWithRole('employee');
        $this->employee($another, 'another@example.test');
        $admin = $this->userWithRole('administrator');

        $this->actingAs($admin)->post(route('employee-files.store'), ['employee_id' => $employee->id,
            'file_type' => 'Attestation', 'file' => UploadedFile::fake()->image('document.png')])->assertSessionHasNoErrors();
        $document = EmployeeFile::firstOrFail();
        Storage::disk('employee-documents')->assertExists($document->file_path);
        $this->actingAs($another)->get(route('staff.files.download', $document))->assertNotFound();
        $this->actingAs($staff)->get(route('staff.files.download', $document))->assertDownload('document.png');
        $this->get('/storage/employee_files/'.$document->file_path)->assertNotFound();

        $this->actingAs($admin)->post(route('media.store'), ['file' => UploadedFile::fake()->image('cover.png')])->assertSessionHasNoErrors();
        $image = Photo::firstOrFail();
        $this->get('/images/media/'.$image->file)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_contact_message_is_delivered_to_the_admin_inbox(): void
    {
        $this->post('/contact', ['name' => 'Contact Test', 'email' => 'contact@example.test',
            'subject' => 'Notre site', 'message' => 'Je souhaite présenter mon projet.'])->assertRedirect('/contact');
        $admin = $this->userWithRole('administrator');
        $message = ContactMessage::firstOrFail();
        $this->actingAs($admin)->get(route('messages.index'))->assertSee('Notre site');
        $this->patch(route('messages.read', $message))->assertRedirect();
        $this->assertNotNull($message->fresh()->read_at);
    }

    private function userWithRole(string $role): User
    {
        return User::factory()->create(['role_id' => Role::firstOrCreate(['name' => $role])->id]);
    }

    private function employee(User $user, string $email): Employee
    {
        return Employee::create(['first_name' => 'Test', 'last_name' => 'Employé', 'email' => $email,
            'phone' => '000 000 000', 'status' => 'active', 'user_id' => $user->id]);
    }
}
