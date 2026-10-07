<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Models\CategoryAutomaticImage;
use App\Models\StoredFileUsage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Category::class);

        return Inertia::render('Admin/Categories/Index', [
            'categories' => Category::with('parent')->withCount(['posts', 'automaticImages'])->orderBy('menu_order')->orderBy('id')->get(),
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
            'category' => $category->load(['automaticImages' => fn ($query) => $query->latest()]),
            'parents' => Category::whereKeyNot($category->id)->orderBy('menu_order')->get(),
        ]);
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $this->authorize('update', $category);
        $oldParentId = $category->parent_id;
        $previousImage = $category->image;

        DB::transaction(function () use ($request, $category, $oldParentId, $previousImage) {
            $category->update($this->categoryData($request, $category));

            if ($oldParentId !== $category->parent_id) {
                $this->normalizeSiblings($oldParentId);
            }

            $this->placeCategoryAt($category, (int) $category->menu_order);

            if ($previousImage !== $category->image) {
                StoredFileUsage::trashIfUnused($previousImage, auth()->id(), 'category_fallback_image', $category->id);
            }
        });

        return to_route('admin.categories.index')->with('success', 'Category updated.');
    }
    public function uploadAutomaticImages(Request $request, Category $category)
    {
        $this->authorize('update', $category);

        $data = $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        foreach ($data['images'] as $image) {
            $category->automaticImages()->create([
                'path' => 'storage/' . $image->store('categories/automatic', 'public'),
            ]);
        }

        return back()->with('success', 'Automatic category images uploaded.');
    }

    public function destroyAutomaticImage(Category $category, CategoryAutomaticImage $automaticImage)
    {
        $this->authorize('update', $category);
        abort_unless($automaticImage->category_id === $category->id, 404);

        DB::transaction(function () use ($category, $automaticImage) {
            $path = $automaticImage->path;
            $automaticImage->delete();
            StoredFileUsage::trashIfUnused($path, auth()->id(), 'category_automatic_image', $category->id);
        });

        return back()->with('success', 'Automatic category image removed from the pool. Existing news posts keep their image.');
    }

    public function destroySelectedAutomaticImages(Request $request, Category $category)
    {
        $this->authorize('update', $category);

        $data = $request->validate([
            'image_ids' => ['required', 'array', 'min:1'],
            'image_ids.*' => ['integer'],
        ]);

        $images = $category->automaticImages()->whereIn('id', $data['image_ids'])->get();
        $images->each(function (CategoryAutomaticImage $image) use ($category) {
            DB::transaction(function () use ($image, $category) {
                $path = $image->path;
                $image->delete();
                StoredFileUsage::trashIfUnused($path, auth()->id(), 'category_automatic_image', $category->id);
            });
        });

        return back()->with('success', 'Selected automatic images removed from this category pool.');
    }

    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);

        $posts = $category->posts()->get(['id', 'featured_image', 'video_file']);
        $paths = $posts
            ->flatMap(fn ($post) => [$post->featured_image, $post->video_file])
            ->merge([$category->image])
            ->merge($category->automaticImages()->pluck('path'))
            ->filter();

        DB::transaction(function () use ($posts, $category) {
            $posts->each->delete();
            $category->delete();
        });

        $paths->each(fn (string $path) => StoredFileUsage::deleteIfUnused($path));

        return to_route('admin.categories.index')
            ->with('success', "Category and {$posts->count()} related news post(s) deleted permanently.");
    }

    private function categoryData(CategoryRequest $request, ?Category $category = null): array
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = 'storage/' . $request->file('image')->store('categories', 'public');
        } elseif (($data['remove_image'] ?? false) && $category) {
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        unset($data['remove_image']);

        return $data;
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
