<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Manga;
use App\Models\MangaFavorite;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MangaController extends Controller
{
    private function buildPublicMangaQuery(string $q = '', ?int $excludeUserId = null)
    {
        return Manga::query()
            ->where('is_published', true)
            // slug が無い作品は公開一覧に出せない（URL生成で落ちる）ので除外
            ->whereNotNull('slug')
            ->when($excludeUserId, fn ($query) => $query->where(function ($q) use ($excludeUserId) {
                $q->whereNull('user_id')->orWhere('user_id', '!=', $excludeUserId);
            }))
            ->when($q !== '', fn ($query) => $query->where('title', 'like', '%'.$q.'%'))
            ->orderBy('title');
    }

    public function index(Request $request): View
    {
        $q = (string) request('q', '');
        $excludeUserId = $request->user()?->id;

        $mangas = $this->buildPublicMangaQuery($q, $excludeUserId)->get();

        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();

        $todayUpdatedChapters = Chapter::query()
            ->with(['manga'])
            ->where('is_published', true)
            ->whereBetween('published_at', [$todayStart, $todayEnd])
            ->whereHas('manga', fn ($query) => $query
                ->where('is_published', true)
                ->whereNotNull('slug')
                ->when($excludeUserId, fn ($q) => $q->where(function ($q2) use ($excludeUserId) {
                    $q2->whereNull('user_id')->orWhere('user_id', '!=', $excludeUserId);
                })))
            ->orderByDesc('published_at')
            ->limit(12)
            ->get();
        $todayWorks = $todayUpdatedChapters->unique('manga_id')->values();

        $newMangas = Manga::query()
            ->where('is_published', true)
            ->whereNotNull('slug')
            ->when($excludeUserId, fn ($query) => $query->where(function ($q) use ($excludeUserId) {
                $q->whereNull('user_id')->orWhere('user_id', '!=', $excludeUserId);
            }))
            // 新作は「直近2ヶ月に作成された作品」
            ->where('created_at', '>=', now()->subMonths(2))
            ->with('firstPublishedChapter')
            // 第1話（公開済み）があるものだけ表示
            ->whereHas('firstPublishedChapter')
            ->orderByDesc('created_at')
            ->limit(12)
            ->get();

        $monthAgo = now()->subMonth();
        $trendingMangas = Manga::query()
            ->where('is_published', true)
            ->whereNotNull('slug')
            ->when($excludeUserId, fn ($query) => $query->where(function ($q) use ($excludeUserId) {
                $q->whereNull('user_id')->orWhere('user_id', '!=', $excludeUserId);
            }))
            ->with('firstPublishedChapter')
            ->withCount([
                // 直近1ヶ月の増加量
                'favorites as favorites_30d_count' => fn ($q) => $q->where('created_at', '>=', $monthAgo),
                'histories as views_30d_count' => fn ($q) => $q->where('last_read_at', '>=', $monthAgo),
            ])
            ->whereHas('firstPublishedChapter')
            ->orderByDesc('favorites_30d_count')
            ->orderByDesc('views_30d_count')
            ->orderByDesc('updated_at')
            ->limit(12)
            ->get();

        // 時間によって順番を少し入れ替える（毎時）
        $seed = (int) now()->format('H');
        if ($newMangas->count() > 1) {
            $shift = $seed % $newMangas->count();
            $newMangas = $newMangas->slice($shift)->concat($newMangas->take($shift))->values();
        }
        if ($trendingMangas->count() > 1) {
            $shift = $seed % $trendingMangas->count();
            $trendingMangas = $trendingMangas->slice($shift)->concat($trendingMangas->take($shift))->values();
        }

        $favoriteMangaIds = [];
        if ($request->user()) {
            $ids = array_values(array_unique(array_merge(
                $todayWorks->pluck('manga_id')->all(),
                $newMangas->pluck('id')->all(),
                $trendingMangas->pluck('id')->all(),
            )));

            if (!empty($ids)) {
                $favoriteMangaIds = MangaFavorite::query()
                    ->where('user_id', $request->user()->id)
                    ->whereIn('manga_id', $ids)
                    ->pluck('manga_id')
                    ->all();
            }
        }

        return view('manga.index', [
            'mangas' => $mangas,
            'q' => $q,
            'todayUpdatedChapters' => $todayUpdatedChapters,
            'newMangas' => $newMangas,
            'trendingMangas' => $trendingMangas,
            'favoriteMangaIds' => $favoriteMangaIds,
        ]);
    }

    public function search(Request $request): View
    {
        $q = (string) $request->query('q', '');
        $excludeUserId = $request->user()?->id;

        $mangas = $this->buildPublicMangaQuery($q, $excludeUserId)->get();

        $authors = [];

        return view('search', [
            'mangas' => $mangas,
            'q' => $q,
            'authors' => $authors,
        ]);
    }

    public function show(Request $request, Manga $manga): View
    {
        abort_unless($manga->is_published, 404);

        $chapters = $manga->chapters()
            ->where('is_published', true)
            ->orderByDesc('number')
            ->get();

        $comments = $manga->comments()
            ->with('user')
            ->orderByDesc('id')
            ->limit(30)
            ->get();

        $isFavorite = false;
        if ($request->user()) {
            $isFavorite = MangaFavorite::query()
                ->where('user_id', $request->user()->id)
                ->where('manga_id', $manga->id)
                ->exists();
        }

        return view('manga.show', [
            'manga' => $manga,
            'chapters' => $chapters,
            'comments' => $comments,
            'isFavorite' => $isFavorite,
        ]);
    }
}
