<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\HomepageSection;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageTemplateBuilderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void { parent::setUp(); $this->seed(); }

    public function test_published_sports_posts_are_selected_by_the_automatic_sports_source(): void
    {
        $sports = Category::where('slug', 'sports')->firstOrFail();
        $section = HomepageSection::where('key', 'sports')->with('sources')->firstOrFail();
        $source = $section->sources->first();
        $this->assertSame('latest_category', $source->source_type);
        $this->assertSame($sports->id, $source->category_id);
        $this->assertTrue(Post::published()->where('category_id', $source->category_id)->where('slug', 'sports-1')->exists());
        $this->get('/')->assertOk()->assertSee('sports-1');
    }

    public function test_manual_selection_preserves_display_order(): void
    {
        $posts = Post::published()->take(2)->get();
        $section = HomepageSection::create(['key' => 'manual-test', 'title_bn' => 'ম্যানুয়াল', 'template_key' => 'compact_list', 'display_order' => 50, 'is_active' => true]);
        $source = $section->sources()->create(['source_type' => 'manual_posts', 'selection_mode' => 'manual', 'post_limit' => 2, 'display_order' => 1]);
        $source->sectionPosts()->create(['post_id' => $posts[1]->id, 'display_order' => 1]);
        $source->sectionPosts()->create(['post_id' => $posts[0]->id, 'display_order' => 2]);
        $this->assertSame([$posts[1]->id, $posts[0]->id], $source->fresh()->manualPosts->pluck('id')->all());
    }

    public function test_inactive_sections_are_not_sent_to_the_public_homepage(): void
    {
        $section = HomepageSection::create(['key' => 'hidden-builder-section', 'title_bn' => 'লুকানো বিল্ডার সেকশন', 'template_key' => 'compact_list', 'display_order' => 60, 'is_active' => false]);
        $section->sources()->create(['source_type' => 'latest_news', 'selection_mode' => 'automatic', 'post_limit' => 2, 'display_order' => 1]);
        $this->get('/')->assertOk()->assertDontSee('লুকানো বিল্ডার সেকশন');
    }

    public function test_three_column_section_has_exactly_three_category_sources(): void
    {
        $section = HomepageSection::where('key', 'three-departments')->with('sources.category')->firstOrFail();
        $this->assertSame('three_column', $section->template_key);
        $this->assertCount(3, $section->sources);
        $this->assertSame(['national', 'economy', 'entertainment'], $section->sources->pluck('category.slug')->all());
    }
}
