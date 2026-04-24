<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoAuthorSeeder extends Seeder
{
    public function run(): void
    {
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

        foreach ($authors as $a) {
            $account = (string) ($a['account'] ?? '');
            $emailKey = $account !== '' ? ltrim($account, '@') : 'unknown';
            $email = sprintf('demo_author_%s@example.com', $emailKey);

            User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => (string) ($a['name'] ?? 'デモ作者'),
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_admin' => false,
                ]
            );
        }

        // 互換用（README等で使う想定）
        User::query()->updateOrCreate(
            ['email' => 'demo_author@example.com'],
            [
                'name' => 'デモ作者',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_admin' => false,
            ]
        );
    }
}

