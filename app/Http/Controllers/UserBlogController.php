<?php

namespace App\Http\Controllers;

use App\BlogCategory;
use App\BlogPost;
use App\Http\Controllers\Concerns\HandlesBlogPosts;
use Illuminate\Http\Request;

/**
 * Blog authoring from the user dashboard (Researchers, Lawyers and Students).
 */
class UserBlogController extends Controller
{
    use HandlesBlogPosts;

    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware(function ($request, $next) {
            abort_unless(auth()->user()->canWriteBlog(), 403, 'Only researchers, lawyers, students and admins can write blog posts.');
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $base = BlogPost::where('user_id', auth()->id());

        $stats = [
            'total'     => (clone $base)->count(),
            'published' => (clone $base)->live()->count(),
            'drafts'    => (clone $base)->where('status', BlogPost::STATUS_DRAFT)->count(),
            'views'     => (int) (clone $base)->sum('views_count'),
        ];

        $query = (clone $base)->with('category');
        $status = $request->get('status', 'all');
        if ($status === 'published') {
            $query->live();
        } elseif ($status === 'scheduled') {
            $query->where('status', BlogPost::STATUS_PUBLISHED)->where('published_at', '>', now());
        } elseif (in_array($status, [BlogPost::STATUS_DRAFT, BlogPost::STATUS_HIDDEN], true)) {
            $query->where('status', $status);
        }
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $posts = $query->latest('updated_at')->paginate(10)->appends($request->query());

        return view('user_dashboard.blog.index', compact('posts', 'stats', 'status'));
    }

    public function create()
    {
        $post = new BlogPost();
        $categories = BlogCategory::active()->ordered()->get();
        return view('user_dashboard.blog.create', compact('post', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateBlogPost($request);
        $post = $this->saveBlogPost($request, new BlogPost(), $data, false);

        return redirect()->route('accounts.blog.index')->with('success', $this->savedMessage($post));
    }

    public function edit($id)
    {
        $post = $this->ownedPost($id);
        $categories = BlogCategory::active()->ordered()->get();
        return view('user_dashboard.blog.edit', compact('post', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $post = $this->ownedPost($id);
        $data = $this->validateBlogPost($request);
        $post = $this->saveBlogPost($request, $post, $data, false);

        return redirect()->route('accounts.blog.index')->with('success', $this->savedMessage($post));
    }

    public function destroy($id)
    {
        $post = $this->ownedPost($id);
        $this->deleteBlogFile($post->cover_image);
        $post->delete();

        return redirect()->route('accounts.blog.index')->with('success', 'Blog post deleted.');
    }

    public function unpublish($id)
    {
        $post = $this->ownedPost($id);
        if (!$post->isHidden()) {
            $post->status = BlogPost::STATUS_DRAFT;
            $post->save();
        }
        return back()->with('success', 'Post moved back to drafts.');
    }

    protected function ownedPost($id): BlogPost
    {
        return BlogPost::where('user_id', auth()->id())->findOrFail($id);
    }

    protected function savedMessage(BlogPost $post): string
    {
        if ($post->isHidden()) {
            return 'Changes saved. This post has been hidden by an administrator and is not publicly visible.';
        }
        if ($post->isScheduled()) {
            return '"' . $post->title . '" is scheduled to publish on ' . $post->published_at->format('M j, Y g:i A') . '.';
        }
        if ($post->isLive()) {
            return '"' . $post->title . '" is now live on the blog' . ($post->show_ads ? ' (ads enabled).' : ' (ad-free).');
        }
        return 'Draft saved.';
    }
}
