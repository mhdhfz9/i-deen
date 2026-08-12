<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarkingSection extends Model
{
    protected $fillable = [
        'event_id',
        'kategori',
        'judge_slot',
        'section_key',
        'label',
        'max_markah',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'max_markah' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
