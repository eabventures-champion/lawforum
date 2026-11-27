<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LegalCategory extends Model
{
    protected $table = 'legal_categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'badge_text',
        'sources',
        'order',
        'is_active',
    ];

    protected $casts = [
        'sources'   => 'array',
        'is_active' => 'boolean',
        'order'     => 'integer',
    ];

    public function documentMappings()
    {
        return $this->hasMany(CategoryDocumentMapping::class, 'category_id')->latest();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc')->orderBy('id', 'asc');
    }

    /**
     * Estimated / dynamic count of documents in this category
     */
    public function getEstimatedCountAttribute()
    {
        $sources = $this->sources ?: [];
        $count = $this->documentMappings()->count();

        if (in_array('constitution', $sources)) {
            $count += \App\GhanaAct::count() + \App\GhanaArticle::count();
        }
        if (in_array('post1992_acts', $sources)) {
            $count += \App\Post1992Act::count();
        }
        if (in_array('pre1992_acts', $sources)) {
            $count += \App\Pre1992LegislationAct::count();
        }
        if (in_array('regulations', $sources)) {
            $count += \App\RegulationTitle::count() + \App\ConstitutionalAct::count() + \App\ExecutiveAct::count();
        }
        if (in_array('cases', $sources)) {
            $count += \App\GhLawJudgment::count();
        }
        if (in_array('customary', $sources)) {
            $count += \App\GhLawJudgment::where(function ($q) {
                $q->where('case_title', 'LIKE', '%custom%')
                  ->orWhere('case_title', 'LIKE', '%chieftaincy%')
                  ->orWhere('case_title', 'LIKE', '%stool%')
                  ->orWhere('content', 'LIKE', '%customary law%');
            })->count();
        }
        if (in_array('international', $sources)) {
            $count += \App\AllConstitution::count();
            if (class_exists('\App\ForeignLawJudgment')) {
                $count += \App\ForeignLawJudgment::count();
            }
        }
        if (in_array('library_pdfs', $sources)) {
            $count += \App\LibraryPdf::where('is_published', true)->count();
        }

        return $count;
    }
}
