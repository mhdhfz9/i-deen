<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MarkingCriterion extends Model
{
    protected $fillable = [
        'event_id',
        'kategori',
        'judge_slot',
        'bahagian',
        'perkara_dihakimi',
        'wajaran',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'wajaran' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function values(): HasMany
    {
        return $this->hasMany(MarkingCriterionValue::class);
    }

    public function valueForUser(int $userId): ?MarkingCriterionValue
    {
        return $this->values()->where('user_id', $userId)->first();
    }
}
