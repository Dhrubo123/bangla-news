<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('top_subheadline')->nullable()->after('title');
            $table->string('bottom_subheadline')->nullable()->after('top_subheadline');
            $table->string('byline')->nullable()->after('author_id');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['top_subheadline', 'bottom_subheadline', 'byline']);
        });
    }
};
