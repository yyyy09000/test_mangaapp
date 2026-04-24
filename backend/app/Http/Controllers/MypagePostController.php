<?php

namespace App\Http\Controllers;

use App\Models\MangaSubmission;
use App\Models\Manga;
use App\Models\Chapter;
use App\Support\DemoEngagement;
use App\Support\MangaPublisher;
use App\Support\TagGenreMapper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MypagePostController extends Controller
{
    private const ALLOWED_TAG_DELIMITERS = "/[、,\\s]+/u";

    /**
     * @return array<int, string>
     */
    private function normalizeTags(?string $raw): array
    {
        $raw = trim((string) $raw);
        if ($raw === '') {
            return [];
        }

        $parts = preg_split(self::ALLOWED_TAG_DELIMITERS, $raw) ?: [];
        $tags = [];
        foreach ($parts as $p) {
            $t = trim((string) $p);
            if ($t === '') {
                continue;
            }
            // 1タグあたり最大20文字（日本語も想定）
            $t = mb_substr($t, 0, 20);
            $tags[] = $t;
        }

        // 重複排除（順序維持）
        $unique = [];
        foreach ($tags as $t) {
            if (!in_array($t, $unique, true)) {
                $unique[] = $t;
            }
        }

        // 最大10個まで
        return array_slice($unique, 0, 10);
    }

    public function index(Request $request): View
    {
        $submissions = MangaSubmission::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->limit(50)
            ->get();

        $chapterIds = [];
        $seriesMangaIds = [];
        $publishedSlugs = [];
        foreach ($submissions as $s) {
            $files = (array) ($s->files ?? []);
            $cid = $files['published_chapter_id'] ?? null;
            if (is_numeric($cid)) {
                $chapterIds[] = (int) $cid;
            }
            $mid = $files['series_manga_id'] ?? null;
            if (is_numeric($mid)) {
                $seriesMangaIds[] = (int) $mid;
            }
            $slug = $files['published_manga_slug'] ?? null;
            if (is_string($slug) && $slug !== '') {
                $publishedSlugs[] = $slug;
            }
        }
        $chapterIds = array_values(array_unique($chapterIds));
        $seriesMangaIds = array_values(array_unique($seriesMangaIds));
        $publishedSlugs = array_values(array_unique($publishedSlugs));

        $chaptersById = Chapter::query()
            ->with('manga')
            ->whereIn('id', $chapterIds)
            ->get()
            ->keyBy('id');

        $mangasById = Manga::query()
            ->whereIn('id', $seriesMangaIds)
            ->get()
            ->keyBy('id');

        $mangasBySlug = Manga::query()
            ->whereIn('slug', $publishedSlugs)
            ->get()
            ->keyBy('slug');

        $seriesGroups = [];
        foreach ($submissions as $s) {
            $files = (array) ($s->files ?? []);
            $chapterId = $files['published_chapter_id'] ?? null;
            $chapter = (is_numeric($chapterId) ? ($chaptersById[(int) $chapterId] ?? null) : null);

            $seriesMangaId = $files['series_manga_id'] ?? null;
            $publishedSlug = $files['published_manga_slug'] ?? null;

            $manga = $chapter?->manga;
            if (!$manga && is_numeric($seriesMangaId)) {
                $manga = $mangasById[(int) $seriesMangaId] ?? null;
            }
            if (!$manga && is_string($publishedSlug) && $publishedSlug !== '') {
                $manga = $mangasBySlug[$publishedSlug] ?? null;
            }

            $groupKey = $manga ? ('manga:'.$manga->id) : ('submission:'.$s->id);
            if (!isset($seriesGroups[$groupKey])) {
                $seriesGroups[$groupKey] = [
                    'key' => $groupKey,
                    'manga' => $manga,
                    'series_title' => $manga?->title ?? $s->title,
                    'items' => [],
                ];
            }

            $seriesGroups[$groupKey]['items'][] = [
                'submission' => $s,
                'chapter' => $chapter,
                'chapter_number' => $chapter?->number,
            ];
        }

        return view('mypage.posts', [
            'submissions' => $submissions,
            'seriesGroups' => array_values($seriesGroups),
            'mySeries' => Manga::query()
                ->where('user_id', $request->user()->id)
                ->orderByDesc('id')
                ->limit(200)
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'chapter_title' => ['nullable', 'string', 'max:255'],
            'tags_input' => ['nullable', 'string', 'max:255'],
            'series_id' => ['nullable', 'integer'],
            'upload_type' => ['required', 'in:photos,file'],
            'photos' => ['required_if:upload_type,photos', 'array', 'max:80'],
            // iPhoneの写真(HEIC/HEIF)も許可して「写真アプリから選べる」ようにする
            'photos.*' => [
                'file',
                'max:10240', // 10MB each
                'mimetypes:image/jpeg,image/png,image/webp,image/heic,image/heif',
            ],
            'file' => ['required_if:upload_type,file', 'file', 'max:51200', 'mimes:pdf,zip'], // 50MB
        ], [
            'title.required' => 'タイトルを入力してください。',
            'upload_type.required' => '投稿方法を選んでください。',
            'photos.required_if' => '写真を選択してください。',
            'photos.array' => '写真の形式が不正です。',
            'photos.*.mimetypes' => '画像ファイルを選択してください（JPEG/PNG/WEBP/HEIC）。',
            'file.required_if' => 'ファイルを選択してください。',
            'file.mimes' => 'PDFまたはZIPを選択してください。',
        ]);

        $user = $request->user();
        $uploadType = $validated['upload_type'];
        $seriesId = $validated['series_id'] ?? null;
        $seriesManga = null;
        $chapterTitle = trim((string) ($validated['chapter_title'] ?? '')) ?: null;

        if ($seriesId !== null && $seriesId !== '') {
            $seriesManga = Manga::query()
                ->where('id', (int) $seriesId)
                ->where('user_id', $user->id)
                ->firstOrFail();
        }
        
        // 既存シリーズに追加する場合は、タグは変更しない（入力不要）
        $tags = $seriesManga ? [] : $this->normalizeTags($validated['tags_input'] ?? null);
        $inferredGenres = $seriesManga
            ? array_values(array_filter((array) ($seriesManga->genres ?: ($seriesManga->genre ? [$seriesManga->genre] : []))))
            : TagGenreMapper::inferGenres($tags);

        DB::beginTransaction();
        try {
            $submission = MangaSubmission::create([
                'user_id' => $user->id,
                'title' => $validated['title'],
                'tags' => $tags ?: null,
                // ジャンル紐づけ（タグから自動判定）
                'genre' => ($inferredGenres[0] ?? null),
                'genres' => $inferredGenres ?: null,
                'upload_type' => $uploadType,
                'files' => [],
                'status' => 'published',
            ]);

            $baseDir = 'submissions/'.$user->id.'/'.$submission->id;

            if ($uploadType === 'photos') {
                $paths = [];
                $photos = $request->file('photos', []);

                foreach ($photos as $idx => $photo) {
                    if (! $photo) {
                        continue;
                    }

                    $ext = strtolower($photo->getClientOriginalExtension() ?: 'jpg');
                    $name = str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT).'-'.Str::random(8).'.'.$ext;
                    $paths[] = Storage::disk('public')->putFileAs($baseDir.'/photos', $photo, $name);
                }

                // 公開作品として作成（home/検索で他人も見れる）
                $published = MangaPublisher::publishFromStoredImages(
                    $user,
                    $validated['title'],
                    $tags,
                    $inferredGenres,
                    $paths,
                    $seriesManga,
                    $chapterTitle
                );
                $manga = $published['manga'];
                $chapter = $published['chapter'];

                $submission->update([
                    'files' => [
                        'photos' => $paths,
                        'published_manga_slug' => $manga->slug,
                        'published_chapter_id' => $chapter->id,
                        'series_manga_id' => $manga->id,
                    ],
                ]);

                // 「見てもらってる感」を付与（デモ）
                DemoEngagement::seedFor($user, $manga, $chapter);
            } else {
                $file = $request->file('file');
                $originalName = $file->getClientOriginalName();
                $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
                $name = 'upload-'.Str::random(12).'.'.$ext;
                $path = Storage::disk('public')->putFileAs($baseDir.'/file', $file, $name);

                $submission->update([
                    'files' => [
                        'file' => $path,
                        'original_name' => $originalName,
                    ],
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return redirect()
            ->route('mypage.posts')
            ->with('status', '投稿しました（公開しました）。');
    }

    public function destroy(Request $request, MangaSubmission $submission): RedirectResponse
    {
        abort_unless($submission->user_id === $request->user()->id, 403);

        $files = (array) ($submission->files ?? []);
        $photoPaths = (array) ($files['photos'] ?? []);
        $filePath = $files['file'] ?? null;
        $publishedSlug = $files['published_manga_slug'] ?? null;
        $publishedChapterId = $files['published_chapter_id'] ?? null;

        DB::beginTransaction();
        try {
            if (is_numeric($publishedChapterId)) {
                $chapter = Chapter::query()
                    ->with('manga')
                    ->whereKey((int) $publishedChapterId)
                    ->first();

                if ($chapter) {
                    // 念のためページも削除（FK cascadeが無い環境でも安全に）
                    $chapter->pages()->delete();
                    $manga = $chapter->manga;
                    $chapter->delete();

                    // この投稿がシリーズの最後の1話だった場合は作品も削除
                    if ($manga && Chapter::query()->where('manga_id', $manga->id)->count() === 0) {
                        $manga->delete();
                    }
                }
            } elseif (is_string($publishedSlug) && $publishedSlug !== '') {
                // 旧データ互換：chapter_idが無い投稿は作品ごと削除
                Manga::query()->where('slug', $publishedSlug)->delete();
            }

            $submission->delete();
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        // 画像/ファイルをストレージから削除（public disk）
        $toDelete = [];
        foreach ($photoPaths as $p) {
            if (is_string($p) && $p !== '') {
                $toDelete[] = $p;
            }
        }
        if (is_string($filePath) && $filePath !== '') {
            $toDelete[] = $filePath;
        }
        if (!empty($toDelete)) {
            Storage::disk('public')->delete($toDelete);
        }

        return redirect()
            ->route('mypage.posts')
            ->with('status', '削除しました。');
    }
}

