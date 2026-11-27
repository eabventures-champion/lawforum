<?php

namespace App\Http\Controllers;

use App\LibraryPdf;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Display user library interface.
     */
    public function index(Request $request)
    {
        $query = LibraryPdf::published();

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('filter')) {
            if ($request->filter === 'downloadable') {
                $query->where('is_downloadable', true);
            } elseif ($request->filter === 'viewonly') {
                $query->where('is_downloadable', false);
            }
        }

        $pdfs = $query->latest()->paginate(12)->appends($request->all());

        // Categories for filter pills
        $categories = LibraryPdf::published()->distinct()->pluck('category')->filter()->values();

        $totalAvailable = LibraryPdf::published()->count();
        $totalDownloadable = LibraryPdf::published()->where('is_downloadable', true)->count();

        return view('user_dashboard.library', compact(
            'pdfs',
            'categories',
            'totalAvailable',
            'totalDownloadable'
        ));
    }

    /**
     * Stream PDF inline for in-dashboard reading.
     */
    public function viewPdf($id)
    {
        $pdf = LibraryPdf::published()->findOrFail($id);
        $fullPath = storage_path('app/public/' . $pdf->file_path);

        if (!file_exists($fullPath)) {
            abort(404, 'PDF file could not be found.');
        }

        // Increment views count safely
        $pdf->increment('views_count');

        return response()->file($fullPath, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $pdf->file_name . '"',
            'Cache-Control'       => 'private, max-age=3600',
        ]);
    }

    /**
     * Download PDF file (strictly guarded by admin is_downloadable flag).
     */
    public function downloadPdf($id)
    {
        $pdf = LibraryPdf::published()->findOrFail($id);

        if (!$pdf->is_downloadable) {
            abort(403, 'Downloads for this document have been restricted by the administrator. You can read it online directly in your dashboard.');
        }

        $fullPath = storage_path('app/public/' . $pdf->file_path);

        if (!file_exists($fullPath)) {
            abort(404, 'PDF file could not be found.');
        }

        // Increment downloads count safely
        $pdf->increment('downloads_count');

        return response()->download($fullPath, $pdf->file_name);
    }
}
