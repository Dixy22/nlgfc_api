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
        Schema::create('l_a_projects_stats', function (Blueprint $table) {
            $table->id();
            $table->integer('total_projects');
            $table->integer('no_of_beneficiaries')->nullable();
            $table->decimal('total_funds_disbursed', 10, 2);
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('local_authority_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('l_a_projects_stats');
    }
};
