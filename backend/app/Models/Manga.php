<?php

namespace App\Models;

use App\Support\MangaKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Manga extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'author_name',
        'author_account',
        'genre',
        'genres',
        'tags',
        'slug',
        'description',
        'cover_image_path',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'genres' => 'array',
            'tags' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getRouteKey(): mixed
    {
        // URLは作者ページと同じように「エンコードされたキー」で出す
        return MangaKey::encode($this->slug);
    }

    public function chapters(): HasMany
    {
        return $this->hasMany(Chapter::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(MangaFavorite::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(MangaHistory::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(MangaComment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function firstPublishedChapter(): HasOne
    {
        return $this->hasOne(Chapter::class)->ofMany(
            ['number' => 'MIN'],
            function ($query) {
                $query->where('is_published', true);
            }
        );
    }

    public function latestPublishedChapter(): HasOne
    {
        return $this->hasOne(Chapter::class)->ofMany(
            ['number' => 'MAX'],
            function ($query) {
                $query->where('is_published', true);
            }
        );
    }
}
