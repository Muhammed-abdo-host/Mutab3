<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $departments=[
            ['name'=>'عام','is_general'=>true],
            ['name'=>'تقنية المعلومات','is_general'=>false],
            ['name'=>'الصيانة','is_general'=>false],

        ];

        foreach($departments as $department)
            {
                Department::firstOrCreate(
                    ['name'=>$department['name']],
                    ['is_general'=>$department['is_general']],

                );
            }
    }
}
