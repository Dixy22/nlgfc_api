<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_version_id')->constrained()->cascadeOnDelete();
            $table->foreignId('block_type_id')->constrained('block_types');
            $table->integer('sort_index');
            $table->json('props_json');
            $table->string('key')->nullable();
            $table->timestamps();
            $table->index(['page_version_id', 'sort_index']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blocks');
    }
};
