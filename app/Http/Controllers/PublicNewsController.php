<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\BreakingNews;
use App\Models\Category;
use App\Models\EPaper;
use App\Models\HomepageSection;
use App\Models\Post;
use App\Models\PostView;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;

class PublicNewsController extends Controller
{
    private function shared(): array
    {
        return [
            'menuCategories' => Cache::remember('cms.menu', 600, fn () => Category::active()
                ->where('show_in_menu', true)
                ->whereNull('parent_id')
                ->with(['children' => fn ($query) => $query->active()
                    ->where('show_in_menu', true)
                    ->orderBy('menu_order')
                    ->orderBy('id')
                    ->select(['id', 'parent_id', 'name_bn', 'slug', 'menu_order'])])
                ->orderBy('menu_order')
                ->orderBy('id')
                ->get(['id', 'name_bn', 'slug', 'menu_order'])),
            'breakingNews' => Cache::remember('cms.ticker', 300, fn () => BreakingNews::active()->orderBy('display_order')->get(['title', 'url'])),
            'headerAdvertisement' => Cache::remember('cms.ads', 300, fn () => Advertisement::activeNow()->where('placement', 'top_header')->first()),
            'belowMenuAdvertisement' => Advertisement::activeNow()->where('placement', 'below_menu')->first(),
        ];
    }

    private function postQuery()
    {
        return Post::published()->with(['category:id,name_bn,slug,image', 'author:id,name']);
    }

    private function resolvedHomepageSections()
    {
        $sections = HomepageSection::active()->with(['sources.category:id,name_bn,slug,image', 'sources.manualPosts.category:id,name_bn,slug,image', 'sources.manualPosts.author:id,name'])->orderBy('display_order')->get();
        $sources = $sections->flatMap->sources;
        $categoryIds = $sources->where('source_type', 'latest_category')->pluck('category_id')->filter()->unique();
        $categoryGroups = Category::active()
            ->whereIn('id', $categoryIds)
            ->with(['children' => fn ($query) => $query->active()->select(['id', 'parent_id'])])
            ->get(['id'])
            ->mapWithKeys(fn ($category) => [$category->id => collect([$category->id])->merge($category->children->pluck('id'))]);
        $categoryPosts = $this->postQuery()
            ->whereIn('category_id', $categoryGroups->flatten()->unique())
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->get()
            ->groupBy('category_id');
        $latestLimit = max(1, (int) ($sources->where('source_type', 'latest_news')->max('post_limit') ?? 1));
        $popularLimit = max(1, (int) ($sources->where('source_type', 'popular_news')->max('post_limit') ?? 1));
        $latest = $this->postQuery()->orderByDesc('is_featured')->latest('published_at')->take($latestLimit)->get();
        $popular = $this->postQuery()->orderByDesc('views')->latest('published_at')->take($popularLimit)->get();
        $epaper = $sources->contains('source_type', 'epaper') ? EPaper::active()->latest('publication_date')->first() : null;
        $adPlacements = $sections->filter(fn ($section) => $section->sources->contains('source_type', 'advertisement'))->map(fn ($section) => $section->settings['placement'] ?? 'homepage_middle')->unique();
        $advertisements = Advertisement::activeNow()->whereIn('placement', $adPlacements)->get()->keyBy('placement');

        return $sections->map(function ($section) use ($categoryGroups, $categoryPosts, $latest, $popular, $epaper, $advertisements) {
            foreach ($section->sources as $source) {
                $source->setAttribute('posts', match ($source->source_type) {
                    'latest_category' => ($categoryGroups->get($source->category_id, collect())
                        ->flatMap(fn ($categoryId) => $categoryPosts->get($categoryId, collect()))
                        ->sort(fn ($left, $right) => [(int) $right->is_featured, $right->published_at?->timestamp ?? 0] <=> [(int) $left->is_featured, $left->published_at?->timestamp ?? 0])
                        ->take($source->post_limit)
                        ->values()),
                    'latest_news' => $latest->take($source->post_limit)->values(),
                    'popular_news' => $popular->take($source->post_limit)->values(),
                    'manual_posts' => $source->manualPosts,
                    default => collect(),
                });
                if ($source->source_type === 'epaper') $source->setAttribute('epaper', $epaper);
                if ($source->source_type === 'advertisement') $source->setAttribute('advertisement', $advertisements->get($section->settings['placement'] ?? 'homepage_middle'));
            }
            return $section;
        });
    }

    public function home()
    {
        $sections = $this->resolvedHomepageSections();

        return Inertia::render('Home', array_merge($this->shared(), [
            'seo' => $this->seo(Setting::valueFor('default_seo_title', 'বাংলা নিউজ | সর্বশেষ সংবাদ'), Setting::valueFor('default_seo_description', 'দেশ ও বিশ্বের সর্বশেষ বাংলা সংবাদ, বিশ্লেষণ ও তথ্য।')),
            'sections' => $sections,
        ]));
    }

    public function category(string $slug)
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();
        return Inertia::render('Category', array_merge($this->shared(), [
            'seo' => $this->seo($this->pageTitle($category->name_bn.' সংবাদ'), $category->name_bn.' বিভাগের সর্বশেষ সংবাদ।'),
            'category' => $category,
            'posts' => $this->postQuery()
                ->whereIn('category_id', collect([$category->id])->merge($category->children()->active()->pluck('id')))
                ->latest('published_at')
                ->paginate(12)
                ->withQueryString(),
        ]));
    }

    public function details(string $slug)
    {
        $post = $this->postQuery()->where('slug', $slug)->firstOrFail();
        $post->increment('views');
        PostView::create(['post_id' => $post->id, 'viewed_at' => now()]);
        $post->views++;

        $seo = $this->seo(
            $post->meta_title ?: $post->title,
            $post->meta_description ?: ($post->short_description ?: $post->title),
            $post->featured_image ?: $post->category?->image,
            'article'
        );
        $seo['article'] = [
            'published_time' => $post->published_at?->toIso8601String(),
            'modified_time' => $post->updated_at?->toIso8601String(),
            'section' => $post->category?->name_bn,
            'author' => $post->byline ?: $post->author?->name,
        ];
        $seo['json_ld'] = $this->newsArticleJsonLd($post, $seo);

        return Inertia::render('NewsDetails', array_merge($this->shared(), [
            'seo' => $seo,
            'post' => $post,
            'relatedPosts' => $this->postQuery()->where('category_id', $post->category_id)->whereKeyNot($post->id)->latest('published_at')->take(4)->get(),
            'latestPosts' => $this->postQuery()->whereKeyNot($post->id)->latest('published_at')->take(6)->get(),
        ]));
    }

    public function latest()
    {
        return Inertia::render('LatestNews', array_merge($this->shared(), [
            'seo' => $this->seo($this->pageTitle('সর্বশেষ সংবাদ'), $this->siteName().'–এর সর্বশেষ প্রকাশিত সংবাদ।'),
            'posts' => $this->postQuery()->latest('published_at')->paginate(15)->withQueryString(),
        ]));
    }

    public function popular()
    {
        return Inertia::render('PopularNews', array_merge($this->shared(), [
            'seo' => $this->seo($this->pageTitle('জনপ্রিয় সংবাদ'), $this->siteName().'–এর সর্বাধিক পঠিত সংবাদ।'),
            'posts' => $this->postQuery()->orderByDesc('views')->latest('published_at')->paginate(15)->withQueryString(),
        ]));
    }

    public function search(Request $request)
    {
        $term = $request->string('q')->trim()->value();
        $query = $this->postQuery();
        if ($term) {
            $query->where(fn ($q) => $q->where('title', 'like', "%{$term}%")->orWhere('short_description', 'like', "%{$term}%"));
        }
        return Inertia::render('Search', array_merge($this->shared(), [
            'seo' => array_merge($this->seo(
                $this->pageTitle($term ? '“'.$term.'” অনুসন্ধান' : 'সংবাদ খুঁজুন'),
                $term ? '“'.$term.'” সম্পর্কিত প্রকাশিত সংবাদ খুঁজুন।' : $this->siteName().'–এর প্রকাশিত সংবাদ খুঁজুন।'
            ), ['robots' => 'noindex,follow']),
            'posts' => $query->latest('published_at')->paginate(15)->withQueryString(),
            'searchTerm' => $term,
        ]));
    }

    public function epaper()
    {
        return Inertia::render('Epaper', array_merge($this->shared(), [
            'seo' => $this->seo($this->pageTitle('ই-পেপার'), $this->siteName().'–এর সর্বশেষ ই-পেপার পড়ুন।'),
            'epapers' => EPaper::active()->latest('publication_date')->paginate(12),
        ]));
    }

    public function sitemap()
    {
        $urls = Post::published()->get(['slug', 'updated_at'])->map(fn ($post) => ['loc' => url('/news/'.$post->slug), 'lastmod' => $post->updated_at->toDateString()])
            ->merge(Category::active()->get(['slug', 'updated_at'])->map(fn ($category) => ['loc' => url('/category/'.$category->slug), 'lastmod' => $category->updated_at->toDateString()]))
            ->prepend(['loc' => url('/contact'), 'lastmod' => null])
            ->prepend(['loc' => url('/about'), 'lastmod' => null])
            ->prepend(['loc' => url('/popular-news'), 'lastmod' => null])
            ->prepend(['loc' => url('/latest-news'), 'lastmod' => null]);
        return response()->view('sitemap', ['urls' => $urls], 200, ['Content-Type' => 'application/xml']);
    }

    private function seo(string $title, string $description, ?string $image = null, string $type = 'website'): array
    {
        $description = str(strip_tags($description))->squish()->limit(160)->toString();

        return [
            'title' => $title,
            'description' => $description,
            'image' => $this->absoluteUrl($image ?: Setting::valueFor('default_placeholder_image', 'images/nbc-news24-logo.png')),
            'image_alt' => $title,
            'type' => $type,
            'canonical' => url()->current(),
            'site_name' => $this->siteName(),
            'locale' => 'bn_BD',
            'robots' => 'index,follow,max-image-preview:large',
        ];
    }

    public function about()
    {
        return Inertia::render('About', array_merge($this->shared(), [
            'seo' => $this->seo($this->pageTitle('আমাদের সম্পর্কে'), $this->siteName().' সম্পর্কে জানুন।'),
        ]));
    }

    public function contact()
    {
        return Inertia::render('Contact', array_merge($this->shared(), [
            'seo' => $this->seo($this->pageTitle('যোগাযোগ'), $this->siteName().'–এর সঙ্গে যোগাযোগ করুন।'),
        ]));
    }

    private function siteName(): string
    {
        return Setting::valueFor('site_name', 'Daily Purbodesh') ?: 'Daily Purbodesh';
    }

    private function pageTitle(string $title): string
    {
        return $title.' | '.$this->siteName();
    }

    private function absoluteUrl(?string $path): string
    {
        if (! $path) {
            return url('/images/nbc-news24-logo.png');
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        return url('/'.ltrim($path, '/'));
    }

    private function newsArticleJsonLd(Post $post, array $seo): array
    {
        $logo = $this->absoluteUrl(Setting::valueFor('logo', 'images/nbc-news24-logo.png'));

        return [
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $seo['canonical']],
            'headline' => $post->title,
            'description' => $seo['description'],
            'image' => [$seo['image']],
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'articleSection' => $post->category?->name_bn,
            'author' => ['@type' => 'Person', 'name' => $post->byline ?: $post->author?->name],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $this->siteName(),
                'logo' => ['@type' => 'ImageObject', 'url' => $logo],
            ],
        ];
    }
}
