<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'budget')) {
                // Use 'name' instead of 'project_name'
                $table->decimal('budget', 15, 2)->default(0)->after('name');
            }

            if (!Schema::hasColumn('projects', 'status')) {
                $table->string('status')->default('planning')->after('budget');
            }

            if (!Schema::hasColumn('projects', 'start_date')) {
                $table->date('start_date')->nullable()->after('status');
            }

            if (!Schema::hasColumn('projects', 'end_date')) {
                $table->date('end_date')->nullable()->after('start_date');
            }

            if (!Schema::hasColumn('projects', 'description')) {
                $table->text('description')->nullable()->after('end_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $dropCols = ['budget', 'status', 'start_date', 'end_date', 'description'];
            foreach ($dropCols as $col) {
                if (Schema::hasColumn('projects', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
