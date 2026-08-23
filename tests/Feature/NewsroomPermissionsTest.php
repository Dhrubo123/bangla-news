<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class NewsroomPermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_editor_can_manage_sections_and_reporter_cannot_publish_or_manage_sections(): void
    {
        $editor = User::factory()->create(['email_verified_at'=>now()]);
        $editor->assignRole(Role::findByName('Editor'));
        $this->actingAs($editor)->get('/admin/sections')->assertOk();

        $reporter = User::factory()->create(['email_verified_at'=>now()]);
        $reporter->assignRole(Role::findByName('Reporter'));
        $this->actingAs($reporter)->get('/admin/sections')->assertForbidden();
        $this->assertFalse($reporter->can('publish', new Post()));
    }

    public function test_empty_post_filters_do_not_hide_posts(): void
    {
        $editor = User::factory()->create(['email_verified_at'=>now()]);
        $editor->assignRole(Role::findByName('Editor'));
        $this->actingAs($editor)->get('/admin/posts?status=&category_id=&author_id=&date=')
            ->assertOk()
            ->assertSee('national-1');
    }

    public function test_editor_can_save_a_new_published_post(): void
    {
        $editor = User::factory()->create(['email_verified_at'=>now()]);
        $editor->assignRole(Role::findByName('Editor'));
        $category = \App\Models\Category::first();
        $this->actingAs($editor)->post('/admin/posts', [
            'category_id'=>$category->id, 'title'=>'Saved newsroom test', 'slug'=>'saved-newsroom-test',
            'content'=>'A valid article body.', 'status'=>'published',
        ])->assertRedirect('/admin/posts');
        $this->assertDatabaseHas('posts',['slug'=>'saved-newsroom-test','status'=>'published']);
    }

    public function test_bangla_post_can_be_saved_without_manually_entering_a_slug(): void
    {
        $editor = User::factory()->create(['email_verified_at'=>now()]);
        $editor->assignRole(Role::findByName('Editor'));
        $this->actingAs($editor)->post('/admin/posts',['category_id'=>\App\Models\Category::first()->id,'title'=>'নতুন বাংলা প্রতিবেদন','content'=>'সংবাদের বিস্তারিত অংশ।','status'=>'published'])->assertRedirect('/admin/posts');
        $this->assertDatabaseHas('posts',['title'=>'নতুন বাংলা প্রতিবেদন','status'=>'published']);
    }

    public function test_editor_can_optionally_attach_a_video_to_a_post(): void
    {
        Storage::fake('public');
        $editor = User::factory()->create(['email_verified_at' => now()]);
        $editor->assignRole(Role::findByName('Editor'));
        $video = UploadedFile::fake()->create('article-video.mp4', 1024, 'video/mp4');

        $this->actingAs($editor)->post('/admin/posts', [
            'category_id' => \App\Models\Category::first()->id,
            'title' => 'Video newsroom test', 'slug' => 'video-newsroom-test',
            'content' => 'A valid article body.', 'status' => 'published', 'video_file' => $video,
        ])->assertRedirect('/admin/posts');

        $post = Post::where('slug', 'video-newsroom-test')->firstOrFail();
        $this->assertNotNull($post->video_file);
        Storage::disk('public')->assertExists(substr($post->video_file, 8));
    }

    public function test_editor_can_optionally_add_a_youtube_link_to_a_post(): void
    {
        $editor = User::factory()->create(['email_verified_at' => now()]);
        $editor->assignRole(Role::findByName('Editor'));

        $this->actingAs($editor)->post('/admin/posts', [
            'category_id' => \App\Models\Category::first()->id,
            'title' => 'YouTube newsroom test', 'slug' => 'youtube-newsroom-test',
            'content' => 'A valid article body.', 'status' => 'published',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ])->assertRedirect('/admin/posts');

        $this->assertDatabaseHas('posts', ['slug' => 'youtube-newsroom-test', 'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ']);
    }
}
