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

class MonthlyReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_can_view_monthly_ticket_statistics(): void
    {
        $department = $this->makeDepartment();
        $category = $this->makeCategory($department);
        $management = $this->makeUser(Role::Management, $department);
        $employee = $this->makeUser(Role::Employee, $department);

        $monthStart = now()->subMonths(2)->startOfMonth();
        $this->makeTicket($employee, $category, $department, Status::Closed, Priority::Urgent, $monthStart->copy()->addDays(2), $monthStart->copy()->addDays(3));
        $this->makeTicket($employee, $category, $department, Status::Open, Priority::Normal, $monthStart->copy()->addDays(5));

        $response = $this->actingAs($management)
            ->get(route('reports.monthly', ['month' => $monthStart->format('Y-m')]));

        $response->assertOk()
            ->assertViewHas('newTickets', 2)
            ->assertViewHas('closedTickets', 1)
            ->assertViewHas('unresolvedAfterOneDay', 1)
            ->assertViewHas('averageResolutionDays', 1.0);
    }

    public function test_employee_cannot_view_the_monthly_management_report(): void
    {
        $department = $this->makeDepartment();
        $employee = $this->makeUser(Role::Employee, $department);

        $this->actingAs($employee)
            ->get(route('reports.monthly'))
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
        Priority $priority,
        CarbonInterface $createdAt,
        ?CarbonInterface $closedAt = null,
    ): Ticket {
        $ticket = new Ticket;
        $ticket->forceFill([
            'requester_id' => $requester->id,
            'category_id' => $category->id,
            'department_id' => $department->id,
            'title' => 'تذكرة تقرير '.Str::uuid(),
            'description' => 'تذكرة لإنشاء بيانات التقرير الشهري.',
            'priority' => $priority,
            'status' => $status,
            'created_at' => $createdAt,
            'updated_at' => $closedAt ?? $createdAt,
            'closed_at' => $closedAt,
        ])->save();

        return $ticket;
    }
}
