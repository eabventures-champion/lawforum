<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AdwoaPlaybook extends Model
{
    protected $table = 'adwoa_playbooks';

    protected $fillable = [
        'slug',
        'title',
        'triggers',
        'search_terms',
        'summary',
        'steps',
        'follow_ups',
        'is_urgent',
        'is_active',
        'source_gap_question',
        'created_by',
    ];

    protected $casts = [
        'steps' => 'array',
        'follow_ups' => 'array',
        'is_urgent' => 'boolean',
        'is_active' => 'boolean',
    ];

    public static function parseCsvList(?string $raw): array
    {
        if ($raw === null || trim($raw) === '') {
            return [];
        }

        $parts = preg_split('/[,\r\n]+/', $raw) ?: [];
        $out = [];
        foreach ($parts as $part) {
            $clean = Str::lower(trim($part));
            if ($clean !== '' && !in_array($clean, $out, true)) {
                $out[] = $clean;
            }
        }

        return $out;
    }

    public static function parseLinesList(?string $raw, int $max = 6): array
    {
        if ($raw === null || trim($raw) === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        $out = [];
        foreach ($lines as $line) {
            $clean = trim(preg_replace('/^[\-\*\•]\s*/u', '', trim($line)));
            if ($clean !== '') {
                $out[] = $clean;
            }
            if (count($out) >= $max) {
                break;
            }
        }

        return $out;
    }

    public function toPlaybookArray(): array
    {
        return [
            'slug' => $this->slug,
            'triggers' => self::parseCsvList($this->triggers),
            'search_terms' => self::parseCsvList($this->search_terms),
            'headline' => $this->title,
            'summary' => $this->summary,
            'steps' => is_array($this->steps) ? array_values(array_filter($this->steps)) : [],
            'follow_ups' => is_array($this->follow_ups) ? array_values(array_filter($this->follow_ups)) : [],
            'is_urgent' => (bool) $this->is_urgent,
            'is_custom' => true,
        ];
    }
}
