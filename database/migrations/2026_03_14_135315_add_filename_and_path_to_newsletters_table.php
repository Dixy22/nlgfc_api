<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('newsletters', function (Blueprint $table) {
            // Add filename if it doesn't exist
            if (!Schema::hasColumn('newsletters', 'filename')) {
                $table->string('filename')->after('title');
            }
            // Add path if it doesn't exist
            if (!Schema::hasColumn('newsletters', 'path')) {
                $table->string('path')->after('filename');
            }
        });
    }

    public function down(): void
    {
        Schema::table('newsletters', function (Blueprint $table) {
            if (Schema::hasColumn('newsletters', 'path')) {
                $table->dropColumn('path');
            }
            if (Schema::hasColumn('newsletters', 'filename')) {
                $table->dropColumn('filename');
            }
        });
    }
};
