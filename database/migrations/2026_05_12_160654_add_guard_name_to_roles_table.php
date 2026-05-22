<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // If your DB supports ALTER COLUMN via Schema::table change(), ensure doctrine/dbal is installed.
        // Fallback uses raw SQL which works on MySQL.
        if (! Schema::hasColumn('roles', 'guard_name')) {
            Schema::table('roles', function (Blueprint $table) {
                $table->string('guard_name')->default('web')->after('name');
            });
        } else {
            // Use raw SQL to set default and NOT NULL safely on MySQL
            DB::statement("ALTER TABLE `roles` MODIFY `guard_name` VARCHAR(255) NOT NULL DEFAULT 'web'");
        }
    }

    public function down(): void
    {
        // revert to no default but keep column (adjust if you prefer to drop)
        DB::statement("ALTER TABLE `roles` MODIFY `guard_name` VARCHAR(255) NOT NULL");
    }
};
