<?php

namespace App\Http\Controllers\Admin;

use App\BlogCategory;
use App\BlogPost;
use App\Http\Controllers\Concerns\HandlesBlogPosts;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * Admin blog management: author posts, moderate everyone's posts, feature/hide.
 */
class BlogController extends Controller
{
    use HandlesBlogPosts;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            abort_unless(auth()->user()->isAdmin(), 403, 'Unauthorized access.');
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = BlogPost::with(['author', 'category']);

        $status = $request->get('status', 'all');
        if ($status === 'published') {
            $query->live();
        } elseif ($status === 'scheduled') {
            $query->where('status', BlogPost::STATUS_PUBLISHED)->where('published_at', '>', now());
        } elseif (in_array($status, [BlogPost::STATUS_DRAFT, BlogPost::STATUS_HIDDEN], true)) {
            $query->where('status', $status);
        } elseif ($status === 'featured') {
            $query->where('is_featured', true);
        }

        if ($request->filled('role') && $request->role !== 'all') {
            $role = $request->role;
            $query->whereHas('author', function ($q) use ($role) {
                if ($role === 'admin') {
                    $q->where('role_id', 1)->orWhere('user_type', 'admin');
                } else {
                    $q->where('user_type', $role);
                }
            });
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('blog_category_id', $request->category);
        }

        if ($request->filled('ads') && $request->ads !== 'all') {
            $query->where('show_ads', $request->ads === '1');
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $posts = $query->latest('updated_at')->paginate(15)->appends($request->query());

        $stats = [
            'total'     => BlogPost::count(),
            'published' => BlogPost::live()->count(),
            'drafts'    => BlogPost::where('status', BlogPost::STATUS_DRAFT)->count(),
            'hidden'    => BlogPost::where('status', BlogPost::STATUS_HIDDEN)->count(),
            'with_ads'  => BlogPost::live()->where('show_ads', true)->count(),
            'views'     => (int) BlogPost::sum('views_count'),
        ];

        $categories = BlogCategory::ordered()->get();

        return view('admin.blog.index', compact('posts', 'stats', 'categories', 'status'));
    }

    public function create()
    {
        $post = new BlogPost();
        $categories = BlogCategory::active()->ordered()->get();
        return view('admin.blog.create', compact('post', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateBlogPost($request);
        $post = $this->saveBlogPost($request, new BlogPost(), $data, true);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post "' . $post->title . '" saved (' . $post->status_label . ').');
    }

    public function edit($id)
    {
        $post = BlogPost::with('author')->findOrFail($id);
        $categories = BlogCategory::ordered()->get();
        return view('admin.blog.edit', compact('post', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $post = BlogPost::findOrFail($id);
        $data = $this->validateBlogPost($request);
        $post = $this->saveBlogPost($request, $post, $data, true);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post "' . $post->title . '" updated (' . $post->status_label . ').');
    }

    public function destroy($id)
    {
        $post = BlogPost::findOrFail($id);
        $this->deleteBlogFile($post->cover_image);
        $post->delete();

        return back()->with('success', 'Blog post deleted.');
    }

    public function toggleFeatured($id)
    {
        $post = BlogPost::findOrFail($id);
        $post->is_featured = !$post->is_featured;
        $post->save();

        return back()->with('success', $post->is_featured ? 'Post featured on the blog homepage.' : 'Post removed from featured.');
    }

    /**
     * Hide a post from the public (moderation) or restore it to published.
     */
    public function toggleVisibility($id)
    {
        $post = BlogPost::findOrFail($id);
        if ($post->isHidden()) {
            $post->status = BlogPost::STATUS_PUBLISHED;
            $post->published_at = $post->published_at ?: now();
            $message = 'Post restored and visible on the blog.';
        } else {
            $post->status = BlogPost::STATUS_HIDDEN;
            $message = 'Post hidden from the public blog.';
        }
        $post->save();

        return back()->with('success', $message);
    }
}
