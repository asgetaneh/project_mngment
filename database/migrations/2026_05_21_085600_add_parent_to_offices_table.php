<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('offices')) {
            // If the table doesn't exist, create it instead (safe fallback)
            Schema::create('offices', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->string('name');
                $table->string('code')->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
                $table->unique(['parent_id', 'name']);
            });

            Schema::table('offices', function (Blueprint $table) {
                $table->foreign('parent_id')->references('id')->on('offices')->onDelete('set null');
            });

            return;
        }

        // If table exists, add the missing columns/foreign key
        Schema::table('offices', function (Blueprint $table) {
            if (! Schema::hasColumn('offices', 'parent_id')) {
                $table->unsignedBigInteger('parent_id')->nullable()->after('id');
            }
            if (! Schema::hasColumn('offices', 'code')) {
                $table->string('code')->nullable()->after('parent_id');
            }
            if (! Schema::hasColumn('offices', 'description')) {
                $table->text('description')->nullable()->after('code');
            }
            if (! Schema::hasColumn('offices', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('description');
            }
            if (! Schema::hasColumn('offices', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('is_active');
            }
        });

        // Add FK if not present (wrapped in try/catch to avoid errors on some DB setups)
        try {
            Schema::table('offices', function (Blueprint $table) {
                $table->foreign('parent_id')->references('id')->on('offices')->onDelete('set null');
            });
        } catch (\Throwable $e) {
            // ignore if FK already exists or DB engine doesn't support it
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('offices')) {
            Schema::table('offices', function (Blueprint $table) {
                if (Schema::hasColumn('offices', 'parent_id')) {
                    try {
                        $table->dropForeign(['parent_id']);
                    } catch (\Throwable $e) {
                        // ignore if FK not present
                    }
                    $table->dropColumn('parent_id');
                }
                if (Schema::hasColumn('offices', 'code')) {
                    $table->dropColumn('code');
                }
                if (Schema::hasColumn('offices', 'description')) {
                    $table->dropColumn('description');
                }
                if (Schema::hasColumn('offices', 'is_active')) {
                    $table->dropColumn('is_active');
                }
                if (Schema::hasColumn('offices', 'sort_order')) {
                    $table->dropColumn('sort_order');
                }
            });
        }
    }
};
