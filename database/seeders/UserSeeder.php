<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        if (! app()->environment('local')) {
            return;
        }

        $it = Department::where('name', 'تقنية المعلومات')->firstOrFail();
        $general = Department::query()->where('is_general', true)->firstOrFail();

        $users = [
            ['name' => 'موظف تجريبي', 'email' => 'employee@example.test', 'role' => Role::Employee, 'department_id' => $it->id],
            ['name' => 'فني تجريبي', 'email' => 'technician@example.test', 'role' => Role::Technician, 'department_id' => $it->id],
            ['name' => 'مشرف تجريبي', 'email' => 'teamlead@example.test', 'role' => Role::TeamLead, 'department_id' => $it->id],
            ['name' => 'أدمن تجريبي', 'email' => 'admin@example.test', 'role' => Role::Admin, 'department_id' => $general->id],
            ['name' => 'إدارة عليا تجريبي', 'email' => 'management@example.test', 'role' => Role::Management, 'department_id' => $general->id],
        ];
        User::unguarded(function () use ($users) {
            foreach ($users as $data) {
                User::updateOrCreate(
                    ['email' => $data['email']],
                    $data + [
                        'password' => 'password',   // الـ cast 'hashed' في User بيعمل hash تلقائي
                        'email_verified_at' => now(),
                        'is_active' => true,
                    ]
                );
            }
        });
    }
}
