<?php

namespace Tests\Feature;

use App\Enums\Priority;
use App\Enums\Role;
use App\Enums\Status;
use App\Models\Category;
use App\Models\Department;
use App\Models\Ticket;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class TeamReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_team_lead_report_is_scoped_to_department_and_selected_month(): void
    {
        $department = $this->makeDepartment();
        $otherDepartment = $this->makeDepartment();
        $category = $this->makeCategory($department);
        $otherCategory = $this->makeCategory($otherDepartment);
        $teamLead = $this->makeUser(Role::TeamLead, $department);
        $employee = $this->makeUser(Role::Employee, $department);
        $technician = $this->makeUser(Role::Technician, $department);
        $otherEmployee = $this->makeUser(Role::Employee, $otherDepartment);

        $monthStart = now()->subMonth()->startOfMonth();
        $this->makeTicket(
            $employee,
            $category,
            $department,
            Status::Closed,
            $monthStart->copy()->addDays(2),
            $technician,
            $monthStart->copy()->addDays(3),
        );
        $this->makeTicket(
            $employee,
            $category,
            $department,
            Status::Open,
            $monthStart->copy()->addDays(5),
        );
        $this->makeTicket(
            $otherEmployee,
            $otherCategory,
            $otherDepartment,
            Status::Closed,
            $monthStart->copy()->addDays(4),
            null,
            $monthStart->copy()->addDays(5),
        );

        $this->actingAs($teamLead)
            ->get(route('reports.team', ['month' => $monthStart->format('Y-m')]))
            ->assertOk()
            ->assertViewHas('newTickets', 2)
            ->assertViewHas('closedTickets', 1)
            ->assertViewHas('closedPercentage', 50)
            ->assertViewHas('lateTickets', 1)
            ->assertViewHas('averageResolutionDays', 1.0)
            ->assertViewHas('ticketsByCategory', fn ($rows): bool => $rows->count() === 1 && $rows->first()['total'] === 2)
            ->assertViewHas('ticketsByTechnician', fn ($rows): bool => $rows->count() === 1 && $rows->first()['total'] === 1);
    }

    public function test_employee_cannot_view_the_team_report(): void
    {
        $department = $this->makeDepartment();
        $employee = $this->makeUser(Role::Employee, $department);

        $this->actingAs($employee)
            ->get(route('reports.team'))
            ->assertForbidden();
    }

    private function makeDepartment(): Department
    {
        return Department::query()->create([
            'name' => 'قسم تقرير '.Str::uuid(),
            'is_general' => false,
            'is_active' => true,
        ]);
    }

    private function makeCategory(Department $department): Category
    {
        return Category::query()->create([
            'name' => 'تصنيف تقرير '.Str::uuid(),
            'department_id' => $department->id,
            'is_active' => true,
        ]);
    }

    private function makeUser(Role $role, Department $department): User
    {
        return User::factory()->create([
            'name' => 'مستخدم تقرير',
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
        Status $status,
        CarbonInterface $createdAt,
        ?User $assignee = null,
        ?CarbonInterface $closedAt = null,
    ): Ticket {
        $ticket = new Ticket;
        $ticket->forceFill([
            'requester_id' => $requester->id,
            'assignee_id' => $assignee?->id,
            'category_id' => $category->id,
            'department_id' => $department->id,
            'title' => 'تذكرة تقرير '.Str::uuid(),
            'description' => 'تذكرة لإنشاء بيانات تقرير القسم.',
            'priority' => Priority::Normal,
            'status' => $status,
            'created_at' => $createdAt,
            'updated_at' => $closedAt ?? $createdAt,
            'closed_at' => $closedAt,
        ]);

        $ticket->save();

        return $ticket;
    }
}
