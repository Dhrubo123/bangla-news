<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\PostView;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AnalyticsReportingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_reporter_analytics_only_contains_their_own_posts_and_views(): void
    {
        $reporter = User::where('email', 'reporter@banglanews.test')->firstOrFail();
        $editor = User::where('email', 'editor@banglanews.test')->firstOrFail();
        $own = $this->newsPost($reporter, 'my-reporter-analytics-post', 'published', 500);
        $other = $this->newsPost($editor, 'other-author-analytics-post', 'published', 900);
        PostView::create(['post_id' => $own->id, 'viewed_at' => now()]);
        PostView::create(['post_id' => $other->id, 'viewed_at' => now()]);

        $this->actingAs($reporter)->get('/admin/analytics')
            ->assertOk()
            ->assertSee($own->title)
            ->assertDontSee($other->title);
    }

    public function test_viewer_analytics_excludes_drafts_and_pending_posts(): void
    {
        $viewer = User::factory()->create(['email_verified_at' => now()]);
        $viewer->assignRole(Role::findByName('Viewer'));
        $editor = User::where('email', 'editor@banglanews.test')->firstOrFail();
        $published = $this->newsPost($editor, 'viewer-visible-analytics-post', 'published', 9999);
        $draft = $this->newsPost($editor, 'viewer-hidden-draft-analytics-post', 'draft', 99999);

        $this->actingAs($viewer)->get('/admin/analytics')
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);
    }

    private function newsPost(User $author, string $slug, string $status, int $views): Post
    {
        return Post::create([
            'category_id' => Category::firstOrFail()->id,
            'author_id' => $author->id,
            'title' => $slug,
            'slug' => $slug,
            'content' => 'Analytics test content',
            'status' => $status,
            'published_at' => $status === 'published' ? now()->subMinute() : null,
            'views' => $views,
        ]);
    }
}
