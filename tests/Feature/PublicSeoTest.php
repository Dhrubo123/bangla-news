<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PublicSeoTest extends TestCase
{
    use DatabaseMigrations;

    public function test_article_exposes_complete_social_and_news_article_metadata(): void
    {
        Setting::query()->updateOrCreate(['key' => 'site_name'], ['value' => 'Daily Purbodesh']);
        Setting::query()->updateOrCreate(['key' => 'logo'], ['value' => 'storage/settings/logo.png']);

        $category = Category::create([
            'name_bn' => 'খেলা',
            'name_en' => 'Sports',
            'slug' => 'sports',
            'is_active' => true,
            'show_in_menu' => true,
            'menu_order' => 1,
        ]);
        $author = User::factory()->create(['name' => 'নিজস্ব প্রতিবেদক']);
        $post = Post::create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'title' => 'বাংলাদেশের জয়',
            'slug' => 'bangladesh-win',
            'short_description' => '<p>বাংলাদেশ দলের গুরুত্বপূর্ণ জয়।</p>',
            'content' => '<p>সংবাদের বিস্তারিত।</p>',
            'featured_image' => 'storage/posts/sports.jpg',
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);

        $this->get(route('news.show', $post->slug))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('seo.title', 'বাংলাদেশের জয়')
                ->where('seo.type', 'article')
                ->where('seo.site_name', 'Daily Purbodesh')
                ->where('seo.image', url('/storage/posts/sports.jpg'))
                ->where('seo.json_ld.@type', 'NewsArticle')
                ->where('seo.json_ld.headline', 'বাংলাদেশের জয়')
                ->where('seo.json_ld.articleSection', 'খেলা')
                ->where('seo.json_ld.publisher.name', 'Daily Purbodesh')
            );
    }

    public function test_search_is_noindex_and_sitemap_contains_public_content(): void
    {
        $category = Category::create([
            'name_bn' => 'জাতীয়',
            'slug' => 'national',
            'is_active' => true,
            'show_in_menu' => true,
            'menu_order' => 1,
        ]);
        $post = Post::create([
            'category_id' => $category->id,
            'author_id' => User::factory()->create()->id,
            'title' => 'জাতীয় সংবাদ',
            'slug' => 'national-story',
            'content' => 'বিস্তারিত',
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);

        $this->get(route('search', ['q' => 'জাতীয়']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('seo.robots', 'noindex,follow')
                ->where('searchTerm', 'জাতীয়')
            );

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee(url('/news/'.$post->slug), false)
            ->assertSee(url('/category/'.$category->slug), false)
            ->assertSee(url('/epaper'), false)
            ->assertSee(url('/about'), false);
    }
}
