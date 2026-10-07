<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $this->authorize('viewAny', Post::class);
        $posts = $this->visiblePosts();

        return Inertia::render('Dashboard', [
            'todayDate' => today()->toDateString(),
            'stats' => [
                'published_now' => (clone $posts)->published()->count(),
                'scheduled' => (clone $posts)->where('status', 'published')->where('published_at', '>', now())->count(),
                'drafts' => (clone $posts)->where('status', 'draft')->count(),
                'pending' => (clone $posts)->where('status', 'pending')->count(),
                'today' => (clone $posts)->whereDate('created_at', today())->count(),
                'categories' => Category::count(),
                'views' => (clone $posts)->sum('views'),
            ],
            'recentPosts' => (clone $posts)->with(['category', 'author'])->latest()->take(6)->get(),
        ]);
    }

    private function visiblePosts(): Builder
    {
        $posts = Post::query();
        $user = request()->user();

        if ($user->hasRole('Reporter')) {
            $posts->where('author_id', $user->id);
        } elseif ($user->hasRole('Viewer')) {
            $posts->published();
        }

        return $posts;
    }
}
