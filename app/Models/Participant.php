<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Participant extends Model
{
    protected $fillable = [
        'event_id',
        'kategori',
        'giliran',
        'nama',
        'aadk_negeri',
        'jantina',
        'ptj',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'giliran' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
