<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LibraryPdf extends Model
{
    protected $table = 'library_pdfs';

    protected $fillable = [
        'title',
        'category',
        'description',
        'file_path',
        'file_name',
        'file_size',
        'is_downloadable',
        'is_published',
        'views_count',
        'downloads_count',
        'uploaded_by',
    ];

    protected $casts = [
        'is_downloadable' => 'boolean',
        'is_published'    => 'boolean',
        'file_size'       => 'integer',
        'views_count'     => 'integer',
        'downloads_count' => 'integer',
    ];

    /**
     * Scope for published PDFs
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope for search
     */
    public function scopeSearch($query, $term)
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('title', 'LIKE', "%{$term}%")
              ->orWhere('description', 'LIKE', "%{$term}%")
              ->orWhere('category', 'LIKE', "%{$term}%");
        });
    }

    /**
     * Relationship to the user who uploaded the PDF
     */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Format file size human readable
     */
    public function getFormattedSizeAttribute()
    {
        $bytes = $this->file_size;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 0) . ' KB';
        }
        return $bytes . ' B';
    }
}
