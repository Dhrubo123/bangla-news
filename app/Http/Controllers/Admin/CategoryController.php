<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Category::class);

        return Inertia::render('Admin/Categories/Index', [
            'categories' => Category::with('parent')->withCount('posts')->orderBy('menu_order')->get(),
        ]);
    }

    public function create()
    {
        $this->authorize('create', Category::class);

        return Inertia::render('Admin/Categories/Form', [
            'category' => null,
            'parents' => Category::orderBy('menu_order')->get(),
        ]);
    }

    public function store(CategoryRequest $request)
    {
        Category::create($request->validated());

        return to_route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(Category $category)
    {
        $this->authorize('update', $category);

        return Inertia::render('Admin/Categories/Form', [
            'category' => $category,
            'parents' => Category::whereKeyNot($category->id)->orderBy('menu_order')->get(),
        ]);
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $this->authorize('update', $category);
        $category->update($request->validated());

        return to_route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);

        $posts = $category->posts()->get(['id', 'featured_image', 'video_file']);
        $files = $posts
            ->flatMap(fn ($post) => [$post->featured_image, $post->video_file])
            ->filter(fn ($path) => $path && str_starts_with($path, 'storage/'))
            ->map(fn ($path) => substr($path, 8));

        DB::transaction(function () use ($posts, $category) {
            $posts->each->delete();
            $category->delete();
        });

        $files->each(fn ($path) => Storage::disk('public')->delete($path));

        return to_route('admin.categories.index')
            ->with('success', "Category and {$posts->count()} related news post(s) deleted permanently.");
    }
}
