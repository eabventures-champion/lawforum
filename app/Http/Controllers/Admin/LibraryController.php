<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\LibraryPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LibraryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    /**
     * Display a listing of library PDFs for admin.
     */
    public function index(Request $request)
    {
        $query = LibraryPdf::query();

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('downloadable') && $request->downloadable !== 'all') {
            $query->where('is_downloadable', $request->downloadable === '1');
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('is_published', $request->status === '1');
        }

        $pdfs = $query->latest()->paginate(15)->appends($request->all());

        // Categories for filter
        $categories = LibraryPdf::distinct()->pluck('category')->filter()->values();

        // Statistics
        $totalPdfs = LibraryPdf::count();
        $downloadableCount = LibraryPdf::where('is_downloadable', true)->count();
        $totalViews = LibraryPdf::sum('views_count');
        $totalDownloads = LibraryPdf::sum('downloads_count');

        return view('admin.library.index', compact(
            'pdfs',
            'categories',
            'totalPdfs',
            'downloadableCount',
            'totalViews',
            'totalDownloads'
        ));
    }

    /**
     * Show form to upload a new PDF.
     */
    public function create()
    {
        $existingCategories = LibraryPdf::distinct()->pluck('category')->filter()->values();
        return view('admin.library.create', compact('existingCategories'));
    }

    /**
     * Store newly uploaded PDF.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'           => 'required|string|max:255',
            'category'        => 'required|string|max:100',
            'custom_category' => 'nullable|string|max:100',
            'description'     => 'nullable|string|max:1000',
            'pdf_file'        => 'required|file|mimes:pdf|max:102400', // up to 100MB
            'is_downloadable' => 'nullable|boolean',
            'is_published'    => 'nullable|boolean',
        ]);

        $file = $request->file('pdf_file');
        $originalName = $file->getClientOriginalName();
        $fileSize = $file->getSize();

        // Store file securely in storage/app/public/library_pdfs
        $path = $file->store('library_pdfs', 'public');

        $category = $request->filled('custom_category') 
            ? trim($request->custom_category) 
            : trim($request->category);

        LibraryPdf::create([
            'title'           => trim($request->title),
            'category'        => $category,
            'description'     => $request->description,
            'file_path'       => $path,
            'file_name'       => $originalName,
            'file_size'       => $fileSize,
            'is_downloadable' => $request->has('is_downloadable'),
            'is_published'    => $request->has('is_published'),
            'uploaded_by'     => auth()->id(),
        ]);

        return redirect()->route('admin.library.index')
            ->with('success', 'PDF document "' . $request->title . '" uploaded to Library successfully.');
    }

    /**
     * Show form to edit an existing PDF metadata.
     */
    public function edit($id)
    {
        $pdf = LibraryPdf::findOrFail($id);
        $existingCategories = LibraryPdf::distinct()->pluck('category')->filter()->values();

        return view('admin.library.edit', compact('pdf', 'existingCategories'));
    }

    /**
     * Update existing PDF.
     */
    public function update(Request $request, $id)
    {
        $pdf = LibraryPdf::findOrFail($id);

        $request->validate([
            'title'           => 'required|string|max:255',
            'category'        => 'required|string|max:100',
            'custom_category' => 'nullable|string|max:100',
            'description'     => 'nullable|string|max:1000',
            'pdf_file'        => 'nullable|file|mimes:pdf|max:102400',
            'is_downloadable' => 'nullable|boolean',
            'is_published'    => 'nullable|boolean',
        ]);

        $category = $request->filled('custom_category') 
            ? trim($request->custom_category) 
            : trim($request->category);

        $data = [
            'title'           => trim($request->title),
            'category'        => $category,
            'description'     => $request->description,
            'is_downloadable' => $request->has('is_downloadable'),
            'is_published'    => $request->has('is_published'),
        ];

        // If replacement file uploaded
        if ($request->hasFile('pdf_file')) {
            // Delete old file if exists
            if ($pdf->file_path && Storage::disk('public')->exists($pdf->file_path)) {
                Storage::disk('public')->delete($pdf->file_path);
            }

            $file = $request->file('pdf_file');
            $data['file_path'] = $file->store('library_pdfs', 'public');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }

        $pdf->update($data);

        return redirect()->route('admin.library.index')
            ->with('success', 'PDF document details updated successfully.');
    }

    /**
     * Delete PDF from library and disk.
     */
    public function destroy($id)
    {
        $pdf = LibraryPdf::findOrFail($id);

        if ($pdf->file_path && Storage::disk('public')->exists($pdf->file_path)) {
            Storage::disk('public')->delete($pdf->file_path);
        }

        $pdf->delete();

        return redirect()->route('admin.library.index')
            ->with('success', 'PDF document deleted from Library.');
    }

    /**
     * Quick toggle for downloadable permission.
     */
    public function toggleDownload($id)
    {
        $pdf = LibraryPdf::findOrFail($id);
        $pdf->is_downloadable = !$pdf->is_downloadable;
        $pdf->save();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success'         => true,
                'is_downloadable' => $pdf->is_downloadable,
                'message'         => 'Download permission updated to ' . ($pdf->is_downloadable ? 'Allowed' : 'Restricted'),
            ]);
        }

        return back()->with('success', 'Download permission for "' . $pdf->title . '" updated.');
    }

    /**
     * Quick toggle for published status.
     */
    public function toggleStatus($id)
    {
        $pdf = LibraryPdf::findOrFail($id);
        $pdf->is_published = !$pdf->is_published;
        $pdf->save();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success'      => true,
                'is_published' => $pdf->is_published,
                'message'      => 'Status updated to ' . ($pdf->is_published ? 'Published' : 'Hidden'),
            ]);
        }

        return back()->with('success', 'Status for "' . $pdf->title . '" updated.');
    }

    /**
     * Admin preview stream.
     */
    public function preview($id)
    {
        $pdf = LibraryPdf::findOrFail($id);
        $fullPath = storage_path('app/public/' . $pdf->file_path);

        if (!file_exists($fullPath)) {
            abort(404, 'PDF file not found on disk.');
        }

        return response()->file($fullPath, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $pdf->file_name . '"',
        ]);
    }
}
