<?php

namespace App\Providers;

use App\Models\Manga;
use App\Support\MangaKey;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 作品URLを作者詳細と同じように「エンコードキー」で扱う
        // - /manga/demo-manga も引き続き動作（デコード失敗時はそのままslug扱い）
        Route::bind('manga', function ($value) {
            $slug = MangaKey::decodeToSlug((string) $value) ?? (string) $value;

            return Manga::query()
                ->where('slug', $slug)
                ->firstOrFail();
        });
    }
}
