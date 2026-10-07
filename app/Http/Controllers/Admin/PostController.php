<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\CategoryAutomaticImage;
use App\Models\Post;
use App\Models\StoredFileUsage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PostController extends Controller
{
    private const IMAGE_MANAGER_PER_PAGE = 18;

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

        if (request('publication') === 'published_now') {
            $query->where('status', 'published')->whereNotNull('published_at')->where('published_at', '<=', now());
        } elseif (request('publication') === 'scheduled') {
            $query->where('status', 'published')->where('published_at', '>', now());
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
            'filters' => request()->only(['search', 'status', 'publication', 'category_id', 'author_id', 'date']),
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
        $data = $this->sanitize($request->validated(), null, $request);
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
        $oldImage = $post->featured_image;
        $oldImageCaption = $post->image_caption;
        $oldVideo = $post->video_file;
        DB::transaction(function () use ($request, $post, $oldImage, $oldImageCaption) {
            $post->update($this->sanitize($request->validated(), $post, $request));

            if ($oldImage !== $post->featured_image) {
                StoredFileUsage::trashIfUnused($oldImage, auth()->id(), 'post_featured_image', $post->id, [
                    'image_caption' => $oldImageCaption,
                ]);
            }
        });
        if ($oldVideo !== $post->video_file) {
            StoredFileUsage::deleteIfUnused($oldVideo);
        }

        return to_route('admin.posts.index')->with('success', 'News post updated.');
    }
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $featuredImage = $post->featured_image;
        $videoFile = $post->video_file;
        $post->delete();
        StoredFileUsage::deleteIfUnused($featuredImage);
        StoredFileUsage::deleteIfUnused($videoFile);

        return back()->with('success', 'News post deleted.');
    }

    public function imageIndex(Request $request)
    {
        $this->allowImageManagement();

        return Inertia::render('Admin/Images/Index', [
            'images' => $this->imageQuery($request)->latest('updated_at')->paginate(self::IMAGE_MANAGER_PER_PAGE)->withQueryString(),
            'categories' => Category::orderBy('menu_order')->orderBy('name_bn')->get(['id', 'name_bn']),
            'filters' => $request->only('category_id'),
        ]);
    }

    public function removePostImageFromManager(Post $post)
    {
        $this->allowImageManagement();
        $this->removeOnlyImage($post);

        return back()->with('success', 'Image moved to the media trash for 30 days. The news post itself was not changed.');
    }

    public function removeSelectedPostImages(Request $request)
    {
        $this->allowImageManagement();

        $data = $request->validate([
            'post_ids' => ['required', 'array', 'min:1'],
            'post_ids.*' => ['integer'],
            'page' => ['required', 'integer', 'min:1'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        // Bulk removal is intentionally limited to items visible on the selected page.
        $visibleIds = $this->imageQuery($request)
            ->latest('updated_at')
            ->paginate(self::IMAGE_MANAGER_PER_PAGE, ['id'], 'page', $data['page'])
            ->pluck('id');
        $selectedIds = collect($data['post_ids'])->intersect($visibleIds)->values();

        Post::whereIn('id', $selectedIds)->get()->each(fn (Post $post) => $this->removeOnlyImage($post));

        return back()->with('success', 'Selected images moved to the media trash for 30 days. News content was kept intact.');
    }

    private function sanitize(array $data, ?Post $post, Request $request): array
    {
        if (empty($data['slug'])) {
            $base = Str::slug($data['title']) ?: 'news';

            do {
                $data['slug'] = $base . '-' . Str::lower(Str::random(8));
            } while (Post::where('slug', $data['slug'])->exists());
        }

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = 'storage/' . $request->file('featured_image')->store('posts', 'public');
            $data['image_intentionally_removed'] = false;
        } elseif (($data['remove_featured_image'] ?? false) && $post) {
            $data['featured_image'] = null;
            $data['image_caption'] = null;
            $data['image_intentionally_removed'] = true;
        } elseif (! $post) {
            // The selected pool image is stored on the post, so it never changes on refresh.
            $data['featured_image'] = CategoryAutomaticImage::query()
                ->where('category_id', $data['category_id'])
                ->inRandomOrder()
                ->value('path');
            $data['image_intentionally_removed'] = false;
        } else {
            // A blank file control must never clear an existing post image.
            unset($data['featured_image']);
        }

        unset($data['remove_featured_image']);

        if ($request->hasFile('video_file')) {
            $data['video_file'] = 'storage/' . $request->file('video_file')->store('posts/videos', 'public');
        }

        $data['content'] = preg_replace(
            '/\s(on\w+|style)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i',
            '',
            strip_tags($data['content'], '<p><br><strong><em><b><i><u><ul><ol><li><a><h2><h3><blockquote>')
        );

        if (! auth()->user()->hasAnyRole(['Super Admin', 'Editor'])) {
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

    private function allowImageManagement(): void
    {
        abort_unless(auth()->user()->hasAnyRole(['Super Admin', 'Editor']), 403);
    }

    private function imageQuery(Request $request)
    {
        return Post::query()
            ->with('category:id,name_bn')
            ->whereNotNull('featured_image')
            ->where('featured_image', '!=', '')
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')));
    }

    private function removeOnlyImage(Post $post): void
    {
        DB::transaction(function () use ($post) {
            $post = Post::query()->lockForUpdate()->findOrFail($post->id);
            $path = $post->featured_image;
            $caption = $post->image_caption;
            $post->update([
                'featured_image' => null,
                'image_caption' => null,
                'image_intentionally_removed' => true,
            ]);
            StoredFileUsage::trashIfUnused($path, auth()->id(), 'post_featured_image', $post->id, [
                'image_caption' => $caption,
            ]);
        });
    }
}
