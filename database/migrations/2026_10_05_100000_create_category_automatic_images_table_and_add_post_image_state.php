<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('category_automatic_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->timestamps();
            $table->index(['category_id', 'created_at']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->boolean('image_intentionally_removed')->default(false)->after('featured_image');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('image_intentionally_removed');
        });

        Schema::dropIfExists('category_automatic_images');
    }
};
