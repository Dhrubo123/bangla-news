<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostView;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Post::class);

        $days = in_array((int) $request->input('days', 30), [7, 30, 90], true)
            ? (int) $request->input('days', 30)
            : 30;
        $from = now()->subDays($days - 1)->startOfDay();
        $posts = $this->visiblePosts();

        $statusCounts = collect(['published' => 0, 'draft' => 0, 'pending' => 0])
            ->merge((clone $posts)->select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->pluck('total', 'status'));

        $reporterIds = User::role('Reporter')->pluck('id');

        $dailyTotals = $this->visibleViewEvents()
            ->where('viewed_at', '>=', $from)
            ->selectRaw('DATE(viewed_at) as date, COUNT(*) as views')
            ->groupBy('date')
            ->pluck('views', 'date');

        return Inertia::render('Admin/Analytics/Index', [
            'days' => $days,
            'summary' => [
                'total_posts' => $statusCounts->sum(),
                'published' => (int) $statusCounts['published'],
                'draft' => (int) $statusCounts['draft'],
                'pending' => (int) $statusCounts['pending'],
                'total_views' => (int) (clone $posts)->sum('views'),
                'period_views' => (int) $dailyTotals->sum(),
            ],
            'mostViewedPosts' => (clone $posts)->with(['category:id,name_bn,slug', 'author:id,name'])
                ->orderByDesc('views')->latest('published_at')->take(10)
                ->get(['id', 'category_id', 'author_id', 'title', 'slug', 'views', 'published_at']),
            'reporterPerformance' => (clone $posts)->whereIn('author_id', $reporterIds)
                ->select('author_id', DB::raw('COUNT(*) as total_posts'), DB::raw("SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) as published_posts"), DB::raw('COALESCE(SUM(views), 0) as total_views'))
                ->with('author:id,name')->groupBy('author_id')->orderByDesc('total_posts')->get(),
            'categoryPerformance' => (clone $posts)->select('category_id', DB::raw('COUNT(*) as total_posts'), DB::raw("SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) as published_posts"), DB::raw('COALESCE(SUM(views), 0) as total_views'))
                ->with('category:id,name_bn,slug')->groupBy('category_id')->orderByDesc('total_views')->get(),
            'dailyViews' => collect(range(0, $days - 1))->map(function (int $offset) use ($from, $dailyTotals) {
                $date = $from->copy()->addDays($offset)->toDateString();
                return ['date' => $date, 'views' => (int) ($dailyTotals[$date] ?? 0)];
            }),
        ]);
    }

    private function visiblePosts(): Builder
    {
        $query = Post::query();
        $user = request()->user();

        if ($user->hasRole('Reporter')) {
            $query->where('author_id', $user->id);
        } elseif ($user->hasRole('Viewer')) {
            $query->published();
        }

        return $query;
    }

    private function visibleViewEvents(): Builder
    {
        $query = PostView::query();
        $user = request()->user();

        if ($user->hasRole('Reporter')) {
            $query->whereHas('post', fn (Builder $post) => $post->where('author_id', $user->id));
        } elseif ($user->hasRole('Viewer')) {
            $query->whereHas('post', fn (Builder $post) => $post->published());
        }

        return $query;
    }
}
