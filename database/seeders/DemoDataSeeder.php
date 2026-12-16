<?php

namespace Database\Seeders;

use App\Enums\Priority;
use App\Enums\Role;
use App\Enums\Status;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Department;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        Model::withoutEvents(fn () => $this->seedDemoData());
    }

    private function seedDemoData(): void
    {
        $it = Department::where('name', 'تقنية المعلومات')->firstOrFail();
        $maintenance = Department::where('name', 'الصيانة')->firstOrFail();
        $general = Department::where('is_general', true)->firstOrFail();

        // مستخدمون إضافيون لتجربة قسم الصيانة.
        $maintenanceUsers = [
            [
                'name' => 'موظف صيانة تجريبي',
                'email' => 'maintenance.employee@example.test',
                'role' => Role::Employee,
            ],
            [
                'name' => 'فني صيانة تجريبي',
                'email' => 'maintenance.technician@example.test',
                'role' => Role::Technician,
            ],
            [
                'name' => 'مشرف صيانة تجريبي',
                'email' => 'maintenance.teamlead@example.test',
                'role' => Role::TeamLead,
            ],
            [
                'name' => 'موظف عام تجريبي',
                'email' => 'general.employee@example.test',
                'role' => Role::Employee,
                'department' => $general,
            ],
        ];

        User::unguarded(function () use ($maintenanceUsers, $maintenance) {
            foreach ($maintenanceUsers as $data) {
                User::updateOrCreate(
                    ['email' => $data['email']],
                    [
                        'name' => $data['name'],
                        'role' => $data['role'],
                        'department_id' => ($data['department'] ?? $maintenance)->id,
                        'password' => 'password',
                        'email_verified_at' => now(),
                        'is_active' => true,
                    ]
                );
            }
        });

        $ticketExamples = [
            [
                'title' => 'انقطاع شبكة الدور الثاني',
                'description' => 'أجهزة الدور الثاني لا تستطيع الاتصال بالشبكة.',
                'department' => $it,
                'category' => 'شبكة',
                'requester' => 'employee@example.test',
                'assignee' => 'technician@example.test',
                'status' => Status::InProgress,
                'priority' => Priority::Urgent,
                'days_ago' => 1,
            ],
            [
                'title' => 'الطابعة لا تسحب الورق',
                'description' => 'الطابعة تحتاج فحصًا، والورق يعلق أثناء الطباعة.',
                'department' => $it,
                'category' => 'طابعات',
                'requester' => 'employee@example.test',
                'assignee' => 'technician@example.test',
                'status' => Status::Assigned,
                'priority' => Priority::Normal,
                'days_ago' => 2,
            ],
            [
                'title' => 'طلب صلاحية للنظام الداخلي',
                'description' => 'أحتاج صلاحية الوصول إلى لوحة التقارير.',
                'department' => $it,
                'category' => 'حسابات وصلاحيات',
                'requester' => 'employee@example.test',
                'assignee' => null,
                'status' => Status::Open,
                'priority' => Priority::Low,
                'days_ago' => 3,
            ],
            [
                'title' => 'جهاز الكمبيوتر بطيء',
                'description' => 'الجهاز بطيء عند فتح البرامج والاجتماعات.',
                'department' => $it,
                'category' => 'أجهزة كمبيوتر',
                'requester' => 'employee@example.test',
                'assignee' => 'technician@example.test',
                'status' => Status::OnHold,
                'priority' => Priority::Normal,
                'days_ago' => 4,
            ],
            [
                'title' => 'إصلاح مشكلة تسجيل الدخول',
                'description' => 'تم فحص الحساب وحل مشكلة تسجيل الدخول.',
                'department' => $it,
                'category' => 'حسابات وصلاحيات',
                'requester' => 'employee@example.test',
                'assignee' => 'technician@example.test',
                'status' => Status::Closed,
                'priority' => Priority::Normal,
                'days_ago' => 7,
                'closing_note' => 'تم تحديث إعدادات الحساب والتأكد من نجاح الدخول.',
            ],
            [
                'title' => 'التكييف لا يبرد',
                'description' => 'التكييف في المكتب لا يخرج هواءً باردًا.',
                'department' => $maintenance,
                'category' => 'تكييف',
                'requester' => 'maintenance.employee@example.test',
                'assignee' => 'maintenance.technician@example.test',
                'status' => Status::InProgress,
                'priority' => Priority::Urgent,
                'days_ago' => 1,
            ],
            [
                'title' => 'مشكلة في إنارة المكتب',
                'description' => 'بعض وحدات الإضاءة تحتاج إلى إصلاح.',
                'department' => $maintenance,
                'category' => 'كهرباء',
                'requester' => 'maintenance.employee@example.test',
                'assignee' => 'maintenance.technician@example.test',
                'status' => Status::Assigned,
                'priority' => Priority::Normal,
                'days_ago' => 2,
            ],
            [
                'title' => 'تسريب مياه في دورة المياه',
                'description' => 'يوجد تسريب بسيط يحتاج إلى فحص.',
                'department' => $maintenance,
                'category' => 'سباكة',
                'requester' => 'maintenance.employee@example.test',
                'assignee' => null,
                'status' => Status::Open,
                'priority' => Priority::Low,
                'days_ago' => 3,
            ],
            [
                'title' => 'طلب خدمة عامة',
                'description' => 'طلب مساعدة في نقل بعض المعدات المكتبية.',
                'department' => $general,
                'category' => 'أخرى',
                'requester' => 'admin@example.test',
                'assignee' => null,
                'status' => Status::Open,
                'priority' => Priority::Normal,
                'days_ago' => 1,
            ],
            [
                'title' => 'تعطل البريد الإلكتروني',
                'description' => 'رسائل البريد لا تصل إلى صندوق الوارد منذ بداية اليوم.',
                'department' => $it,
                'category' => 'حسابات وصلاحيات',
                'requester' => 'employee@example.test',
                'assignee' => null,
                'status' => Status::Open,
                'priority' => Priority::Urgent,
                'days_ago' => 0,
            ],
            [
                'title' => 'تحديث برامج أجهزة الفريق',
                'description' => 'نحتاج تثبيت التحديثات المطلوبة على أجهزة الفريق.',
                'department' => $it,
                'category' => 'أجهزة كمبيوتر',
                'requester' => 'maintenance.employee@example.test',
                'assignee' => 'technician@example.test',
                'status' => Status::Closed,
                'priority' => Priority::Low,
                'days_ago' => 12,
                'closing_note' => 'تم تثبيت التحديثات وإعادة تشغيل الأجهزة بنجاح.',
            ],
            [
                'title' => 'مشكلة اتصال في قاعة الاجتماعات',
                'description' => 'الاتصال بالشبكة غير مستقر داخل قاعة الاجتماعات.',
                'department' => $it,
                'category' => 'شبكة',
                'requester' => 'general.employee@example.test',
                'assignee' => 'technician@example.test',
                'status' => Status::OnHold,
                'priority' => Priority::Normal,
                'months_ago' => 1,
                'days_ago' => 6,
            ],
            [
                'title' => 'استبدال لوحة مفاتيح',
                'description' => 'بعض أزرار لوحة المفاتيح لا تعمل وتحتاج إلى استبدال.',
                'department' => $it,
                'category' => 'أجهزة كمبيوتر',
                'requester' => 'employee@example.test',
                'assignee' => 'technician@example.test',
                'status' => Status::Closed,
                'priority' => Priority::Low,
                'months_ago' => 1,
                'days_ago' => 14,
                'closing_note' => 'تم استبدال لوحة المفاتيح واختبارها.',
            ],
            [
                'title' => 'إضافة مستخدم جديد للنظام',
                'description' => 'يرجى تجهيز حساب موظف جديد وتحديد الصلاحيات الأساسية.',
                'department' => $it,
                'category' => 'حسابات وصلاحيات',
                'requester' => 'general.employee@example.test',
                'assignee' => null,
                'status' => Status::Open,
                'priority' => Priority::Normal,
                'months_ago' => 1,
                'days_ago' => 2,
            ],
            [
                'title' => 'فحص دوري لوحدة التكييف',
                'description' => 'صوت الوحدة مرتفع وتحتاج إلى فحص وصيانة دورية.',
                'department' => $maintenance,
                'category' => 'تكييف',
                'requester' => 'maintenance.employee@example.test',
                'assignee' => 'maintenance.technician@example.test',
                'status' => Status::Closed,
                'priority' => Priority::Normal,
                'months_ago' => 2,
                'days_ago' => 8,
                'closing_note' => 'تم تنظيف الوحدة وتغيير الفلتر.',
            ],
            [
                'title' => 'مقبس كهرباء لا يعمل',
                'description' => 'المقبس بجوار مكتب الاستقبال لا يعمل.',
                'department' => $maintenance,
                'category' => 'كهرباء',
                'requester' => 'general.employee@example.test',
                'assignee' => 'maintenance.technician@example.test',
                'status' => Status::Closed,
                'priority' => Priority::Urgent,
                'months_ago' => 2,
                'days_ago' => 18,
                'closing_note' => 'تم استبدال المقبس واختبار التوصيل.',
            ],
            [
                'title' => 'صيانة تسريب في خط المياه',
                'description' => 'يوجد تسريب بسيط أسفل الحوض في الدور الأول.',
                'department' => $maintenance,
                'category' => 'سباكة',
                'requester' => 'maintenance.employee@example.test',
                'assignee' => 'maintenance.technician@example.test',
                'status' => Status::Assigned,
                'priority' => Priority::Normal,
                'months_ago' => 2,
                'days_ago' => 4,
            ],
            [
                'title' => 'نقل مكتب إلى الدور الثالث',
                'description' => 'مطلوب المساعدة في نقل مكتب وبعض المعدات.',
                'department' => $general,
                'category' => 'أخرى',
                'requester' => 'admin@example.test',
                'assignee' => null,
                'status' => Status::Closed,
                'priority' => Priority::Low,
                'months_ago' => 4,
                'days_ago' => 10,
                'closing_note' => 'تم نقل المكتب والمعدات إلى الموقع الجديد.',
            ],
            [
                'title' => 'تغيير نقطة شبكة في مكتب الموارد البشرية',
                'description' => 'نقطة الشبكة لا تعمل بعد نقل المكتب.',
                'department' => $it,
                'category' => 'شبكة',
                'requester' => 'employee@example.test',
                'assignee' => 'technician@example.test',
                'status' => Status::Closed,
                'priority' => Priority::Normal,
                'months_ago' => 4,
                'days_ago' => 20,
                'closing_note' => 'تم فحص الكابل وإعادة تفعيل نقطة الشبكة.',
            ],
            [
                'title' => 'إصلاح وحدة إنارة في المكتب',
                'description' => 'وحدة الإنارة فوق مكتب الموظف لا تعمل.',
                'department' => $maintenance,
                'category' => 'كهرباء',
                'requester' => 'maintenance.employee@example.test',
                'assignee' => 'maintenance.technician@example.test',
                'status' => Status::Closed,
                'priority' => Priority::Low,
                'months_ago' => 4,
                'days_ago' => 25,
                'closing_note' => 'تم استبدال وحدة الإنارة واختبارها.',
            ],
        ];

        foreach ($ticketExamples as $example) {
            $category = Category::where('department_id', $example['department']->id)
                ->where('name', $example['category'])
                ->firstOrFail();

            $requester = User::where('email', $example['requester'])->firstOrFail();

            $assignee = isset($example['assignee'])
                ? User::where('email', $example['assignee'])->first()
                : null;

            $createdAt = now()
                ->subMonths($example['months_ago'] ?? 0)
                ->subDays($example['days_ago']);

            $ticket = Ticket::firstOrNew([
                'requester_id' => $requester->id,
                'title' => $example['title'],
            ]);

            $ticket->forceFill([
                'description' => $example['description'],
                'department_id' => $example['department']->id,
                'category_id' => $category->id,
                'assignee_id' => $assignee?->id,
                'status' => $example['status'],
                'priority' => $example['priority'],
                'closing_note' => $example['closing_note'] ?? null,
                'closed_at' => $example['status'] === Status::Closed
                    ? $createdAt->copy()->addHours(3)
                    : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ])->save();

            $commentUser = $assignee ?? $requester;

            Comment::firstOrCreate([
                'ticket_id' => $ticket->id,
                'user_id' => $commentUser->id,
                'body' => 'تعليق تجريبي لمراجعة المحادثة على التذكرة.',
            ]);

            AuditLog::firstOrCreate(
                [
                    'user_id' => $requester->id,
                    'auditable_type' => $ticket->getMorphClass(),
                    'auditable_id' => $ticket->id,
                    'action' => 'ticket.created',
                ],
                [
                    'new_value' => [
                        'title' => $ticket->title,
                        'status' => Status::Open->value,
                        'priority' => $ticket->priority->value,
                    ],
                    'old_value' => null,
                    'created_at' => $createdAt,
                ]
            );

            if ($assignee) {
                AuditLog::firstOrCreate(
                    [
                        'user_id' => User::where('email', $example['department']->is_general
                            ? 'admin@example.test'
                            : ($example['department']->id === $maintenance->id
                                ? 'maintenance.teamlead@example.test'
                                : 'teamlead@example.test'))->value('id'),
                        'auditable_type' => $ticket->getMorphClass(),
                        'auditable_id' => $ticket->id,
                        'action' => 'ticket.assigned',
                    ],
                    [
                        'new_value' => ['assignee_id' => $assignee->id],
                        'old_value' => ['assignee_id' => null],
                        'created_at' => $createdAt->copy()->addMinutes(10),
                    ]
                );
            }

            if ($example['status'] !== Status::Open) {
                AuditLog::firstOrCreate(
                    [
                        'user_id' => $assignee?->id ?? $requester->id,
                        'auditable_type' => $ticket->getMorphClass(),
                        'auditable_id' => $ticket->id,
                        'action' => 'ticket.status_changed',
                    ],
                    [
                        'old_value' => ['status' => Status::Open->value],
                        'new_value' => ['status' => $example['status']->value],
                        'created_at' => $createdAt->copy()->addHour(),
                    ]
                );
            }
        }
    }
}
