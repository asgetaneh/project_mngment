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

    Schema::create('projects', function (Blueprint $table) {

        $table->id(); 



        // Core Identity - Unique and Searchable

        $table->string('project_code')->unique()->comment('JU-ICT-YYYY-XXX');

        $table->string('name')->index(); 

        $table->string('client_name');

        $table->enum('project_type', ['internal', 'external'])->default('internal');

        

        // Accurate Financial Tracking

        $table->decimal('budget', 15, 2)->default(0.00);

        $table->date('start_date');

        $table->date('end_date');



        // Organizational Hierarchy

        // ensure 'offices' table is migrated first

        $table->foreignId('office_id')->constrained('offices')->onDelete('cascade');



        // References to the 'users' table (Officers/Directors)

        $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');

        $table->foreignId('director_id')->nullable()->constrained('users')->onDelete('set null');



        // Reference to your 'Teams/Squads' table

        $table->foreignId('team_id')->nullable()->constrained('teams')->onDelete('set null');



        // Classification

        $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium')->index();

        $table->enum('status', ['initiation', 'planning', 'execution', 'monitoring', 'closure'])->default('initiation')->index();



        $table->softDeletes(); // Professional archiving instead of permanent deletion

        $table->timestamps();

    });

}



    /**

     * Reverse the migrations.

     */

    public function down(): void

    {

        Schema::dropIfExists('projects');

    }

};

