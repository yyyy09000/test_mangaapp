<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use App\Models\MangaFavorite;
use App\Support\TagGenreMapper;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GenreController extends Controller
{
    public function index(Request $request): View
    {
        $genres = [
            '少年・青年',
            '少女・女性',
            '異世界・ファンタジー',
            '学園',
            '恋愛',
            'スポーツ',
            'グルメ',
        ];

        $excludeUserId = $request->user()?->id;

        $allMangas = Manga::query()
            ->where('is_published', true)
            ->whereNotNull('slug')
            ->when($excludeUserId, fn ($query) => $query->where(function ($q) use ($excludeUserId) {
                $q->whereNull('user_id')->orWhere('user_id', '!=', $excludeUserId);
            }))
            ->with('firstPublishedChapter')
            ->orderByDesc('updated_at')
            ->limit(60)
            ->get();

        // 人気順（作品数が多い順）に並べるため、ジャンル別に集計して0件は出さない
        $mangasByGenre = [];
        $countsByGenre = [];
        $seenIdsByGenre = [];
        foreach ($genres as $g) {
            // NOTE: array_fill_keys( , collect()) だと同じCollectionインスタンスを共有してしまうためNG
            $mangasByGenre[$g] = collect();
            $countsByGenre[$g] = 0;
            $seenIdsByGenre[$g] = [];
        }

        foreach ($allMangas as $manga) {
            $mangaGenres = $manga->genres;
            if (empty($mangaGenres) && ! empty($manga->tags)) {
                $mangaGenres = TagGenreMapper::inferGenres((array) $manga->tags);
            }

            $mangaGenres = array_values(array_unique(array_filter((array) $mangaGenres)));

            foreach ($mangaGenres as $g) {
                if (! array_key_exists($g, $mangasByGenre)) {
                    continue;
                }
                // 同じ作品が同じジャンルに二重に入らないようにする
                if (isset($seenIdsByGenre[$g][$manga->id])) {
                    continue;
                }
                $seenIdsByGenre[$g][$manga->id] = true;
                $mangasByGenre[$g] = $mangasByGenre[$g]->push($manga);
                $countsByGenre[$g] = ($countsByGenre[$g] ?? 0) + 1;
            }
        }

        $genres = array_values(array_filter($genres, fn ($g) => ($countsByGenre[$g] ?? 0) > 0));
        usort($genres, fn ($a, $b) => ($countsByGenre[$b] ?? 0) <=> ($countsByGenre[$a] ?? 0));

        $favoriteMangaIds = [];
        if ($request->user()) {
            $ids = $allMangas->pluck('id')->all();
            if (!empty($ids)) {
                $favoriteMangaIds = MangaFavorite::query()
                    ->where('user_id', $request->user()->id)
                    ->whereIn('manga_id', $ids)
                    ->pluck('manga_id')
                    ->all();
            }
        }

        return view('genre.index', [
            'genres' => $genres,
            'mangasByGenre' => $mangasByGenre,
            'favoriteMangaIds' => $favoriteMangaIds,
        ]);
    }
}

