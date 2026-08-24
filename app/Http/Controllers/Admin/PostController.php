<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PostController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Post::class);

        $query = Post::with(['category', 'author'])->latest();
        $user = auth()->user();

        if ($user->hasRole('Reporter')) {
            $query->where('author_id', $user->id);
        } elseif ($user->hasRole('Viewer')) {
            $query->published();
        }

        foreach (['status', 'category_id', 'author_id'] as $field) {
            if (request()->filled($field)) {
                $query->where($field, request($field));
            }
        }

        if (request()->filled('date')) {
            $query->whereDate('created_at', request('date'));
        }

        if (request()->filled('search')) {
            $term = trim(request('search'));
            $query->where(fn ($search) => $search
                ->where('title', 'like', "%{$term}%")
                ->orWhere('short_description', 'like', "%{$term}%"));
        }

        return Inertia::render('Admin/Posts/Index', [
            'posts' => $query->paginate(12)->withQueryString(),
            'filters' => request()->only(['search', 'status', 'category_id', 'author_id', 'date']),
            'categories' => Category::active()->orderBy('menu_order')->get(['id', 'name_bn']),
            'authors' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create()
    {
        $this->authorize('create', Post::class);

        return Inertia::render('Admin/Posts/Form', [
            'post' => null,
            'categories' => Category::active()->with('children')->orderBy('menu_order')->get(),
            'canPublish' => auth()->user()->hasAnyRole(['Super Admin', 'Editor']),
        ]);
    }

    public function store(PostRequest $request)
    {
        $data = $this->sanitize($request->validated());
        $data['author_id'] = auth()->id();
        Post::create($data);

        return to_route('admin.posts.index')->with('success', 'News post created.');
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);

        return Inertia::render('Admin/Posts/Form', [
            'post' => $post,
            'categories' => Category::active()->with('children')->orderBy('menu_order')->get(),
            'canPublish' => auth()->user()->hasAnyRole(['Super Admin', 'Editor']),
        ]);
    }

    public function update(PostRequest $request, Post $post)
    {
        $this->authorize('update', $post);
        $post->update($this->sanitize($request->validated(), $post));

        return to_route('admin.posts.index')->with('success', 'News post updated.');
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $featuredImage = $post->featured_image;
        $videoFile = $post->video_file;
        $post->delete();
        $this->deleteStoredFile($featuredImage);
        $this->deleteStoredFile($videoFile);

        return back()->with('success', 'News post deleted.');
    }

    private function sanitize(array $data, ?Post $post = null): array
    {
        if (empty($data['slug'])) {
            $base = Str::slug($data['title']) ?: 'news';

            do {
                $data['slug'] = $base . '-' . Str::lower(Str::random(8));
            } while (Post::where('slug', $data['slug'])->exists());
        }

        if (isset($data['featured_image'])) {
            $this->deleteStoredFile($post?->featured_image);
            $data['featured_image'] = 'storage/' . $data['featured_image']->store('posts', 'public');
        } elseif (($data['remove_featured_image'] ?? false) && $post) {
            $this->deleteStoredFile($post->featured_image);
            $data['featured_image'] = null;
        }

        unset($data['remove_featured_image']);

        if (isset($data['video_file'])) {
            $this->deleteStoredFile($post?->video_file);
            $data['video_file'] = 'storage/' . $data['video_file']->store('posts/videos', 'public');
        }

        $data['content'] = preg_replace(
            '/\s(on\w+|style)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i',
            '',
            strip_tags($data['content'], '<p><br><strong><em><b><i><u><ul><ol><li><a><h2><h3><blockquote>')
        );

        if (!auth()->user()->hasAnyRole(['Super Admin', 'Editor'])) {
            $data['status'] = in_array($data['status'], ['draft', 'pending']) ? $data['status'] : 'pending';
            $data['is_featured'] = false;
            $data['is_breaking'] = false;
        }

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($data['status'] !== 'published') {
            $data['published_at'] = null;
        }

        return $data;
    }

    private function deleteStoredFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(substr($path, 8));
        }
    }
}
