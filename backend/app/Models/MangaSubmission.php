<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MangaSubmission extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'genre',
        'genres',
        'tags',
        'upload_type',
        'files',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'files' => 'array',
            'genres' => 'array',
            'tags' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

