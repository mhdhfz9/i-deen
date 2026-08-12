<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'event_date',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function markingCriteria(): HasMany
    {
        return $this->hasMany(MarkingCriterion::class);
    }

    public function markingColumns(): HasMany
    {
        return $this->hasMany(MarkingColumn::class);
    }

    public function markingSectionValues(): HasMany
    {
        return $this->hasMany(MarkingSectionValue::class);
    }
}
