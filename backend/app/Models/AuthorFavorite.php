<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuthorFavorite extends Model
{
    protected $fillable = [
        'user_id',
        'author_key',
        'author_name',
        'author_account',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

