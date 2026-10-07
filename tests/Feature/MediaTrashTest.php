<?php

namespace Tests\Feature;

use App\Models\MediaTrash;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaTrashTest extends TestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake('local');
        $this->seed();
    }

    public function test_editor_can_move_and_restore_a_post_image_without_changing_article_content(): void
    {
        $editor = User::where('email', 'editor@banglanews.test')->firstOrFail();
        $post = Post::where('slug', 'sports-1')->firstOrFail();
        $post->update(['featured_image' => 'storage/posts/recoverable.jpg', 'image_caption' => 'Original caption']);
        Storage::disk('public')->put('posts/recoverable.jpg', 'image-bytes');

        $this->actingAs($editor)->post(route('admin.images.destroy', $post))->assertRedirect();

        $post->refresh();
        $this->assertNull($post->featured_image);
        $this->assertTrue($post->image_intentionally_removed);
        $this->assertSame('বাংলা নিউজের বিশেষ প্রতিবেদনে ঘটনার প্রেক্ষাপট এবং প্রয়োজনীয় তথ্য দায়িত্বশীলভাবে উপস্থাপন করা হয়েছে।', $post->content);
        $trash = MediaTrash::firstOrFail();
        Storage::disk('local')->assertExists($trash->trash_path);
        Storage::disk('public')->assertMissing('posts/recoverable.jpg');

        $this->actingAs($editor)->post(route('admin.media-trash.restore', $trash))->assertRedirect();

        $post->refresh();
        $this->assertSame('storage/posts/recoverable.jpg', $post->featured_image);
        $this->assertSame('Original caption', $post->image_caption);
        $this->assertFalse($post->image_intentionally_removed);
        Storage::disk('public')->assertExists('posts/recoverable.jpg');
        $this->assertDatabaseCount('media_trash', 0);
    }

    public function test_shared_image_stays_public_and_can_be_restored_to_removed_post(): void
    {
        $editor = User::where('email', 'editor@banglanews.test')->firstOrFail();
        $first = Post::where('slug', 'sports-1')->firstOrFail();
        $second = Post::where('slug', 'sports-2')->firstOrFail();
        $first->update(['featured_image' => 'storage/posts/shared.jpg']);
        $second->update(['featured_image' => 'storage/posts/shared.jpg']);
        Storage::disk('public')->put('posts/shared.jpg', 'shared-image');

        $this->actingAs($editor)->post(route('admin.images.destroy', $first))->assertRedirect();

        Storage::disk('public')->assertExists('posts/shared.jpg');
        $this->assertSame('storage/posts/shared.jpg', $second->fresh()->featured_image);
        $trash = MediaTrash::firstOrFail();
        Storage::disk('local')->assertExists($trash->trash_path);

        $this->actingAs($editor)->post(route('admin.media-trash.restore', $trash))->assertRedirect();
        $this->assertSame('storage/posts/shared.jpg', $first->fresh()->featured_image);
        Storage::disk('public')->assertExists('posts/shared.jpg');
        $this->assertDatabaseCount('media_trash', 0);
    }

    public function test_reporter_cannot_access_media_trash_or_remove_images(): void
    {
        $reporter = User::where('email', 'reporter@banglanews.test')->firstOrFail();
        $post = Post::where('slug', 'sports-1')->firstOrFail();
        $post->update(['featured_image' => 'storage/posts/protected.jpg']);
        Storage::disk('public')->put('posts/protected.jpg', 'protected');

        $this->actingAs($reporter)->get(route('admin.media-trash.index'))->assertForbidden();
        $this->actingAs($reporter)->post(route('admin.images.destroy', $post))->assertForbidden();
        $this->assertSame('storage/posts/protected.jpg', $post->fresh()->featured_image);
        Storage::disk('public')->assertExists('posts/protected.jpg');
    }

    public function test_cleanup_processes_more_than_one_thousand_expired_entries_and_keeps_unexpired_entries(): void
    {
        $now = now();
        $rows = collect(range(1, 1001))->map(fn ($id) => [
            'original_path' => "storage/posts/expired-{$id}.jpg",
            'trash_path' => "media-trash/expired-{$id}.jpg",
            'media_type' => 'image',
            'deleted_at' => $now->copy()->subDays(31),
            'expires_at' => $now->copy()->subMinute(),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        foreach ($rows->chunk(250) as $chunk) MediaTrash::insert($chunk->all());
        MediaTrash::create([
            'original_path' => 'storage/posts/not-expired.jpg',
            'trash_path' => 'media-trash/not-expired.jpg',
            'deleted_at' => $now,
            'expires_at' => $now->copy()->addDay(),
        ]);

        $this->artisan('media-trash:purge')->assertSuccessful();

        $this->assertDatabaseCount('media_trash', 1);
        $this->assertDatabaseHas('media_trash', ['original_path' => 'storage/posts/not-expired.jpg']);
    }
}
