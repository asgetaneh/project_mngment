<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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

        // Add self-referencing foreign key in a separate statement to avoid issues on some DB engines
        Schema::table('offices', function (Blueprint $table) {
            $table->foreign('parent_id')->references('id')->on('offices')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('offices', function (Blueprint $table) {
            // drop foreign key if it exists
            if (Schema::hasColumn('offices', 'parent_id')) {
                $sm = Schema::getConnection()->getDoctrineSchemaManager();
                $doctrineTable = $sm->listTableDetails($table->getTable());
                if ($doctrineTable->hasForeignKey('offices_parent_id_foreign')) {
                    $table->dropForeign(['parent_id']);
                } else {
                    // attempt generic drop to be safe
                    try {
                        $table->dropForeign(['parent_id']);
                    } catch (\Throwable $e) {
                        // ignore if FK not present
                    }
                }
            }
        });

        Schema::dropIfExists('offices');
    }
};
