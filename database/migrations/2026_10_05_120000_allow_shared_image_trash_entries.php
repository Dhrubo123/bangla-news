<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('media_trash', function (Blueprint $table) {
            $table->dropUnique('media_trash_original_path_unique');
            $table->index('original_path', 'media_trash_original_path_index');
        });
    }

    public function down(): void
    {
        // Duplicate paths may be legitimate shared images. Do not delete
        // trash entries merely to reintroduce the former unique constraint.
    }
};
