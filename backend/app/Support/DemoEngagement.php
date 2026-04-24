<?php

namespace App\Support;

use App\Models\Chapter;
use App\Models\ChapterHistory;
use App\Models\ChapterLike;
use App\Models\Manga;
use App\Models\MangaFavorite;
use App\Models\MangaHistory;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

final class DemoEngagement
{
    /**
     * @return array<int, User>
     */
    public static function ensureDemoReaders(int $count = 30): array
    {
        $users = [];
        $count = max(5, min($count, 80));

        for ($i = 1; $i <= $count; $i++) {
            $email = sprintf('demo_user_%02d@example.com', $i);
            $users[] = User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => sprintf('デモ読者%02d', $i),
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_admin' => false,
                ]
            );
        }

        return $users;
    }

    /**
     * 投稿直後に「見てもらってる感」の最低限を付与する（失敗しても投稿は成功させたい）。
     */
    public static function seedFor(User $author, Manga $manga, Chapter $chapter): void
    {
        try {
            $readers = self::ensureDemoReaders(30);
            $pool = array_values(array_filter($readers, fn (User $u) => $u->id !== $author->id));
            if (empty($pool)) {
                return;
            }

            // 5〜18人くらいが読んだ感じ
            $n = 5 + (($manga->id + $chapter->id) % 14);

            for ($k = 0; $k < $n; $k++) {
                $u = $pool[($manga->id + $chapter->id + $k) % count($pool)];
                $readAt = now()
                    ->subDays((int) (($manga->id + $chapter->id + $u->id + $k) % 25))
                    ->subMinutes((int) (($manga->id + $chapter->id + $u->id + $k) % 600));

                // 話単位の閲覧
                ChapterHistory::query()->updateOrCreate(
                    [
                        'user_id' => $u->id,
                        'chapter_id' => $chapter->id,
                    ],
                    [
                        'manga_id' => $manga->id,
                        'last_read_at' => $readAt,
                    ]
                );

                // 作品単位の閲覧（人気急上昇の閲覧増分に使う）
                MangaHistory::query()->updateOrCreate(
                    [
                        'user_id' => $u->id,
                        'manga_id' => $manga->id,
                    ],
                    [
                        'chapter_id' => $chapter->id,
                        'last_read_at' => $readAt,
                    ]
                );

                // いいね（作品）：2人に1人くらい
                if ($k % 2 === 0) {
                    MangaFavorite::query()->firstOrCreate([
                        'user_id' => $u->id,
                        'manga_id' => $manga->id,
                    ]);
                }

                // いいね（話）：3人に1人くらい
                if ($k % 3 === 0) {
                    ChapterLike::query()->firstOrCreate([
                        'user_id' => $u->id,
                        'chapter_id' => $chapter->id,
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // ここで落として投稿を失敗させない
            report($e);
        }
    }
}

