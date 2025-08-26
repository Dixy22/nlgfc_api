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
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('components')->nullable();
            $table->string('logo')->nullable();
            $table->string('bg_image')->nullable();
            $table->string('website')->nullable();
            // Use foreign keys for better data integrity
            $table->foreignId('project_status_id')->constrained()->default(1); // current, upcoming, past
            $table->foreignId('funding_type_id')->constrained()->default(1); // government, donor

            $table->foreignId('page_id')->nullable()->constrained()->nullOnDelete();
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
