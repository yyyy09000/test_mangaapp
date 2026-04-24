<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Manga;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ChapterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Manga $manga): View
    {
        $chapters = $manga->chapters()
            ->orderByDesc('number')
            ->get();

        return view('admin.chapters.index', [
            'manga' => $manga,
            'chapters' => $chapters,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Manga $manga): View
    {
        return view('admin.chapters.create', [
            'manga' => $manga,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Manga $manga): RedirectResponse
    {
        $validated = $request->validate([
            'number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('chapters', 'number')->where('manga_id', $manga->id),
            ],
            'title' => ['nullable', 'string', 'max:255'],
            'is_published' => ['sometimes', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

        $chapter = $manga->chapters()->create([
            'number' => (int) $validated['number'],
            'title' => $validated['title'] ?? null,
            'is_published' => $request->boolean('is_published'),
            'published_at' => $validated['published_at'] ?? null,
        ]);

        return redirect()
            ->route('admin.mangas.chapters.show', [$manga, $chapter])
            ->with('status', '話を作成しました');
    }

    /**
     * Display the specified resource.
     */
    public function show(Manga $manga, Chapter $chapter): View
    {
        if ($chapter->manga_id !== $manga->id) {
            abort(404);
        }

        $pages = $chapter->pages()
            ->orderBy('number')
            ->get();

        return view('admin.chapters.show', [
            'manga' => $manga,
            'chapter' => $chapter,
            'pages' => $pages,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Manga $manga, Chapter $chapter): View
    {
        if ($chapter->manga_id !== $manga->id) {
            abort(404);
        }

        return view('admin.chapters.edit', [
            'manga' => $manga,
            'chapter' => $chapter,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Manga $manga, Chapter $chapter): RedirectResponse
    {
        if ($chapter->manga_id !== $manga->id) {
            abort(404);
        }

        $validated = $request->validate([
            'number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('chapters', 'number')
                    ->where('manga_id', $manga->id)
                    ->ignore($chapter->id),
            ],
            'title' => ['nullable', 'string', 'max:255'],
            'is_published' => ['sometimes', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

        $chapter->number = (int) $validated['number'];
        $chapter->title = $validated['title'] ?? null;
        $chapter->is_published = $request->boolean('is_published');
        $chapter->published_at = $validated['published_at'] ?? null;
        $chapter->save();

        return redirect()
            ->route('admin.mangas.chapters.show', [$manga, $chapter])
            ->with('status', '話を更新しました');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Manga $manga, Chapter $chapter): RedirectResponse
    {
        if ($chapter->manga_id !== $manga->id) {
            abort(404);
        }

        $chapter->loadMissing('pages');
        foreach ($chapter->pages as $page) {
            // 画像削除は PageController::destroy でも行うが、ここでも保険で消す
            \Illuminate\Support\Facades\Storage::disk('public')->delete($page->image_path);
        }

        $chapter->delete();

        return redirect()
            ->route('admin.mangas.show', $manga)
            ->with('status', '話を削除しました');
    }
}
