<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add nullable 'deadline' column if it doesn't exist
        Schema::table('phases', function (Blueprint $table) {
            if (! Schema::hasColumn('phases', 'deadline')) {
                $table->timestamp('deadline')->nullable()->after('end_date');
            }
        });

        // If we added the column, try to populate it from an existing date column
        if (Schema::hasColumn('phases', 'deadline')) {
            if (Schema::hasColumn('phases', 'end_date')) {
                // Copy end_date -> deadline for rows where deadline is null
                DB::table('phases')
                    ->whereNotNull('end_date')
                    ->whereNull('deadline')
                    ->update(['deadline' => DB::raw('end_date')]);
            } elseif (Schema::hasColumn('phases', 'start_date')) {
                // Fallback: copy start_date -> deadline
                DB::table('phases')
                    ->whereNotNull('start_date')
                    ->whereNull('deadline')
                    ->update(['deadline' => DB::raw('start_date')]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('phases', function (Blueprint $table) {
            if (Schema::hasColumn('phases', 'deadline')) {
                $table->dropColumn('deadline');
            }
        });
    }
};
