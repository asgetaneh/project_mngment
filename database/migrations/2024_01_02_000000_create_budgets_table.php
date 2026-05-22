<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
  
    Schema::table('projects', function (Blueprint $table) {
        if (Schema::hasColumn('projects', 'budget')) {
            $table->dropColumn('budget');
        }
        if (Schema::hasColumn('projects', 'status')) {
            $table->dropColumn('status');
        }
        if (Schema::hasColumn('projects', 'start_date')) {
            $table->dropColumn('start_date');
        }
        if (Schema::hasColumn('projects', 'end_date')) {
            $table->dropColumn('end_date');
        }
        if (Schema::hasColumn('projects', 'description')) {
            $table->dropColumn('description');
        }
    });

    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
        $table->dropColumn('budget');
    });
    }
};
