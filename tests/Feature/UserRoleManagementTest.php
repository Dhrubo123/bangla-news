<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserRoleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_super_admin_can_create_an_editor(): void
    {
        $admin = User::where('email', 'admin@banglanews.test')->firstOrFail();
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'New Editor', 'email' => 'new-editor@example.test',
            'password' => 'password', 'password_confirmation' => 'password', 'role' => 'Editor', 'is_active' => true,
        ])->assertRedirect('/admin/users');

        $this->assertTrue(User::where('email', 'new-editor@example.test')->firstOrFail()->hasRole('Editor'));
    }

    public function test_reporter_cannot_visit_user_management_or_publish_a_post(): void
    {
        $reporter = User::where('email', 'reporter@banglanews.test')->firstOrFail();
        $post = $this->postFor($reporter, 'reporter-pending', 'pending');

        $this->actingAs($reporter)->get('/admin/users')->assertForbidden();
        $this->actingAs($reporter)->put('/admin/posts/'.$post->id, $this->postPayload($post, 'published'))->assertRedirect('/admin/posts');
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'status' => 'pending']);
    }

    public function test_reporter_only_sees_own_posts(): void
    {
        $reporter = User::where('email', 'reporter@banglanews.test')->firstOrFail();
        $editor = User::where('email', 'editor@banglanews.test')->firstOrFail();
        $own = $this->postFor($reporter, 'reporter-own', 'draft');
        $other = $this->postFor($editor, 'editor-other', 'draft');

        $this->actingAs($reporter)->get('/admin/posts')->assertOk()->assertSee($own->title)->assertDontSee($other->title);
    }

    public function test_editor_can_publish_a_pending_post(): void
    {
        $editor = User::where('email', 'editor@banglanews.test')->firstOrFail();
        $reporter = User::where('email', 'reporter@banglanews.test')->firstOrFail();
        $post = $this->postFor($reporter, 'pending-editor-publish', 'pending');

        $this->actingAs($editor)->put('/admin/posts/'.$post->id, $this->postPayload($post, 'published'))->assertRedirect('/admin/posts');
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'status' => 'published']);
    }

    public function test_viewer_only_sees_published_posts_in_the_admin_list(): void
    {
        $viewer = User::factory()->create(['email_verified_at' => now()]);
        $viewer->assignRole(Role::findByName('Viewer'));
        $editor = User::where('email', 'editor@banglanews.test')->firstOrFail();
        $published = $this->postFor($editor, 'viewer-published', 'published');
        $published->forceFill(['published_at' => now()->subSecond()])->saveQuietly();
        $draft = $this->postFor($editor, 'viewer-draft', 'draft');

        $this->actingAs($viewer)->get('/admin/posts?status=published')
            ->assertOk()
            ->assertDontSee($draft->title);

        $this->actingAs($viewer)->get('/admin/posts?status=draft')
            ->assertOk()
            ->assertSee('&quot;total&quot;:0', false);
    }

    private function postFor(User $author, string $slug, string $status): Post
    {
        return Post::create(['category_id' => Category::firstOrFail()->id, 'author_id' => $author->id, 'title' => $slug, 'slug' => $slug, 'content' => 'Test content', 'status' => $status]);
    }

    private function postPayload(Post $post, string $status): array
    {
        return ['category_id' => $post->category_id, 'title' => $post->title, 'slug' => $post->slug, 'content' => $post->content, 'status' => $status, 'is_featured' => false, 'is_breaking' => false];
    }
}
