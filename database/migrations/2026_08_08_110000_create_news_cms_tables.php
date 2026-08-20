<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); $table->string('name_bn'); $table->string('name_en')->nullable(); $table->string('slug')->unique();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->boolean('is_active')->default(true); $table->boolean('show_in_menu')->default(true); $table->unsignedInteger('menu_order')->default(0); $table->timestamps();
        });
        Schema::create('posts', function (Blueprint $table) {
            $table->id(); $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('sub_category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            $table->string('title'); $table->string('slug')->unique(); $table->text('short_description')->nullable(); $table->longText('content'); $table->string('featured_image')->nullable();
            $table->enum('status', ['draft','pending','published'])->default('draft'); $table->boolean('is_featured')->default(false); $table->boolean('is_breaking')->default(false); $table->timestamp('published_at')->nullable(); $table->unsignedInteger('views')->default(0); $table->string('meta_title')->nullable(); $table->text('meta_description')->nullable(); $table->timestamps();
        });
        Schema::create('homepage_sections', function (Blueprint $table) {
            $table->id(); $table->string('key')->unique(); $table->string('title_bn'); $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('layout_variant', ['featured_left_list_right','three_column_lists','featured_top_grid','simple_list','epaper_sidebar'])->default('featured_left_list_right'); $table->unsignedInteger('post_limit')->default(5); $table->unsignedInteger('display_order')->default(0); $table->boolean('is_active')->default(true); $table->string('background_color')->nullable(); $table->string('heading_color')->nullable(); $table->timestamps();
        });
        Schema::create('e_papers', function (Blueprint $table) { $table->id(); $table->string('title'); $table->string('cover_image'); $table->string('pdf_file'); $table->date('publication_date'); $table->boolean('is_active')->default(true); $table->timestamps(); });
        Schema::create('breaking_news', function (Blueprint $table) { $table->id(); $table->string('title'); $table->string('url')->nullable(); $table->boolean('is_active')->default(true); $table->unsignedInteger('display_order')->default(0); $table->timestamp('expires_at')->nullable(); $table->timestamps(); });
        Schema::create('advertisements', function (Blueprint $table) { $table->id(); $table->string('title'); $table->string('placement'); $table->string('image'); $table->string('target_url')->nullable(); $table->timestamp('start_at')->nullable(); $table->timestamp('end_at')->nullable(); $table->boolean('is_active')->default(true); $table->timestamps(); });
    }
    public function down(): void { Schema::dropIfExists('advertisements'); Schema::dropIfExists('breaking_news'); Schema::dropIfExists('e_papers'); Schema::dropIfExists('homepage_sections'); Schema::dropIfExists('posts'); Schema::dropIfExists('categories'); }
};
