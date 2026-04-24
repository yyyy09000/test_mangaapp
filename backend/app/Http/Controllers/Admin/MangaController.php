<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Manga;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MangaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $mangas = Manga::query()
            ->orderByDesc('id')
            ->get();

        return view('admin.mangas.index', [
            'mangas' => $mangas,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.mangas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('mangas', 'slug')],
            'description' => ['nullable', 'string'],
            'cover' => ['nullable', 'image', 'max:5120'], // 5MB
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $baseSlug = $validated['slug'] ?? Str::slug($validated['title']);
        $slug = $this->generateUniqueSlug($baseSlug);

        $manga = Manga::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ]);

        if ($request->hasFile('cover')) {
            $ext = $request->file('cover')->extension() ?: 'jpg';
            $path = $request->file('cover')->storeAs("manga/{$manga->id}", "cover.{$ext}", 'public');
            $manga->update(['cover_image_path' => $path]);
        }

        return redirect()
            ->route('admin.mangas.show', $manga)
            ->with('status', '作品を作成しました');
    }

    /**
     * Display the specified resource.
     */
    public function show(Manga $manga): View
    {
        $chapters = $manga->chapters()
            ->orderByDesc('number')
            ->get();

        return view('admin.mangas.show', [
            'manga' => $manga,
            'chapters' => $chapters,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Manga $manga): View
    {
        return view('admin.mangas.edit', [
            'manga' => $manga,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Manga $manga): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('mangas', 'slug')->ignore($manga->id)],
            'description' => ['nullable', 'string'],
            'cover' => ['nullable', 'image', 'max:5120'], // 5MB
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $manga->title = $validated['title'];
        $manga->description = $validated['description'] ?? null;
        $manga->is_published = $request->boolean('is_published');

        if (array_key_exists('slug', $validated) && filled($validated['slug'])) {
            $manga->slug = $this->generateUniqueSlug($validated['slug'], $manga->id);
        }

        if ($request->hasFile('cover')) {
            if ($manga->cover_image_path) {
                Storage::disk('public')->delete($manga->cover_image_path);
            }

            $ext = $request->file('cover')->extension() ?: 'jpg';
            $path = $request->file('cover')->storeAs("manga/{$manga->id}", "cover.{$ext}", 'public');
            $manga->cover_image_path = $path;
        }

        $manga->save();

        return redirect()
            ->route('admin.mangas.show', $manga)
            ->with('status', '作品を更新しました');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Manga $manga): RedirectResponse
    {
        $this->deleteMangaFiles($manga);

        $manga->delete();

        return redirect()
            ->route('admin.mangas.index')
            ->with('status', '作品を削除しました');
    }

    private function generateUniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $base = Str::slug($base);
        if ($base === '') {
            $base = 'manga';
        }

        $slug = $base;
        $suffix = 2;

        while (
            Manga::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    private function deleteMangaFiles(Manga $manga): void
    {
        if ($manga->cover_image_path) {
            Storage::disk('public')->delete($manga->cover_image_path);
        }

        $manga->loadMissing('chapters.pages');
        foreach ($manga->chapters as $chapter) {
            foreach ($chapter->pages as $page) {
                Storage::disk('public')->delete($page->image_path);
            }
        }

        // 念のためディレクトリごと掃除
        Storage::disk('public')->deleteDirectory("manga/{$manga->id}");
    }
}
