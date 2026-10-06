<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\JobCategoryCard;
use Illuminate\Http\Request;

class JobCategoryCardController extends Controller
{
    /**
     * Display a listing of the job category cards.
     */
    public function index()
    {
        $cards = JobCategoryCard::orderBy('sort_order', 'asc')->get();
        return view('admin.job_category_cards.index', compact('cards'));
    }

    /**
     * Show the form for creating a new job category card.
     */
    public function create()
    {
        $nextOrder = (JobCategoryCard::max('sort_order') ?? 0) + 1;
        return view('admin.job_category_cards.create', compact('nextOrder'));
    }

    /**
     * Store a newly created job category card in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'icon'        => 'required|string|max:255',
            'color'       => 'nullable|string|max:50',
            'bg_color'    => 'nullable|string|max:100',
            'link_url'    => 'nullable|string|max:255',
            'sort_order'  => 'required|integer',
        ]);

        $color = $request->color ?: '#f59e0b';
        $bgColor = $request->bg_color ?: 'rgba(245, 158, 11, 0.15)';

        JobCategoryCard::create([
            'title'       => $request->title,
            'description' => $request->description,
            'icon'        => $request->icon,
            'color'       => $color,
            'bg_color'    => $bgColor,
            'link_url'    => $request->link_url,
            'sort_order'  => (int)$request->sort_order,
            'is_active'   => $request->has('is_active'),
        ]);

        return redirect()->route('admin.job-category-cards.index')
            ->with('success', 'Job category card created successfully.');
    }

    /**
     * Show the form for editing the specified card.
     */
    public function edit($id)
    {
        $card = JobCategoryCard::findOrFail($id);
        return view('admin.job_category_cards.edit', compact('card'));
    }

    /**
     * Update the specified card in storage.
     */
    public function update(Request $request, $id)
    {
        $card = JobCategoryCard::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'icon'        => 'required|string|max:255',
            'color'       => 'nullable|string|max:50',
            'bg_color'    => 'nullable|string|max:100',
            'link_url'    => 'nullable|string|max:255',
            'sort_order'  => 'required|integer',
        ]);

        $color = $request->color ?: '#f59e0b';
        $bgColor = $request->bg_color ?: 'rgba(245, 158, 11, 0.15)';

        $card->update([
            'title'       => $request->title,
            'description' => $request->description,
            'icon'        => $request->icon,
            'color'       => $color,
            'bg_color'    => $bgColor,
            'link_url'    => $request->link_url,
            'sort_order'  => (int)$request->sort_order,
            'is_active'   => $request->has('is_active'),
        ]);

        return redirect()->route('admin.job-category-cards.index')
            ->with('success', 'Job category card updated successfully.');
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus(Request $request, $id)
    {
        $card = JobCategoryCard::findOrFail($id);
        $card->is_active = !$card->is_active;
        $card->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success'   => true,
                'is_active' => $card->is_active,
                'message'   => 'Card status updated.',
            ]);
        }

        return redirect()->route('admin.job-category-cards.index')
            ->with('success', "Card '{$card->title}' status updated.");
    }

    /**
     * Remove the specified card from storage.
     */
    public function destroy($id)
    {
        $card = JobCategoryCard::findOrFail($id);
        $title = $card->title;
        $card->delete();

        return redirect()->route('admin.job-category-cards.index')
            ->with('success', "Card '{$title}' deleted successfully.");
    }
}
