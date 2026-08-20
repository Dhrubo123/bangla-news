<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\HomepageSectionRequest;
use App\Models\Category;
use App\Models\HomepageSection;
use App\Models\Post;
use App\Support\CmsCache;
use Illuminate\Support\Str;
use Inertia\Inertia;

class HomepageSectionController extends Controller
{
    private function allow(): void { $this->authorize('manage', HomepageSection::class); }
    private function routeName(string $name): string { return request()->routeIs('admin.homepage-sections.*') ? "admin.homepage-sections.{$name}" : "admin.sections.{$name}"; }

    public function index()
    {
        $this->allow();
        return Inertia::render('Admin/Sections/Index', ['sections' => HomepageSection::with(['sources.category'])->orderBy('display_order')->get()]);
    }

    public function create()
    {
        $this->allow();
        return Inertia::render('Admin/Sections/Form', $this->formData());
    }

    public function store(HomepageSectionRequest $request)
    {
        $this->allow();
        $section = HomepageSection::create($this->sectionData($request));
        $this->syncSources($section, $request->validated('sources'));
        CmsCache::clear();
        return to_route($this->routeName('index'))->with('success', 'Homepage section created.');
    }

    public function edit(HomepageSection $section)
    {
        $this->allow();
        return Inertia::render('Admin/Sections/Form', $this->formData($section->load('sources.manualPosts')));
    }

    public function update(HomepageSectionRequest $request, HomepageSection $section)
    {
        $this->allow();
        $section->update($this->sectionData($request, $section));
        $this->syncSources($section, $request->validated('sources'));
        CmsCache::clear();
        return to_route($this->routeName('index'))->with('success', 'Homepage section updated.');
    }

    public function destroy(HomepageSection $section)
    {
        $this->allow(); $section->delete(); CmsCache::clear(); return back()->with('success', 'Homepage section deleted.');
    }

    public function move(HomepageSection $section, string $direction)
    {
        $this->allow();
        $near = HomepageSection::where('display_order', $direction === 'up' ? '<' : '>')->orderBy('display_order', $direction === 'up' ? 'desc' : 'asc')->first();
        if ($near) { [$section->display_order, $near->display_order] = [$near->display_order, $section->display_order]; $section->save(); $near->save(); }
        CmsCache::clear(); return back();
    }

    public function toggle(HomepageSection $section)
    {
        $this->allow(); $section->update(['is_active' => ! $section->is_active]); CmsCache::clear(); return back();
    }

    public function preview(HomepageSection $section)
    {
        $this->allow();
        return Inertia::render('Admin/Sections/Preview', ['section' => $this->hydrate($section)]);
    }

    private function formData(?HomepageSection $section = null): array
    {
        return ['section' => $section, 'categories' => Category::active()->orderBy('menu_order')->get(['id', 'name_bn']), 'posts' => Post::published()->with('category:id,name_bn')->latest('published_at')->take(100)->get(['id', 'category_id', 'title', 'published_at'])];
    }

    private function sectionData(HomepageSectionRequest $request, ?HomepageSection $section = null): array
    {
        $data = $request->safe()->only(['title_bn', 'template_key', 'display_order', 'heading_color', 'background_color', 'settings']);
        $data['is_active'] = $request->boolean('is_active');
        $data['key'] = $section?->key ?: (Str::slug($data['title_bn']) ?: 'section-'.Str::lower(Str::random(8)));
        $data['category_id'] = null; $data['layout_variant'] = 'featured_left_list_right'; $data['post_limit'] = 5;
        return $data;
    }

    private function syncSources(HomepageSection $section, array $sources): void
    {
        $section->sources()->delete();
        foreach ($sources as $index => $data) {
            $ids = $data['post_ids'] ?? []; unset($data['post_ids']);
            $source = $section->sources()->create($data);
            if ($source->source_type === 'manual_posts' || $source->selection_mode === 'manual') {
                foreach ($ids as $position => $postId) $source->sectionPosts()->create(['post_id' => $postId, 'display_order' => $position + 1]);
            }
        }
    }

    private function hydrate(HomepageSection $section): HomepageSection
    {
        $section->load(['sources.category', 'sources.manualPosts.category', 'sources.manualPosts.author']);
        $categoryIds = $section->sources->where('source_type', 'latest_category')->pluck('category_id')->filter();
        $byCategory = Post::published()->with(['category:id,name_bn,slug', 'author:id,name'])->whereIn('category_id', $categoryIds)->orderByDesc('is_featured')->orderByDesc('published_at')->get()->groupBy('category_id');
        foreach ($section->sources as $source) {
            $source->setAttribute('posts', match ($source->source_type) {
                'latest_category' => ($byCategory[$source->category_id] ?? collect())->take($source->post_limit)->values(),
                'latest_news' => Post::published()->with(['category:id,name_bn,slug', 'author:id,name'])->orderByDesc('is_featured')->latest('published_at')->take($source->post_limit)->get(),
                'popular_news' => Post::published()->with(['category:id,name_bn,slug', 'author:id,name'])->orderByDesc('views')->latest('published_at')->take($source->post_limit)->get(),
                'manual_posts' => $source->manualPosts,
                default => collect(),
            });
        }
        return $section;
    }
}
