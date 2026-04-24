<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MypageAnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        return view('mypage.analytics');
    }

    public function data(Request $request): JsonResponse
    {
        $userId = $request->user()->id;
        $monthAgo = now()->subMonth();

        $mangas = Manga::query()
            ->where('is_published', true)
            ->where('user_id', $userId)
            ->whereNotNull('slug')
            ->with([
                'firstPublishedChapter',
                'latestPublishedChapter',
                'chapters' => fn ($q) => $q->where('is_published', true)->orderBy('number'),
            ])
            ->orderByDesc('updated_at')
            ->limit(100)
            ->get();

        $mangaIds = $mangas->pluck('id')->all();
        $chapterIds = $mangas->flatMap(fn ($m) => $m->chapters->pluck('id'))->all();
        $latestChapterIds = $mangas->pluck('latestPublishedChapter.id')->filter()->all();

        $readersByManga = empty($mangaIds) ? [] : DB::table('chapter_histories')
            ->select('manga_id', DB::raw('COUNT(DISTINCT user_id) as readers'))
            ->whereIn('manga_id', $mangaIds)
            ->where('user_id', '!=', $userId)
            ->groupBy('manga_id')
            ->pluck('readers', 'manga_id')
            ->all();

        $completedByManga = empty($latestChapterIds) ? [] : DB::table('chapter_histories')
            ->join('chapters', 'chapters.id', '=', 'chapter_histories.chapter_id')
            ->select('chapters.manga_id as manga_id', DB::raw('COUNT(DISTINCT chapter_histories.user_id) as completed'))
            ->whereIn('chapter_histories.chapter_id', $latestChapterIds)
            ->where('chapter_histories.user_id', '!=', $userId)
            ->groupBy('chapters.manga_id')
            ->pluck('completed', 'manga_id')
            ->all();

        $likesByManga = empty($mangaIds) ? [] : DB::table('manga_favorites')
            ->select('manga_id', DB::raw('COUNT(*) as likes'))
            ->whereIn('manga_id', $mangaIds)
            ->groupBy('manga_id')
            ->pluck('likes', 'manga_id')
            ->all();

        $likes30dByManga = empty($mangaIds) ? [] : DB::table('manga_favorites')
            ->select('manga_id', DB::raw('COUNT(*) as likes_30d'))
            ->whereIn('manga_id', $mangaIds)
            ->where('created_at', '>=', $monthAgo)
            ->groupBy('manga_id')
            ->pluck('likes_30d', 'manga_id')
            ->all();

        $views30dByManga = empty($mangaIds) ? [] : DB::table('chapter_histories')
            ->select('manga_id', DB::raw('COUNT(DISTINCT user_id) as views_30d'))
            ->whereIn('manga_id', $mangaIds)
            ->where('user_id', '!=', $userId)
            ->where('last_read_at', '>=', $monthAgo)
            ->groupBy('manga_id')
            ->pluck('views_30d', 'manga_id')
            ->all();

        $commentsByManga = empty($mangaIds) ? [] : DB::table('manga_comments')
            ->select('manga_id', DB::raw('COUNT(*) as comments'))
            ->whereIn('manga_id', $mangaIds)
            ->groupBy('manga_id')
            ->pluck('comments', 'manga_id')
            ->all();

        // 話（chapter）単位
        $readersByChapter = empty($chapterIds) ? [] : DB::table('chapter_histories')
            ->select('chapter_id', DB::raw('COUNT(DISTINCT user_id) as readers'))
            ->whereIn('chapter_id', $chapterIds)
            ->where('user_id', '!=', $userId)
            ->groupBy('chapter_id')
            ->pluck('readers', 'chapter_id')
            ->all();

        $likesByChapter = empty($chapterIds) ? [] : DB::table('chapter_likes')
            ->select('chapter_id', DB::raw('COUNT(*) as likes'))
            ->whereIn('chapter_id', $chapterIds)
            ->groupBy('chapter_id')
            ->pluck('likes', 'chapter_id')
            ->all();

        $series = [];
        foreach ($mangas as $m) {
            $readers = (int) ($readersByManga[$m->id] ?? 0);
            $completed = (int) ($completedByManga[$m->id] ?? 0);
            $likes = (int) ($likesByManga[$m->id] ?? 0);
            $likes30d = (int) ($likes30dByManga[$m->id] ?? 0);
            $views30d = (int) ($views30dByManga[$m->id] ?? 0);
            $comments = (int) ($commentsByManga[$m->id] ?? 0);

            $baseChapterId = $m->firstPublishedChapter?->id;
            $baseReaders = $baseChapterId ? (int) ($readersByChapter[$baseChapterId] ?? 0) : 0;
            if ($baseReaders === 0) {
                $baseReaders = $readers; // フォールバック
            }

            $chapters = [];
            foreach ($m->chapters as $ch) {
                $chReaders = (int) ($readersByChapter[$ch->id] ?? 0);
                $chapters[] = [
                    'id' => $ch->id,
                    'number' => $ch->number,
                    'title' => $ch->title,
                    'readers' => $chReaders,
                    'completion_rate' => $baseReaders > 0 ? round(($chReaders / $baseReaders) * 100, 1) : 0,
                    'likes' => (int) ($likesByChapter[$ch->id] ?? 0),
                ];
            }

            $series[] = [
                'id' => $m->id,
                'title' => $m->title,
                'updated_at' => $m->updated_at?->toISOString(),
                'readers' => $readers,
                'completed' => $completed,
                'completion_rate' => $readers > 0 ? round(($completed / $readers) * 100, 1) : 0,
                'likes' => $likes,
                'likes_30d' => $likes30d,
                'views_30d' => $views30d,
                'comments' => $comments,
                'chapters' => $chapters,
            ];
        }

        usort($series, function ($a, $b) {
            return ($b['likes_30d'] <=> $a['likes_30d'])
                ?: ($b['views_30d'] <=> $a['views_30d'])
                ?: strcmp((string) ($b['updated_at'] ?? ''), (string) ($a['updated_at'] ?? ''));
        });

        return response()->json([
            'ok' => true,
            'server_time' => now()->toISOString(),
            'series' => $series,
        ]);
    }
}

