<x-public-layout title="マイページ">
    @php
        $user = auth()->user();
        $coins = (int) (($user?->coins ?? $user?->coin) ?? 0);
    @endphp
    @php
        $items = [
            [
                'title' => '投稿',
                'route' => 'mypage.posts',
            ],
            [
                'title' => '本棚',
                'route' => 'mypage.bookshelf',
            ],
            [
                'title' => '作品分析',
                'route' => 'mypage.analytics',
            ],
            [
                'title' => 'アカウント設定',
                'route' => 'mypage.settings',
            ],
        ];
    @endphp

    <div class="rounded-lg border bg-white p-4 mb-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="inline-flex items-center gap-2">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-yellow-50 text-yellow-600">
                    <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5" aria-hidden="true">
                        <path d="M10 2.25c-3.866 0-7 1.746-7 3.9s3.134 3.9 7 3.9 7-1.746 7-3.9-3.134-3.9-7-3.9Zm0 10.2c-3.866 0-7-1.746-7-3.9v2.25c0 2.154 3.134 3.9 7 3.9s7-1.746 7-3.9V8.55c0 2.154-3.134 3.9-7 3.9Zm0 4.05c-3.866 0-7-1.746-7-3.9v2.25c0 2.154 3.134 3.9 7 3.9s7-1.746 7-3.9V12.6c0 2.154-3.134 3.9-7 3.9Z" />
                    </svg>
                </span>
                <div class="text-2xl font-semibold text-gray-900 tabular-nums">
                    {{ number_format($coins) }}
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2 sm:flex sm:gap-2">
                <a href="{{ route('mypage.coins.purchase') }}"
                    class="inline-flex items-center justify-center rounded-md bg-gray-900 px-3 py-2 text-sm font-medium text-white hover:bg-gray-800">
                    購入ページ
                </a>
                <a href="{{ route('mypage.coins.free') }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50">
                    無料コインゲット
                </a>
            </div>
        </div>
    </div>

    <div class="rounded-lg border bg-white overflow-hidden mb-4">
        <div class="flex items-center justify-between gap-3 px-4 py-3 border-b">
            <div class="text-sm font-semibold text-gray-900">自分の作品</div>
        </div>

        @if (!empty($myMangas) && $myMangas->count() > 0)
            <div class="divide-y">
                @foreach ($myMangas as $m)
                    <div class="flex items-center justify-between gap-3 px-4 py-3">
                        <div class="min-w-0">
                            <div class="text-sm font-medium text-gray-900 truncate">
                                {{ $m->title }}
                            </div>
                            <div class="mt-0.5 text-xs text-gray-500">
                                @if ($m->is_published && !empty($m->slug))
                                    公開中
                                @else
                                    非公開
                                @endif
                                ・全{{ (int) ($m->chapters_count ?? 0) }}話（公開{{ (int) ($m->published_chapters_count ?? 0) }}話）
                                ・更新: {{ $m->updated_at?->format('Y-m-d') ?? '-' }}
                            </div>
                        </div>

                        <div class="shrink-0 flex items-center gap-2">
                            @if ($m->is_published && !empty($m->slug))
                                <a href="{{ route('manga.show', $m) }}"
                                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-900 hover:bg-gray-50">
                                    見る
                                </a>
                            @endif
                            <a href="{{ route('mypage.posts') }}"
                                class="inline-flex items-center justify-center rounded-md bg-gray-900 px-3 py-1.5 text-xs font-medium text-white hover:bg-gray-800">
                                管理
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-4 py-4 text-sm text-gray-600">
                まだ作品がありません。
            </div>
        @endif
    </div>

    <div class="rounded-lg border bg-white divide-y overflow-hidden">
        @foreach ($items as $item)
            <a href="{{ route($item['route']) }}" class="flex items-center justify-between gap-3 px-4 py-4 hover:bg-gray-50">
                <div class="font-medium text-gray-900">{{ $item['title'] }}</div>
                <div class="text-gray-400">
                    <svg viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L10.94 10 7.23 6.29a.75.75 0 1 1 1.06-1.06l4.24 4.24a.75.75 0 0 1 0 1.06l-4.24 4.24a.75.75 0 0 1-1.06.02Z" clip-rule="evenodd" />
                    </svg>
                </div>
            </a>
        @endforeach
    </div>
</x-public-layout>

