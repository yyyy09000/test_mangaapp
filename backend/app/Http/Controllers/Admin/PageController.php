<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Manga;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Manga $manga, Chapter $chapter): RedirectResponse
    {
        if ($chapter->manga_id !== $manga->id) {
            abort(404);
        }

        return redirect()->route('admin.mangas.chapters.show', [$manga, $chapter]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Manga $manga, Chapter $chapter): View
    {
        if ($chapter->manga_id !== $manga->id) {
            abort(404);
        }

        return view('admin.pages.create', [
            'manga' => $manga,
            'chapter' => $chapter,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Manga $manga, Chapter $chapter): RedirectResponse
    {
        if ($chapter->manga_id !== $manga->id) {
            abort(404);
        }

        $validated = $request->validate([
            'number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('pages', 'number')->where('chapter_id', $chapter->id),
            ],
            'image' => ['required', 'image', 'max:10240'], // 10MB
        ]);

        $page = $chapter->pages()->create([
            'number' => (int) $validated['number'],
            'image_path' => 'pending',
        ]);

        $ext = $request->file('image')->extension() ?: 'jpg';
        $path = $request->file('image')->storeAs(
            "manga/{$manga->id}/chapters/{$chapter->id}/pages",
            "{$page->number}.{$ext}",
            'public'
        );

        $width = null;
        $height = null;
        $size = @getimagesize($request->file('image')->getRealPath());
        if (is_array($size)) {
            $width = $size[0] ?? null;
            $height = $size[1] ?? null;
        }

        $page->update([
            'image_path' => $path,
            'width' => $width,
            'height' => $height,
        ]);

        return redirect()
            ->route('admin.mangas.chapters.show', [$manga, $chapter])
            ->with('status', 'ページを追加しました');
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Page $page)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Page $page)
    {
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Manga $manga, Chapter $chapter, Page $page): RedirectResponse
    {
        if ($chapter->manga_id !== $manga->id || $page->chapter_id !== $chapter->id) {
            abort(404);
        }

        Storage::disk('public')->delete($page->image_path);
        $page->delete();

        return redirect()
            ->route('admin.mangas.chapters.show', [$manga, $chapter])
            ->with('status', 'ページを削除しました');
    }
}
