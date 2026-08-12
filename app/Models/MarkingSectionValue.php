<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarkingSectionValue extends Model
{
    protected $fillable = [
        'event_id',
        'kategori',
        'user_id',
        'judge_slot',
        'participant_id',
        'section_key',
        'catatan',
        'markah',
    ];

    protected function casts(): array
    {
        return [
            'markah' => 'float',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
