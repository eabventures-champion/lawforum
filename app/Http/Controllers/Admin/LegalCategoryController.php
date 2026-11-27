<?php

namespace App\Http\Controllers\Admin;

use App\CategoryDocumentMapping;
use App\Http\Controllers\Controller;
use App\LegalCategory;
use App\LibraryPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LegalCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    /**
     * Display list of categories.
     */
    public function index()
    {
        $categories = LegalCategory::ordered()->get();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show form to create a new category.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store new category.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'icon'        => 'nullable|string|max:100',
            'color'       => 'nullable|string|max:50',
            'badge_text'  => 'nullable|string|max:100',
            'sources'     => 'nullable|array',
            'order'       => 'nullable|integer',
        ]);

        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $count = 1;
        while (LegalCategory::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        LegalCategory::create([
            'name'        => trim($request->name),
            'slug'        => $slug,
            'description' => trim($request->description),
            'icon'        => $request->icon ?: 'fa-scale-balanced',
            'color'       => $request->color ?: '#3b82f6',
            'badge_text'  => $request->badge_text,
            'sources'     => $request->sources ?: [],
            'order'       => $request->order ?: 0,
            'is_active'   => $request->has('is_active'),
        ]);

        return redirect()->route('admin.legal-categories.index')
            ->with('success', 'Legal Category "' . $request->name . '" created successfully.');
    }

    /**
     * Show form to edit category.
     */
    public function edit($id)
    {
        $category = LegalCategory::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update category.
     */
    public function update(Request $request, $id)
    {
        $category = LegalCategory::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'required|string|max:255|unique:legal_categories,slug,' . $id,
            'description' => 'required|string',
            'icon'        => 'nullable|string|max:100',
            'color'       => 'nullable|string|max:50',
            'badge_text'  => 'nullable|string|max:100',
            'sources'     => 'nullable|array',
            'order'       => 'nullable|integer',
        ]);

        $category->update([
            'name'        => trim($request->name),
            'slug'        => Str::slug($request->slug ?: $request->name),
            'description' => trim($request->description),
            'icon'        => $request->icon ?: 'fa-scale-balanced',
            'color'       => $request->color ?: '#3b82f6',
            'badge_text'  => $request->badge_text,
            'sources'     => $request->sources ?: [],
            'order'       => (int) $request->order,
            'is_active'   => $request->has('is_active'),
        ]);

        return redirect()->route('admin.legal-categories.index')
            ->with('success', 'Category "' . $category->name . '" updated successfully.');
    }

    /**
     * Delete category.
     */
    public function destroy($id)
    {
        $category = LegalCategory::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.legal-categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    /**
     * Quick status toggle.
     */
    public function toggleStatus($id)
    {
        $category = LegalCategory::findOrFail($id);
        $category->is_active = !$category->is_active;
        $category->save();

        return back()->with('success', 'Status for "' . $category->name . '" updated.');
    }

    /**
     * Manage mapped documents under this category.
     */
    public function manageDocuments($id)
    {
        $category = LegalCategory::with('documentMappings')->findOrFail($id);
        $libraryPdfs = LibraryPdf::where('is_published', true)->get();

        return view('admin.categories.documents', compact('category', 'libraryPdfs'));
    }

    /**
     * Attach a document/link to category.
     */
    public function storeDocumentMapping(Request $request, $id)
    {
        $category = LegalCategory::findOrFail($id);

        $request->validate([
            'title'           => 'required|string|max:255',
            'url'             => 'required|string|max:1000',
            'document_type'   => 'required|string|max:100',
            'citation'        => 'nullable|string|max:255',
            'year'            => 'nullable|string|max:10',
            'description'     => 'nullable|string|max:1000',
            'is_downloadable' => 'nullable|boolean',
        ]);

        CategoryDocumentMapping::create([
            'category_id'     => $category->id,
            'title'           => trim($request->title),
            'url'             => trim($request->url),
            'document_type'   => $request->document_type,
            'citation'        => $request->citation,
            'year'            => $request->year,
            'description'     => $request->description,
            'is_downloadable' => $request->has('is_downloadable'),
        ]);

        return back()->with('success', 'Document linked to "' . $category->name . '" successfully.');
    }

    /**
     * Remove a mapped document from category.
     */
    public function destroyDocumentMapping($id, $mappingId)
    {
        $mapping = CategoryDocumentMapping::where('category_id', $id)->findOrFail($mappingId);
        $mapping->delete();

        return back()->with('success', 'Document removed from category.');
    }
}
