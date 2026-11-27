<?php

namespace App\Http\Controllers\Admin;

use App\BlogCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BlogCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            abort_unless(auth()->user()->isAdmin(), 403, 'Unauthorized access.');
            return $next($request);
        });
    }

    public function index()
    {
        $categories = BlogCategory::ordered()->withCount('posts')->get();
        return view('admin.blog.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = BlogCategory::uniqueSlug($data['name']);
        $data['is_active'] = true;
        $data['sort_order'] = $data['sort_order'] ?? ((int) BlogCategory::max('sort_order') + 1);
        BlogCategory::create($data);

        return back()->with('success', 'Category "' . $data['name'] . '" created.');
    }

    public function update(Request $request, $id)
    {
        $category = BlogCategory::findOrFail($id);
        $data = $this->validated($request);
        if ($data['name'] !== $category->name) {
            $data['slug'] = BlogCategory::uniqueSlug($data['name'], $category->id);
        }
        $category->update($data);

        return back()->with('success', 'Category updated.');
    }

    public function toggle($id)
    {
        $category = BlogCategory::findOrFail($id);
        $category->is_active = !$category->is_active;
        $category->save();

        return back()->with('success', 'Category ' . ($category->is_active ? 'activated' : 'hidden') . '.');
    }

    public function destroy($id)
    {
        $category = BlogCategory::findOrFail($id);
        // Posts keep existing but become uncategorised
        $category->posts()->update(['blog_category_id' => null]);
        $category->delete();

        return back()->with('success', 'Category deleted. Its posts are now uncategorised.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'color'       => ['nullable', 'regex:/^#[0-9a-fA-F]{3,8}$/'],
            'icon'        => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9\- ]+$/'],
            'sort_order'  => 'nullable|integer|min:0|max:9999',
        ]);
    }
}
