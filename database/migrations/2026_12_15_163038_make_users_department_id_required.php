<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('users')->whereNull('department_id')->exists()) {
            $generalDepartmentId = DB::table('departments')
                ->where('is_general', true)
                ->where('is_active', true)
                ->value('id');

            if ($generalDepartmentId === null) {
                throw new RuntimeException('لازم يكون فيه قسم عام نشط قبل ربط المستخدمين.');
            }

            DB::table('users')
                ->whereNull('department_id')
                ->update(['department_id' => $generalDepartmentId]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('department_id')
                ->nullable(false)
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('department_id')
                ->nullable()
                ->change();
        });
    }
};
