<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DrawDraft extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'draft',
    ];

    protected function casts(): array
    {
        return [
            'draft' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

