<?php

namespace App\Http\Controllers;

use App\Models\AuthorFavorite;
use App\Models\Manga;
use App\Support\AuthorKey;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function index(Request $request): View
    {
        $excludeUserId = $request->user()?->id;

        $authors = Manga::query()
            ->where('is_published', true)
            ->whereNotNull('slug')
            ->when($excludeUserId, fn ($query) => $query->where(function ($q) use ($excludeUserId) {
                $q->whereNull('user_id')->orWhere('user_id', '!=', $excludeUserId);
            }))
            ->whereNotNull('author_name')
            ->selectRaw('author_name, author_account, COUNT(*) as works_count')
            ->groupBy(['author_name', 'author_account'])
            ->orderBy('author_name')
            ->get();

        $favoriteAuthorKeys = [];
        if ($request->user()) {
            $keys = $authors
                ->map(fn ($a) => AuthorKey::encode((string) $a->author_name, $a->author_account))
                ->all();
            if (!empty($keys)) {
                $favoriteAuthorKeys = AuthorFavorite::query()
                    ->where('user_id', $request->user()->id)
                    ->whereIn('author_key', $keys)
                    ->pluck('author_key')
                    ->all();
            }
        }

        return view('author.index', [
            'authors' => $authors,
            'encodeKey' => fn (string $name, ?string $account) => AuthorKey::encode($name, $account),
            'favoriteAuthorKeys' => $favoriteAuthorKeys,
        ]);
    }

    public function show(Request $request, string $author): View
    {
        $decoded = AuthorKey::decode($author);
        abort_unless($decoded, 404);

        $name = $decoded['name'];
        $account = $decoded['account'];
        $excludeUserId = $request->user()?->id;

        $mangas = Manga::query()
            ->where('is_published', true)
            ->whereNotNull('slug')
            ->when($excludeUserId, fn ($query) => $query->where(function ($q) use ($excludeUserId) {
                $q->whereNull('user_id')->orWhere('user_id', '!=', $excludeUserId);
            }))
            ->where('author_name', $name)
            ->when($account !== null, fn ($q) => $q->where('author_account', $account))
            ->when($account === null, fn ($q) => $q->whereNull('author_account'))
            ->with('firstPublishedChapter')
            ->orderBy('title')
            ->get();

        $isFavorite = false;
        if ($request->user()) {
            $isFavorite = AuthorFavorite::query()
                ->where('user_id', $request->user()->id)
                ->where('author_key', $author)
                ->exists();
        }

        return view('author.show', [
            'author_key' => $author,
            'author_name' => $name,
            'author_account' => $account,
            'mangas' => $mangas,
            'isFavorite' => $isFavorite,
        ]);
    }
}

