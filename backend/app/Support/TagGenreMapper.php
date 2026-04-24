<?php

namespace App\Support;

final class TagGenreMapper
{
    /**
     * @var array<int, string>
     */
    public const GENRES = [
        '少年・青年',
        '少女・女性',
        '異世界・ファンタジー',
        '学園',
        '恋愛',
        'スポーツ',
        'グルメ',
    ];

    /**
     * タグ配列からジャンル配列を推測して返す（順序維持・重複なし）
     *
     * @param  array<int, string>  $tags
     * @return array<int, string>
     */
    public static function inferGenres(array $tags): array
    {
        $tags = array_values(array_filter(array_map(static fn ($t) => trim((string) $t), $tags)));

        $genres = [];

        // タグがジャンル名そのものの場合はそのまま採用
        foreach ($tags as $t) {
            if (in_array($t, self::GENRES, true)) {
                $genres[] = $t;
            }
        }

        $rules = [
            '異世界・ファンタジー' => ['異世界', 'ファンタジー', '魔法', '転生', '転移', 'ドラゴン', '冒険'],
            '学園' => ['学園', '学校', '高校', '中学', '青春', '部活'],
            '恋愛' => ['恋愛', 'ラブ', '恋', '片想い', '両想い', '告白'],
            'スポーツ' => ['スポーツ', '野球', 'サッカー', 'バスケ', 'テニス', 'バレー'],
            'グルメ' => ['グルメ', '料理', 'ごはん', '飯', '食', 'ラーメン', 'スイーツ'],
            '少年・青年' => ['少年', '青年', 'バトル', 'アクション', '冒険', '友情', '成長'],
            '少女・女性' => ['少女', '女性', '乙女', '大人女子', 'キレイ', '美容'],
        ];

        foreach ($rules as $genre => $keywords) {
            foreach ($tags as $t) {
                foreach ($keywords as $kw) {
                    if ($t === $kw || mb_strpos($t, $kw) !== false) {
                        $genres[] = $genre;
                        break 3;
                    }
                }
            }
        }

        // 重複排除（順序維持）
        $unique = [];
        foreach ($genres as $g) {
            if (!in_array($g, $unique, true)) {
                $unique[] = $g;
            }
        }

        return $unique;
    }
}

