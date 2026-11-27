<?php

namespace App\Http\Controllers;

use App\BlogCategory;
use App\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Public blog listing with search, category, tag and author filters.
     */
    public function index(Request $request)
    {
        $query = BlogPost::live()->with(['author', 'category']);

        $activeCategory = null;
        if ($request->filled('category')) {
            $activeCategory = BlogCategory::where('slug', $request->category)->first();
            if ($activeCategory) {
                $query->where('blog_category_id', $activeCategory->id);
            }
        }

        if ($request->filled('tag')) {
            $query->where('tags', 'like', '%' . str_replace(['%', '_'], ['\%', '\_'], $request->tag) . '%');
        }

        $activeAuthor = null;
        if ($request->filled('author')) {
            $activeAuthor = \App\User::find($request->author);
            $query->where('user_id', (int) $request->author);
        }

        if ($request->filled('q')) {
            $query->search($request->q);
        }

        $isFiltered = $request->hasAny(['category', 'tag', 'author', 'q']) && ($activeCategory || $request->filled('tag') || $request->filled('author') || $request->filled('q'));

        $featured = collect();
        if (!$isFiltered && !$request->filled('page')) {
            $featured = BlogPost::live()->with(['author', 'category'])
                ->where('is_featured', true)
                ->latest('published_at')
                ->take(3)
                ->get();
        }

        $sort = $request->get('sort', 'latest');
        if ($sort === 'popular') {
            $query->orderByDesc('views_count');
        } else {
            $query->orderByDesc('published_at');
        }

        $posts = $query->paginate(9)->appends($request->query());

        if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'html' => view('blog._posts_list', compact('posts'))->render(),
                'active_category' => $activeCategory ? $activeCategory->slug : '',
                'total' => $posts->total(),
            ]);
        }

        $categories = BlogCategory::active()->ordered()
            ->withCount(['posts as live_posts_count' => fn ($q) => $q->live()])
            ->get();

        $popular = BlogPost::live()->orderByDesc('views_count')->take(5)->get(['id', 'title', 'slug', 'views_count', 'published_at']);

        $canWrite = auth()->check() && auth()->user()->canWriteBlog();

        return view('blog.index', compact(
            'posts', 'featured', 'categories', 'popular', 'activeCategory', 'activeAuthor', 'isFiltered', 'sort', 'canWrite'
        ));
    }

    /**
     * Show a single post. Authors/admins may preview unpublished posts.
     */
    public function show(Request $request, $slug)
    {
        $post = BlogPost::with(['author', 'category'])->where('slug', $slug)->firstOrFail();

        $isPreview = false;
        if (!$post->isLive()) {
            abort_unless($post->canBeManagedBy(auth()->user()), 404);
            $isPreview = true;
        }

        // Count a view once per session per post (and not for author previews)
        if (!$isPreview) {
            $key = 'blog_viewed_' . $post->id;
            if (!$request->session()->has($key)) {
                $request->session()->put($key, true);
                BlogPost::where('id', $post->id)->increment('views_count');
                $post->views_count++;
            }
        }

        $related = BlogPost::live()->with(['author', 'category'])
            ->where('id', '!=', $post->id)
            ->when($post->blog_category_id, fn ($q) => $q->where('blog_category_id', $post->blog_category_id))
            ->latest('published_at')
            ->take(4)
            ->get();

        if ($related->count() < 4) {
            $needed = 4 - $related->count();
            $excludeIds = $related->pluck('id')->push($post->id)->all();
            $fallback = BlogPost::live()->with(['author', 'category'])
                ->whereNotIn('id', $excludeIds)
                ->latest('published_at')
                ->take($needed)
                ->get();
            $related = $related->concat($fallback);
        }

        $recentPosts = BlogPost::live()->with(['author', 'category'])
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(5)
            ->get();

        $categories = BlogCategory::active()->ordered()
            ->withCount(['posts as live_posts_count' => fn ($q) => $q->live()])
            ->get();

        $popularTags = BlogPost::live()
            ->whereNotNull('tags')
            ->get(['tags'])
            ->flatMap(fn ($p) => $p->tag_list ?? [])
            ->filter()
            ->countBy()
            ->sortDesc()
            ->take(8)
            ->keys();

        $moreFromAuthor = BlogPost::live()
            ->where('user_id', $post->user_id)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(4)
            ->get(['id', 'title', 'slug', 'published_at', 'reading_time']);

        $canManage = $post->canBeManagedBy(auth()->user());
        $editUrl = null;
        if ($canManage) {
            $editUrl = auth()->user()->isAdmin()
                ? route('admin.blog.edit', $post->id)
                : route('accounts.blog.edit', $post->id);
        }

        return view('blog.show', compact(
            'post', 'related', 'recentPosts', 'categories', 'popularTags', 'moreFromAuthor', 'isPreview', 'canManage', 'editUrl'
        ));
    }
}
