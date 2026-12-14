<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $categories = [
            'تقنية المعلومات' => ['شبكة', 'طابعات', 'حسابات وصلاحيات', 'أجهزة كمبيوتر'],
            'الصيانة' => ['كهرباء', 'تكييف', 'سباكة'],
            'عام' => ['أخرى'],
        ];

        foreach ($categories as $departmentName => $names) {
            $department = Department::where('name', $departmentName)->firstOrFail();

            foreach ($names as $name) {
                Category::firstOrCreate([
                    'department_id' => $department->id,
                    'name' => $name,
                ]);
            }
        }
    }
}
