<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('homepage_sections', function (Blueprint $table) {
            $table->string('template_key')->default('category_feature')->after('title_bn');
            $table->json('settings')->nullable()->after('heading_color');
        });

        Schema::create('homepage_section_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('homepage_section_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('source_type', ['latest_category', 'latest_news', 'popular_news', 'manual_posts', 'epaper', 'advertisement']);
            $table->enum('selection_mode', ['automatic', 'manual'])->default('automatic');
            $table->unsignedInteger('post_limit')->default(5);
            $table->unsignedInteger('display_order')->default(1);
            $table->timestamps();
        });

        Schema::create('homepage_section_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('homepage_section_source_id')->constrained()->cascadeOnDelete();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('display_order')->default(1);
            $table->timestamps();
            $table->unique(['homepage_section_source_id', 'post_id']);
        });

        $variants = [
            'featured_left_list_right' => 'category_feature',
            'three_column_lists' => 'three_column',
            'featured_top_grid' => 'news_grid',
            'simple_list' => 'compact_list',
            'epaper_sidebar' => 'epaper',
        ];
        foreach (DB::table('homepage_sections')->get() as $section) {
            $template = $variants[$section->layout_variant] ?? 'category_feature';
            DB::table('homepage_sections')->where('id', $section->id)->update(['template_key' => $template]);
            DB::table('homepage_section_sources')->insert([
                'homepage_section_id' => $section->id,
                'category_id' => $section->category_id,
                'source_type' => $template === 'epaper' ? 'epaper' : 'latest_category',
                'selection_mode' => 'automatic',
                'post_limit' => $section->post_limit ?: 5,
                'display_order' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_section_posts');
        Schema::dropIfExists('homepage_section_sources');
        Schema::table('homepage_sections', function (Blueprint $table) {
            $table->dropColumn(['template_key', 'settings']);
        });
    }
};
