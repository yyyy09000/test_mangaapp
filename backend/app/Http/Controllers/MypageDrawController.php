<?php

namespace App\Http\Controllers;

use App\Models\DrawDraft;
use App\Models\Manga;
use App\Models\MangaSubmission;
use App\Support\DemoEngagement;
use App\Support\MangaPublisher;
use App\Support\TagGenreMapper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MypageDrawController extends Controller
{
    /**
     * @return array<int, string>
     */
    private function normalizeTags(?string $raw): array
    {
        $raw = trim((string) $raw);
        if ($raw === '') {
            return [];
        }

        $parts = preg_split("/[、,\\s]+/u", $raw) ?: [];
        $tags = [];
        foreach ($parts as $p) {
            $t = trim((string) $p);
            if ($t === '') {
                continue;
            }
            $t = mb_substr($t, 0, 20);
            $tags[] = $t;
        }

        $unique = [];
        foreach ($tags as $t) {
            if (!in_array($t, $unique, true)) {
                $unique[] = $t;
            }
        }

        return array_slice($unique, 0, 10);
    }

    public function index(Request $request): View
    {
        return view('mypage.draw', [
            'mySeries' => Manga::query()
                ->where('user_id', $request->user()->id)
                ->orderByDesc('id')
                ->limit(200)
                ->get(),
        ]);
    }

    public function drafts(Request $request): JsonResponse
    {
        return response()->json([
            'drafts' => DrawDraft::query()
                ->where('user_id', $request->user()->id)
                ->orderByDesc('updated_at')
                ->limit(50)
                ->get(['id', 'title', 'updated_at']),
        ]);
    }

    public function showDraft(Request $request, int $draft): JsonResponse
    {
        $draftRow = DrawDraft::query()
            ->where('user_id', $request->user()->id)
            ->where('id', $draft)
            ->firstOrFail();

        return response()->json([
            'id' => $draftRow->id,
            'title' => $draftRow->title,
            'draft' => $draftRow->draft,
            'updated_at' => $draftRow->updated_at?->toISOString(),
        ]);
    }

    public function createDraft(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:80'],
        ]);

        $draftRow = DrawDraft::create([
            'user_id' => $request->user()->id,
            'title' => trim((string) ($validated['title'] ?? '')) ?: null,
            'draft' => [
                'title' => trim((string) ($validated['title'] ?? '')) ?: '',
                'pageIndex' => 0,
                'pages' => [
                    ['id' => 'page-1', 'data' => null, 'thumb' => null],
                ],
            ],
        ]);

        return response()->json([
            'id' => $draftRow->id,
            'title' => $draftRow->title,
            'draft' => $draftRow->draft,
            'updated_at' => $draftRow->updated_at?->toISOString(),
        ]);
    }

    public function saveDraft(Request $request, int $draft): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:80'],
            'pageIndex' => ['required', 'integer', 'min:0', 'max:200'],
            'pages' => ['required', 'array', 'min:1', 'max:60'],
            'pages.*.id' => ['required', 'string', 'max:80'],
            'pages.*.data' => ['nullable', 'string', 'max:2000000'], // dataURL（大きすぎるのは弾く）
            'pages.*.thumb' => ['nullable', 'string', 'max:2000000'],
        ]);

        // dataURLらしさの軽いチェック（nullはOK）
        foreach ($validated['pages'] as $p) {
            foreach (['data', 'thumb'] as $k) {
                $v = $p[$k] ?? null;
                if ($v === null) {
                    continue;
                }
                if (!str_starts_with($v, 'data:image/png;base64,')) {
                    return response()->json([
                        'message' => 'PNGのみ保存できます。',
                    ], 422);
                }
            }
        }

        $draftRow = DrawDraft::query()
            ->where('user_id', $request->user()->id)
            ->where('id', $draft)
            ->firstOrFail();

        $draftRow->update([
            'title' => trim((string) ($validated['title'] ?? '')) ?: null,
            'draft' => $validated,
        ]);

        return response()->json([
            'ok' => true,
            'updated_at' => $draftRow->updated_at?->toISOString(),
        ]);
    }

    public function destroyDraft(Request $request, int $draft): JsonResponse
    {
        DrawDraft::query()
            ->where('user_id', $request->user()->id)
            ->where('id', $draft)
            ->delete();

        return response()->json([
            'ok' => true,
        ]);
    }

    public function submitDraft(Request $request, int $draft): JsonResponse
    {
        $validated = $request->validate([
            'tags_input' => ['nullable', 'string', 'max:255'],
            'series_id' => ['nullable', 'integer'],
            'series_title' => ['nullable', 'string', 'max:255'],
            'chapter_title' => ['nullable', 'string', 'max:255'],
        ]);

        $draftRow = DrawDraft::query()
            ->where('user_id', $request->user()->id)
            ->where('id', $draft)
            ->firstOrFail();

        $draftData = (array) ($draftRow->draft ?? []);
        $pages = (array) ($draftData['pages'] ?? []);

        $images = [];
        foreach ($pages as $p) {
            $dataUrl = $p['data'] ?? null;
            if (!is_string($dataUrl) || $dataUrl === '') {
                continue;
            }
            if (!str_starts_with($dataUrl, 'data:image/png;base64,')) {
                continue;
            }
            $b64 = substr($dataUrl, strlen('data:image/png;base64,'));
            $bin = base64_decode($b64, true);
            if ($bin === false || $bin === '') {
                continue;
            }
            $images[] = $bin;
        }

        if (count($images) === 0) {
            return response()->json([
                'message' => '画像がありません（空のページは投稿できません）。',
            ], 422);
        }

        $draftTitle = trim((string) ($draftRow->title ?? $draftData['title'] ?? ''));
        $seriesId = $validated['series_id'] ?? null;
        $seriesManga = null;

        if ($seriesId !== null && $seriesId !== '') {
            $seriesManga = Manga::query()
                ->where('id', (int) $seriesId)
                ->where('user_id', $request->user()->id)
                ->firstOrFail();
        }
        $seriesTitle = trim((string) ($validated['series_title'] ?? ''));
        $chapterTitle = trim((string) ($validated['chapter_title'] ?? '')) ?: null;

        // 既存シリーズに追加する場合は、タグは変更しない（入力不要）
        $tags = $seriesManga ? [] : $this->normalizeTags($validated['tags_input'] ?? null);
        $inferredGenres = $seriesManga
            ? array_values(array_filter((array) ($seriesManga->genres ?: ($seriesManga->genre ? [$seriesManga->genre] : []))))
            : TagGenreMapper::inferGenres($tags);

        $title = $seriesManga
            ? $seriesManga->title
            : ($seriesTitle !== '' ? $seriesTitle : ($draftTitle !== '' ? $draftTitle : '無題'));

        DB::beginTransaction();
        try {
            $submission = MangaSubmission::create([
                'user_id' => $request->user()->id,
                'title' => $title,
                'tags' => $tags ?: null,
                'genre' => ($inferredGenres[0] ?? null),
                'genres' => $inferredGenres ?: null,
                'upload_type' => 'photos',
                'files' => [],
                'status' => 'published',
            ]);

            $baseDir = 'submissions/'.$request->user()->id.'/'.$submission->id;
            $paths = [];

            foreach ($images as $idx => $bin) {
                $name = str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT).'-'.Str::random(8).'.png';
                $path = $baseDir.'/photos/'.$name;
                Storage::disk('public')->put($path, $bin);
                $paths[] = $path;
            }

            // 公開作品として作成（home/検索で他人も見れる）
            $published = MangaPublisher::publishFromStoredImages(
                $request->user(),
                $title,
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
                    'source' => 'draw',
                    'draft_id' => $draftRow->id,
                    'published_manga_slug' => $manga->slug,
                    'published_chapter_id' => $chapter->id,
                    'series_manga_id' => $manga->id,
                ],
            ]);

            // 「見てもらってる感」を付与（デモ）
            DemoEngagement::seedFor($request->user(), $manga, $chapter);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return response()->json([
            'ok' => true,
        ]);
    }
}

