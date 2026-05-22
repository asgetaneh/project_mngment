<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('teams', function (Blueprint $table) {
            // nullable foreign key to users table
            $table->foreignId('leader_id')->nullable()->constrained('users')->nullOnDelete()->after('description');
        });
    }

    public function down()
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropConstrainedForeignId('leader_id');
        });
    }
};
