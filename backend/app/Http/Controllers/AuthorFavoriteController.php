<?php

namespace App\Http\Controllers;

use App\Models\AuthorFavorite;
use App\Support\AuthorKey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AuthorFavoriteController extends Controller
{
    public function toggle(Request $request, string $author): RedirectResponse
    {
        $user = $request->user();
        $decoded = AuthorKey::decode($author);
        abort_unless($decoded, 404);

        $existing = AuthorFavorite::query()
            ->where('user_id', $user->id)
            ->where('author_key', $author)
            ->first();

        if ($existing) {
            $existing->delete();
        } else {
            AuthorFavorite::create([
                'user_id' => $user->id,
                'author_key' => $author,
                'author_name' => $decoded['name'],
                'author_account' => $decoded['account'],
            ]);
        }

        return back();
    }
}

