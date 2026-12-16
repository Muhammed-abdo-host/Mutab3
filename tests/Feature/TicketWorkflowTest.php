<?php

namespace Tests\Feature;

use App\Enums\Priority;
use App\Enums\Role;
use App\Enums\Status;
use App\Models\Category;
use App\Models\Department;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class TicketWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_create_ticket_in_category_department(): void
    {
        $department = $this->makeDepartment();
        $category = $this->makeCategory($department);
        $employee = $this->makeUser(Role::Employee, $department);

        $this->actingAs($employee)
            ->post(route('tickets.store'), [
                'title' => 'الشبكة لا تعمل',
                'description' => 'انقطاع في الاتصال.',
                'category_id' => $category->id,
                'priority' => Priority::Normal->value,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('tickets', [
            'requester_id' => $employee->id,
            'department_id' => $department->id,
            'category_id' => $category->id,
            'status' => Status::Open->value,
        ]);
    }

    public function test_employee_can_edit_own_unassigned_ticket_only(): void
    {
        $department = $this->makeDepartment();
        $category = $this->makeCategory($department);
        $employee = $this->makeUser(Role::Employee, $department);
        $ticket = $this->makeTicket($employee, $category, $department);

        $this->actingAs($employee)
            ->patch(route('tickets.update', $ticket), [
                'title' => 'عنوان جديد',
                'description' => 'وصف محدث.',
                'category_id' => $category->id,
            ])
            ->assertRedirect();

        $technician = $this->makeUser(Role::Technician, $department);
        $ticket->assignee()->associate($technician);
        $ticket->status = Status::Assigned;
        $ticket->save();

        $this->actingAs($employee)
            ->get(route('tickets.edit', $ticket))
            ->assertForbidden();
    }

    public function test_team_lead_can_assign_ticket_to_technician_in_same_department(): void
    {
        $department = $this->makeDepartment();
        $category = $this->makeCategory($department);
        $teamLead = $this->makeUser(Role::TeamLead, $department);
        $technician = $this->makeUser(Role::Technician, $department);
        $ticket = $this->makeTicket($this->makeUser(Role::Employee, $department), $category, $department);

        $this->actingAs($teamLead)
            ->patch(route('tickets.assign', $ticket), [
                'assignee_id' => $technician->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'assignee_id' => $technician->id,
            'status' => Status::Assigned->value,
        ]);
    }

    public function test_team_lead_can_change_priority_in_own_department(): void
    {
        $department = $this->makeDepartment();
        $category = $this->makeCategory($department);
        $teamLead = $this->makeUser(Role::TeamLead, $department);
        $ticket = $this->makeTicket($this->makeUser(Role::Employee, $department), $category, $department);

        $this->actingAs($teamLead)
            ->patch(route('tickets.priority.update', $ticket), [
                'priority' => Priority::Urgent->value,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'priority' => Priority::Urgent->value,
        ]);
    }

    public function test_assigned_technician_can_close_ticket_with_optional_note(): void
    {
        $department = $this->makeDepartment();
        $category = $this->makeCategory($department);
        $technician = $this->makeUser(Role::Technician, $department);
        $ticket = $this->makeTicket(
            $this->makeUser(Role::Employee, $department),
            $category,
            $department,
            Status::InProgress,
            $technician,
        );

        $this->actingAs($technician)
            ->patch(route('tickets.status.update', $ticket), [
                'status' => Status::Closed->value,
                'closing_note' => 'تم إصلاح المشكلة.',
            ])
            ->assertRedirect();

        $ticket->refresh();

        $this->assertSame(Status::Closed, $ticket->status);
        $this->assertSame('تم إصلاح المشكلة.', $ticket->closing_note);
        $this->assertNotNull($ticket->closed_at);
    }

    public function test_employee_cannot_view_another_employees_ticket(): void
    {
        $department = $this->makeDepartment();
        $category = $this->makeCategory($department);
        $owner = $this->makeUser(Role::Employee, $department);
        $otherEmployee = $this->makeUser(Role::Employee, $department);
        $ticket = $this->makeTicket($owner, $category, $department);

        $this->actingAs($otherEmployee)
            ->get(route('tickets.show', $ticket))
            ->assertForbidden();
    }

    public function test_ticket_owner_can_comment_and_upload_image(): void
    {
        Storage::fake('local');

        $department = $this->makeDepartment();
        $category = $this->makeCategory($department);
        $employee = $this->makeUser(Role::Employee, $department);
        $ticket = $this->makeTicket($employee, $category, $department);

        $this->actingAs($employee)
            ->post(route('tickets.comments.store', $ticket), [
                'body' => 'جربت مرة تانية ولسه المشكلة موجودة.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'ticket_id' => $ticket->id,
            'user_id' => $employee->id,
            'body' => 'جربت مرة تانية ولسه المشكلة موجودة.',
        ]);

        $this->actingAs($employee)
            ->post(route('tickets.attachments.store', $ticket), [
                'attachment' => UploadedFile::fake()->image('problem.png'),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('attachments', [
            'ticket_id' => $ticket->id,
            'original_name' => 'problem.png',
        ]);

        $attachment = $ticket->attachments()->firstOrFail();
        Storage::disk('local')->assertExists($attachment->path);
    }

    private function makeDepartment(): Department
    {
        return Department::query()->create([
            'name' => 'قسم اختبار '.Str::uuid(),
            'is_general' => false,
            'is_active' => true,
        ]);
    }

    private function makeCategory(Department $department): Category
    {
        return Category::query()->create([
            'name' => 'تصنيف '.Str::uuid(),
            'department_id' => $department->id,
            'is_active' => true,
        ]);
    }

    private function makeUser(Role $role, Department $department): User
    {
        return User::factory()->create([
            'name' => 'مستخدم اختبار',
            'email' => Str::uuid().'@example.test',
            'role' => $role,
            'department_id' => $department->id,
            'is_active' => true,
        ]);
    }

    private function makeTicket(
        User $requester,
        Category $category,
        Department $department,
        Status $status = Status::Open,
        ?User $assignee = null,
    ): Ticket {
        $ticket = new Ticket;
        $ticket->title = 'تذكرة اختبار';
        $ticket->description = 'وصف اختبار.';
        $ticket->priority = Priority::Normal;
        $ticket->status = $status;
        $ticket->requester()->associate($requester);
        $ticket->category()->associate($category);
        $ticket->department()->associate($department);

        if ($assignee !== null) {
            $ticket->assignee()->associate($assignee);
        }

        $ticket->save();

        return $ticket;
    }
}
