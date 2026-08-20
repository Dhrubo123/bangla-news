<?php

namespace Database\Seeders;

use App\Models\Advertisement;
use App\Models\BreakingNews;
use App\Models\Category;
use App\Models\EPaper;
use App\Models\HomepageSection;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = ['users.view','users.create','users.update','users.delete','roles.manage','posts.view','posts.create','posts.update.own','posts.update.any','posts.delete.own','posts.delete.any','posts.publish','posts.feature','categories.manage','homepage-sections.manage','breaking-news.manage','advertisements.manage','epapers.manage','settings.manage'];
        foreach ($permissions as $permission) Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        foreach (['Super Admin' => $permissions, 'Editor' => ['posts.view','posts.create','posts.update.any','posts.delete.any','posts.publish','posts.feature','categories.manage','homepage-sections.manage','breaking-news.manage','advertisements.manage','epapers.manage'], 'Reporter' => ['posts.view','posts.create','posts.update.own','posts.delete.own'], 'Viewer' => ['posts.view']] as $name => $grants) Role::firstOrCreate(['name' => $name, 'guard_name' => 'web'])->syncPermissions($grants);

        $admin = User::updateOrCreate(['email' => 'admin@banglanews.test'], ['name' => 'Super Admin', 'password' => Hash::make('password'), 'email_verified_at' => now(), 'is_active' => true]); $admin->syncRoles('Super Admin');
        $editor = User::updateOrCreate(['email' => 'editor@banglanews.test'], ['name' => 'Sample Editor', 'password' => Hash::make('password'), 'email_verified_at' => now(), 'is_active' => true]); $editor->syncRoles('Editor');
        $reporter = User::updateOrCreate(['email' => 'reporter@banglanews.test'], ['name' => 'Sample Reporter', 'password' => Hash::make('password'), 'email_verified_at' => now(), 'is_active' => true]); $reporter->syncRoles('Reporter');

        $categories = [['জাতীয়','national'],['চট্টগ্রাম','chattogram'],['সারাবিশ্ব','world'],['অর্থনীতি','economy'],['খেলা','sports'],['বিনোদন','entertainment'],['শিক্ষা','education'],['বিজ্ঞান ও প্রযুক্তি','science-technology'],['জীবনধারা','lifestyle'],['ধর্ম','religion'],['মতামত','opinion']];
        foreach ($categories as $index => [$name, $slug]) Category::updateOrCreate(['slug' => $slug], ['name_bn' => $name, 'name_en' => str($slug)->replace('-', ' ')->title(), 'is_active' => true, 'show_in_menu' => true, 'menu_order' => $index + 1]);

        foreach (Category::all() as $category) for ($i = 1; $i <= 3; $i++) {
            $title = $category->name_bn.' বিভাগের সর্বশেষ গুরুত্বপূর্ণ সংবাদ '.$i;
            Post::updateOrCreate(['slug' => $category->slug.'-'.$i], ['category_id' => $category->id, 'author_id' => $admin->id, 'title' => $title, 'short_description' => 'বাংলা নিউজের এই প্রতিবেদনে সাম্প্রতিক তথ্য ও প্রেক্ষাপট তুলে ধরা হয়েছে।', 'content' => 'বাংলা নিউজের বিশেষ প্রতিবেদনে ঘটনার প্রেক্ষাপট এবং প্রয়োজনীয় তথ্য দায়িত্বশীলভাবে উপস্থাপন করা হয়েছে।', 'status' => 'published', 'is_featured' => $i === 1, 'published_at' => now()->subHours($i), 'views' => $i * 20]);
        }

        EPaper::updateOrCreate(['title' => 'বাংলা নিউজ ই-পেপার'], ['cover_image' => 'images/epaper-placeholder.svg', 'pdf_file' => '#', 'publication_date' => today(), 'is_active' => true]);
        Advertisement::updateOrCreate(['title' => 'হোমপেজ নমুনা বিজ্ঞাপন'], ['placement' => 'homepage_middle', 'image' => 'images/nbc-news24-logo.png', 'target_url' => 'https://example.com', 'is_active' => true]);
        BreakingNews::updateOrCreate(['title' => 'খেলার সর্বশেষ খবর: বাংলাদেশের দারুণ জয়'], ['url' => '/news/sports-1', 'is_active' => true, 'display_order' => 1]);

        $categoryId = fn (string $slug) => Category::where('slug', $slug)->value('id');
        $section = function (string $key, string $title, string $template, array $sources, int $order) {
            $item = HomepageSection::updateOrCreate(['key' => $key], ['title_bn' => $title, 'template_key' => $template, 'display_order' => $order, 'is_active' => true, 'post_limit' => 5, 'layout_variant' => 'featured_left_list_right']);
            $item->sources()->delete();
            foreach ($sources as $index => $source) $item->sources()->create($source + ['selection_mode' => 'automatic', 'post_limit' => 5, 'display_order' => $index + 1]);
        };
        HomepageSection::query()->update(['is_active' => false]);
        $section('hero-lead', 'প্রধান খবর', 'hero_lead', [['source_type' => 'latest_news']], 1);
        $section('national', 'জাতীয়', 'category_feature', [['source_type' => 'latest_category', 'category_id' => $categoryId('national')]], 2);
        $section('chattogram', 'চট্টগ্রাম', 'category_feature', [['source_type' => 'latest_category', 'category_id' => $categoryId('chattogram')]], 3);
        $section('three-departments', 'তিনটি বিভাগ', 'three_column', [['source_type' => 'latest_category', 'category_id' => $categoryId('national')],['source_type' => 'latest_category', 'category_id' => $categoryId('economy')],['source_type' => 'latest_category', 'category_id' => $categoryId('entertainment')]], 4);
        $section('homepage-advertisement', 'হোমপেজ বিজ্ঞাপন', 'advertisement', [['source_type' => 'advertisement']], 5);
        $section('sports', 'খেলা', 'news_grid', [['source_type' => 'latest_category', 'category_id' => $categoryId('sports')]], 6);
        $section('science-technology', 'বিজ্ঞান ও প্রযুক্তি', 'category_feature', [['source_type' => 'latest_category', 'category_id' => $categoryId('science-technology')]], 7);
        $section('opinion', 'মতামত', 'compact_list', [['source_type' => 'latest_category', 'category_id' => $categoryId('opinion')]], 8);
        $section('epaper', 'দৈনিক ই-পেপার', 'epaper', [['source_type' => 'epaper']], 9);
    }
}
