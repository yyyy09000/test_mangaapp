<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Manga;
use App\Models\MangaComment;
use App\Models\Page;
use App\Models\User;
use App\Support\DemoEngagement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DemoMangaSeeder extends Seeder
{
    public function run(): void
    {
        // デモ作品をたくさん作る（作者も複数）
        $authors = [
            ['name' => '山田 サンプル', 'account' => '@yamada_sample'],
            ['name' => '田中 テスト', 'account' => '@tanaka_test'],
            ['name' => '佐藤 サンプル', 'account' => '@sato_sample'],
            ['name' => '鈴木 デモ', 'account' => '@suzuki_demo'],
            ['name' => '高橋 例', 'account' => '@takahashi_rei'],
            ['name' => '伊藤 まんが', 'account' => '@ito_manga'],
            ['name' => '渡辺 サンプル', 'account' => '@watanabe_sample'],
            ['name' => '小林 テスト', 'account' => '@kobayashi_test'],
            ['name' => '加藤 デモ', 'account' => '@kato_demo'],
            ['name' => '吉田 例', 'account' => '@yoshida_rei'],
        ];

        $genreSets = [
            ['異世界・ファンタジー', '学園'],
            ['少年・青年', 'スポーツ'],
            ['恋愛', '学園'],
            ['グルメ'],
            ['少女・女性', '恋愛'],
            ['スポーツ', '少年・青年'],
            ['学園', '少年・青年'],
        ];

        $tagSets = [
            ['異世界', '魔法', '学園'],
            ['冒険', '成長', '熱血'],
            ['恋愛', '告白', 'すれ違い'],
            ['料理', 'ごはん', 'ラーメン'],
            ['青春', '部活', '友達'],
            ['バトル', '友情', '成長'],
            ['スポーツ', 'サッカー', '青春'],
        ];

        $demos = [];

        // 既存の固定slug（homeで参照している）だけは残す
        $demos[] = [
            'slug' => 'demo-manga',
            'title' => 'デモ漫画（サンプル）',
            'author' => $authors[0],
            'genres' => $genreSets[0],
            'tags' => $tagSets[0],
            'description' => "表示確認用のデモ作品です。\n複数話が入っています。",
            'chapters' => [
                ['number' => 1, 'title' => 'はじめての投稿', 'pages' => 3],
                ['number' => 2, 'title' => '次の一歩', 'pages' => 3],
            ],
        ];

        // 追加で約50作品
        $count = 50;
        for ($i = 1; $i <= $count; $i++) {
            $idx = $i - 1;
            $slug = sprintf('demo-%03d', $i);
            $author = $authors[$idx % count($authors)];
            $genres = $genreSets[$idx % count($genreSets)];
            $tags = $tagSets[$idx % count($tagSets)];

            $title = sprintf('デモ作品 %02d', $i);
            $desc = "表示確認用のデモ作品です。\nサンプルデータ（自動生成）";

            // 軽めに：だいたい 1〜2話
            $chapters = [
                ['number' => 1, 'title' => '第1話', 'pages' => 3],
            ];
            if ($i % 3 === 0) {
                $chapters[] = ['number' => 2, 'title' => '第2話', 'pages' => 3];
            }

            $demos[] = [
                'slug' => $slug,
                'title' => $title,
                'author' => $author,
                'genres' => $genres,
                'tags' => $tags,
                'description' => $desc,
                'chapters' => $chapters,
            ];
        }

        // コメント用のデモ読者ユーザーを作成
        $commentUsers = [];
        for ($i = 1; $i <= 20; $i++) {
            $email = sprintf('demo_user_%02d@example.com', $i);
            $user = User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => sprintf('デモ読者%02d', $i),
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_admin' => false,
                ]
            );
            $commentUsers[] = $user;
        }

        $commentBodies = [
            'めっちゃ面白い！',
            '続き気になる',
            '絵が好き',
            'この展開いい',
            'ここ泣いた',
            'テンポ最高',
            '次話待ってます',
            'キャラかわいい',
            '熱い',
            '神回',
        ];

        // デモ作者（ログイン用）を複数作成：
        // どれでログインしても「自分の作品」があるように、作品の user_id を作者ユーザーに紐づける。
        // email は demo_author_{account}@example.com（例: demo_author_suzuki_demo@example.com）
        $authorUsers = [];
        foreach ($authors as $a) {
            $account = (string) ($a['account'] ?? '');
            $key = $account !== '' ? $account : (string) ($a['name'] ?? '');
            $emailKey = $account !== '' ? ltrim($account, '@') : 'unknown';
            $email = sprintf('demo_author_%s@example.com', $emailKey);

            $authorUsers[$key] = User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => (string) ($a['name'] ?? 'デモ作者'),
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_admin' => false,
                ]
            );
        }

        // 互換用：従来のデモ作者ログイン（README等で使う想定）
        $legacyDemoAuthor = User::query()->updateOrCreate(
            ['email' => 'demo_author@example.com'],
            [
                'name' => 'デモ作者',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_admin' => false,
            ]
        );

        foreach ($demos as $demo) {
            $slug = $demo['slug'];
            $baseDir = "demo/{$slug}";
            $coverPath = "{$baseDir}/cover.svg";

            $isNumericDemo = (bool) preg_match('/^demo-\d+$/', $slug);
            $demoNo = $isNumericDemo ? (int) substr($slug, 5) : null; // demo-001 -> 1

            // 画像（SVG）を生成して public storage に置く
            $authorName = (string) ($demo['author']['name'] ?? $demo['author_name'] ?? '');
            $authorAccount = (string) ($demo['author']['account'] ?? $demo['author_account'] ?? '');
            $authorKey = $authorAccount !== '' ? $authorAccount : $authorName;
            $authorUser = $authorUsers[$authorKey] ?? $legacyDemoAuthor;
            Storage::disk('public')->put($coverPath, $this->coverSvg($demo['title'], $authorName));

            $manga = Manga::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $authorUser->id,
                    'title' => $demo['title'],
                    'author_name' => $authorName,
                    'author_account' => $authorAccount !== '' ? $authorAccount : null,
                    'genre' => ($demo['genres'][0] ?? null),
                    'genres' => $demo['genres'],
                    'tags' => $demo['tags'],
                    'description' => $demo['description'],
                    'cover_image_path' => $coverPath,
                    'is_published' => true,
                ]
            );

            // そのデモ作品のコメントは毎回同じ形で入れ直す（デモ用途）
            MangaComment::query()->where('manga_id', $manga->id)->delete();

            foreach ($demo['chapters'] as $ch) {
                $chapterNumber = (int) $ch['number'];
                $shouldBeToday = $slug === 'demo-manga'
                    || ($isNumericDemo && $demoNo !== null && $demoNo >= 1 && $demoNo <= 20 && $chapterNumber === 1);

                $publishedAt = $shouldBeToday
                    // 今日の中で少しバラける（必ず「今日」になるように startOfDay 基準）
                    ? now()->startOfDay()->addMinutes(($manga->id + ($chapterNumber * 7)) % (23 * 60))
                    : now()->subDays((($manga->id + $chapterNumber) % 14) + 1);

                $chapter = Chapter::query()->updateOrCreate(
                    ['manga_id' => $manga->id, 'number' => $chapterNumber],
                    [
                        'title' => $ch['title'] ?? null,
                        'is_published' => true,
                        'published_at' => $publishedAt,
                    ]
                );

                $pagesCount = (int) ($ch['pages'] ?? 3);
                for ($i = 1; $i <= $pagesCount; $i++) {
                    $pagePath = sprintf('%s/pages/%03d.svg', $baseDir, (($ch['number'] - 1) * 10) + $i);
                    Storage::disk('public')->put($pagePath, $this->pageSvg($demo['title'], $ch['number'], $ch['title'] ?? null, $i));

                    Page::query()->updateOrCreate(
                        ['chapter_id' => $chapter->id, 'number' => $i],
                        [
                            'image_path' => $pagePath,
                            'width' => 1200,
                            'height' => 1700,
                        ]
                    );
                }

                // 作品分析のデモ用：一部の作品に閲覧/いいねを付与
                // （全件にやると重いので、先頭の10作品 + demo-manga だけ）
                $shouldEngage = ($slug === 'demo-manga') || (preg_match('/^demo-\\d+$/', $slug) && ((int) substr($slug, 5) <= 10));
                if ($shouldEngage && ((int) $chapter->number <= 2)) {
                    DemoEngagement::seedFor($authorUser, $manga, $chapter);
                }

                // 各話にコメントを数件
                $n = ($manga->id + (int) $chapter->number) % 4; // 0..3
                for ($k = 0; $k < $n; $k++) {
                    $u = $commentUsers[($manga->id + $chapter->id + $k) % count($commentUsers)];
                    $body = $commentBodies[($manga->id + $chapter->id + $k) % count($commentBodies)];
                    MangaComment::query()->firstOrCreate(
                        [
                            'manga_id' => $manga->id,
                            'chapter_id' => $chapter->id,
                            'user_id' => $u->id,
                            'body' => $body,
                        ],
                        [
                            'created_at' => now()->subMinutes(($manga->id + $chapter->id + $k) % 600),
                            'updated_at' => now()->subMinutes(($manga->id + $chapter->id + $k) % 600),
                        ]
                    );
                }
            }

            // 作品ページ（manga.show）用のコメントも少し（chapter_id=null）
            $nManga = ($manga->id) % 3; // 0..2
            for ($k = 0; $k < $nManga; $k++) {
                $u = $commentUsers[($manga->id + $k) % count($commentUsers)];
                $body = '作品コメント：' . $commentBodies[($manga->id + $k) % count($commentBodies)];
                MangaComment::query()->firstOrCreate(
                    [
                        'manga_id' => $manga->id,
                        'chapter_id' => null,
                        'user_id' => $u->id,
                        'body' => $body,
                    ],
                    [
                        'created_at' => now()->subMinutes(($manga->id + $k) % 600),
                        'updated_at' => now()->subMinutes(($manga->id + $k) % 600),
                    ]
                );
            }
        }
    }

    private function coverSvg(string $title, string $author): string
    {
        $t = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        $a = htmlspecialchars($author, ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="1700" viewBox="0 0 1200 1700">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#111827"/>
      <stop offset="1" stop-color="#0b1220"/>
    </linearGradient>
  </defs>
  <rect width="1200" height="1700" fill="url(#bg)"/>
  <rect x="70" y="90" width="1060" height="1520" rx="48" fill="#ffffff" opacity="0.06"/>
  <text x="100" y="220" fill="#ffffff" font-size="44" font-family="system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, 'Noto Sans JP', 'Hiragino Sans', sans-serif" opacity="0.9">DEMO COVER</text>
  <text x="100" y="360" fill="#ffffff" font-size="72" font-weight="700" font-family="system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, 'Noto Sans JP', 'Hiragino Sans', sans-serif">$t</text>
  <text x="100" y="450" fill="#ffffff" font-size="36" font-family="system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, 'Noto Sans JP', 'Hiragino Sans', sans-serif" opacity="0.8">$a</text>
  <text x="100" y="1580" fill="#ffffff" font-size="28" font-family="ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, 'Liberation Mono', 'Courier New', monospace" opacity="0.65">1200×1700 SVG (generated)</text>
</svg>
SVG;
    }

    private function pageSvg(string $mangaTitle, int $chapterNumber, ?string $chapterTitle, int $pageNumber): string
    {
        $mt = htmlspecialchars($mangaTitle, ENT_QUOTES, 'UTF-8');
        $ct = htmlspecialchars((string) ($chapterTitle ?? ''), ENT_QUOTES, 'UTF-8');

        $sub = $ct !== '' ? "（{$ct}）" : '';
        $label = "第{$chapterNumber}話{$sub} / {$pageNumber}P";
        $labelEsc = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="1700" viewBox="0 0 1200 1700">
  <rect width="1200" height="1700" fill="#ffffff"/>
  <rect x="60" y="60" width="1080" height="1580" rx="40" fill="#f3f4f6" stroke="#e5e7eb" stroke-width="6"/>
  <text x="120" y="200" fill="#111827" font-size="44" font-family="system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, 'Noto Sans JP', 'Hiragino Sans', sans-serif" opacity="0.9">$mt</text>
  <text x="120" y="280" fill="#374151" font-size="36" font-family="system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, 'Noto Sans JP', 'Hiragino Sans', sans-serif">$labelEsc</text>
  <line x1="120" y1="330" x2="1080" y2="330" stroke="#d1d5db" stroke-width="4"/>
  <text x="600" y="920" text-anchor="middle" fill="#111827" font-size="180" font-weight="700" font-family="ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, 'Liberation Mono', 'Courier New', monospace" opacity="0.18">$pageNumber</text>
  <text x="120" y="1580" fill="#6b7280" font-size="26" font-family="ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, 'Liberation Mono', 'Courier New', monospace">demo svg page</text>
</svg>
SVG;
    }
}

