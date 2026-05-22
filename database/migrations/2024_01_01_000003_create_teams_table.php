<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedBigInteger('leader_id')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            // foreign key to users table (null on delete)
            $table->foreign('leader_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            // drop foreign key if it exists
            if (Schema::hasColumn('teams', 'leader_id')) {
                $sm = Schema::getConnection()->getDoctrineSchemaManager();
                $doctrineTable = $sm->listTableDetails($table->getTable());
                // attempt to drop foreign key safely (works on most DBs)
                foreach ($doctrineTable->getForeignKeys() as $fk) {
                    if (in_array('leader_id', $fk->getLocalColumns(), true)) {
                        $table->dropForeign($fk->getName());
                    }
                }
            }
        });

        Schema::dropIfExists('teams');
    }
};
