<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\ChapterLike;
use App\Models\Manga;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChapterLikeController extends Controller
{
    public function toggle(Request $request, Manga $manga, Chapter $chapter): RedirectResponse
    {
        abort_unless($manga->is_published, 404);
        abort_unless($chapter->is_published, 404);
        abort_unless($chapter->manga_id === $manga->id, 404);

        $userId = $request->user()->id;

        $exists = ChapterLike::query()
            ->where('user_id', $userId)
            ->where('chapter_id', $chapter->id)
            ->exists();

        if ($exists) {
            ChapterLike::query()
                ->where('user_id', $userId)
                ->where('chapter_id', $chapter->id)
                ->delete();
        } else {
            ChapterLike::query()->create([
                'user_id' => $userId,
                'chapter_id' => $chapter->id,
            ]);
        }

        return back();
    }
}

