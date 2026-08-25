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
            'categories' => Category::with('parent')->withCount('posts')->orderBy('menu_order')->orderBy('id')->get(),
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
        DB::transaction(function () use ($request) {
            $category = Category::create($this->categoryData($request));
            $this->placeCategoryAt($category, (int) $category->menu_order);
        });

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
        $oldParentId = $category->parent_id;

        DB::transaction(function () use ($request, $category, $oldParentId) {
            $category->update($this->categoryData($request, $category));

            if ($oldParentId !== $category->parent_id) {
                $this->normalizeSiblings($oldParentId);
            }

            $this->placeCategoryAt($category, (int) $category->menu_order);
        });

        return to_route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);

        $posts = $category->posts()->get(['id', 'featured_image', 'video_file']);
        $categoryImage = $category->image;
        $files = $posts
            ->flatMap(fn ($post) => [$post->featured_image, $post->video_file])
            ->filter(fn ($path) => $path && str_starts_with($path, 'storage/'))
            ->map(fn ($path) => substr($path, 8));

        DB::transaction(function () use ($posts, $category) {
            $posts->each->delete();
            $category->delete();
        });

        $files->each(fn ($path) => Storage::disk('public')->delete($path));
        $this->deleteStoredFile($categoryImage);

        return to_route('admin.categories.index')
            ->with('success', "Category and {$posts->count()} related news post(s) deleted permanently.");
    }

    private function categoryData(CategoryRequest $request, ?Category $category = null): array
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteStoredFile($category?->image);
            $data['image'] = 'storage/' . $request->file('image')->store('categories', 'public');
        } elseif (($data['remove_image'] ?? false) && $category) {
            $this->deleteStoredFile($category->image);
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        unset($data['remove_image']);

        return $data;
    }

    private function deleteStoredFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(substr($path, 8));
        }
    }

    private function placeCategoryAt(Category $category, int $position): void
    {
        $siblings = $this->siblings($category->parent_id)
            ->whereKeyNot($category->id)
            ->orderBy('menu_order')
            ->orderBy('id')
            ->get();

        $position = max(1, min($position, $siblings->count() + 1));
        $ordered = $siblings->all();
        array_splice($ordered, $position - 1, 0, [$category]);

        foreach ($ordered as $index => $sibling) {
            Category::whereKey($sibling->id)->update(['menu_order' => $index + 1]);
        }
    }

    private function normalizeSiblings(?int $parentId): void
    {
        $this->siblings($parentId)
            ->orderBy('menu_order')
            ->orderBy('id')
            ->get()
            ->each(fn (Category $sibling, int $index) => Category::whereKey($sibling->id)->update(['menu_order' => $index + 1]));
    }

    private function siblings(?int $parentId)
    {
        return Category::query()->where('parent_id', $parentId);
    }
}
