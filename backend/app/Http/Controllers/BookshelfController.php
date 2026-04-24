<?php

namespace App\Http\Controllers;

use App\Models\AuthorFavorite;
use App\Models\Manga;
use App\Models\MangaFavorite;
use App\Models\MangaHistory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookshelfController extends Controller
{
    public function index(Request $request): View
    {
        $shelf = $request->string('shelf')->toString() ?: 'favorites';
        $shelf = in_array($shelf, ['favorites', 'history'], true) ? $shelf : 'favorites';

        if ($shelf === 'history') {
            $userId = $request->user()->id;

            $historyEntries = MangaHistory::query()
                ->where('user_id', $userId)
                ->orderByDesc('last_read_at')
                ->orderByDesc('id')
                ->limit(200)
                ->with([
                    'manga' => fn ($q) => $q->where('is_published', true)->with('firstPublishedChapter'),
                    'chapter',
                ])
                ->get()
                ->filter(fn (MangaHistory $h) => (bool) $h->manga)
                ->values();

            return view('mypage.bookshelf', [
                'historyEntries' => $historyEntries,
                'historyAuthors' => [],
            ]);
        }

        $userId = $request->user()->id;

        $favoriteMangaIds = MangaFavorite::query()
            ->where('user_id', $userId)
            ->orderByDesc('id')
            ->limit(100)
            ->pluck('manga_id')
            ->all();

        $favoriteMangas = empty($favoriteMangaIds)
            ? []
            : Manga::query()
                ->whereIn('id', $favoriteMangaIds)
                ->where('is_published', true)
                ->with('firstPublishedChapter')
                ->get()
                ->sortBy(fn (Manga $m) => array_search($m->id, $favoriteMangaIds, true))
                ->values();

        $favoriteAuthors = AuthorFavorite::query()
            ->where('user_id', $userId)
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        return view('mypage.bookshelf', [
            'favoriteMangas' => $favoriteMangas,
            'favoriteAuthors' => $favoriteAuthors,
        ]);
    }
}

