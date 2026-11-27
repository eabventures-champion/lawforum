<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CategoryDocumentMapping extends Model
{
    protected $table = 'category_document_mappings';

    protected $fillable = [
        'category_id',
        'document_type',
        'document_id',
        'title',
        'subtitle',
        'citation',
        'url',
        'year',
        'description',
        'is_downloadable',
    ];

    protected $casts = [
        'is_downloadable' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(LegalCategory::class, 'category_id');
    }
}
