<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AdDuration extends Model
{
    protected $table = 'ad_durations';

    protected $fillable = [
        'name',
        'days',
        'price',
        'currency',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'days' => 'integer',
        'price' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('days');
    }

    public function campaigns()
    {
        return $this->hasMany(AdCampaign::class, 'ad_duration_id');
    }

    public function getFormattedPriceAttribute()
    {
        return $this->currency . ' ' . number_format($this->price, 2);
    }
}
