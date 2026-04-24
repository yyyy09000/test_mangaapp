<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use App\Models\MangaFavorite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MangaFavoriteController extends Controller
{
    public function toggle(Request $request, Manga $manga): RedirectResponse
    {
        $user = $request->user();

        $existing = MangaFavorite::query()
            ->where('user_id', $user->id)
            ->where('manga_id', $manga->id)
            ->first();

        if ($existing) {
            $existing->delete();
        } else {
            MangaFavorite::create([
                'user_id' => $user->id,
                'manga_id' => $manga->id,
            ]);
        }

        return back();
    }
}

