<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Add phase_id column if it doesn't exist
            if (!Schema::hasColumn('tasks', 'phase_id')) {
                $table->unsignedBigInteger('phase_id')->nullable()->after('project_id');

                // Foreign key to phases table
                $table->foreign('phase_id')
                      ->references('id')
                      ->on('phases')
                      ->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (Schema::hasColumn('tasks', 'phase_id')) {
                $table->dropForeign(['phase_id']);
                $table->dropColumn('phase_id');
            }
        });
    }
};
