<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Manga;
use App\Models\MangaComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MangaCommentController extends Controller
{
    public function store(Request $request, Manga $manga): RedirectResponse
    {
        abort_unless($manga->is_published, 404);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ], [
            'body.required' => 'コメントを入力してください。',
        ]);

        MangaComment::query()->create([
            'manga_id' => $manga->id,
            'user_id' => $request->user()->id,
            'body' => trim($validated['body']),
        ]);

        return back()->with('status', 'コメントしました。');
    }

    public function storeForChapter(Request $request, Manga $manga, Chapter $chapter): RedirectResponse
    {
        abort_unless($manga->is_published, 404);
        abort_unless($chapter->is_published, 404);
        abort_unless($chapter->manga_id === $manga->id, 404);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ], [
            'body.required' => 'コメントを入力してください。',
        ]);

        MangaComment::query()->create([
            'manga_id' => $manga->id,
            'chapter_id' => $chapter->id,
            'user_id' => $request->user()->id,
            'body' => trim($validated['body']),
        ]);

        return back()->with('status', 'コメントしました。');
    }
}

