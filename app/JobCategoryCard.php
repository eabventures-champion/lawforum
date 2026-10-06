<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class JobCategoryCard extends Model
{
    protected $table = 'job_category_cards';

    protected $fillable = [
        'title',
        'description',
        'icon',
        'color',
        'bg_color',
        'link_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active'   => 'boolean',
        'sort_order'  => 'integer',
    ];
}
