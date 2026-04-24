<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\ChapterHistory;
use App\Models\ChapterLike;
use App\Models\Manga;
use App\Models\MangaComment;
use App\Models\MangaHistory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChapterController extends Controller
{
    public function show(Request $request, Manga $manga, Chapter $chapter): View
    {
        abort_unless($manga->is_published, 404);

        if ($chapter->manga_id !== $manga->id) {
            abort(404);
        }

        abort_unless($chapter->is_published, 404);

        // 閲覧履歴（ログインしている時だけ）
        if ($request->user()) {
            $userId = $request->user()->id;

            MangaHistory::query()->updateOrCreate(
                [
                    'user_id' => $userId,
                    'manga_id' => $manga->id,
                ],
                [
                    'chapter_id' => $chapter->id,
                    'last_read_at' => now(),
                ],
            );

            ChapterHistory::query()->updateOrCreate(
                [
                    'user_id' => $userId,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'manga_id' => $manga->id,
                    'last_read_at' => now(),
                ],
            );
        }

        $pages = $chapter->pages()
            ->orderBy('number')
            ->get();

        $prevChapter = $manga->chapters()
            ->where('is_published', true)
            ->where('number', '<', $chapter->number)
            ->orderByDesc('number')
            ->first();

        $nextChapter = $manga->chapters()
            ->where('is_published', true)
            ->where('number', '>', $chapter->number)
            ->orderBy('number')
            ->first();

        $comments = MangaComment::query()
            ->where('manga_id', $manga->id)
            ->where('chapter_id', $chapter->id)
            ->with('user')
            ->orderByDesc('id')
            ->limit(30)
            ->get();

        $likesCount = (int) ChapterLike::query()
            ->where('chapter_id', $chapter->id)
            ->count();

        $isLiked = false;
        if ($request->user()) {
            $isLiked = ChapterLike::query()
                ->where('user_id', $request->user()->id)
                ->where('chapter_id', $chapter->id)
                ->exists();
        }

        return view('chapter.show', [
            'manga' => $manga,
            'chapter' => $chapter,
            'pages' => $pages,
            'prevChapter' => $prevChapter,
            'nextChapter' => $nextChapter,
            'comments' => $comments,
            'likesCount' => $likesCount,
            'isLiked' => $isLiked,
        ]);
    }
}
