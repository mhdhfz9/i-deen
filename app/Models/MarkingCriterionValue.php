<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarkingCriterionValue extends Model
{
    protected $fillable = [
        'marking_criterion_id',
        'user_id',
        'judge_slot',
        'participant_id',
        'catatan',
        'markah',
        'column_values',
    ];

    protected function casts(): array
    {
        return [
            'markah' => 'integer',
            'column_values' => 'array',
        ];
    }

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(MarkingCriterion::class, 'marking_criterion_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
