<x-public-layout title="お気に入り">
    @php
        $tab = request()->string('tab')->toString() ?: 'works';
        $tab = in_array($tab, ['works', 'authors'], true) ? $tab : 'works';
        $tabBase = 'flex items-center justify-center text-center font-medium transition flex-1 min-w-0 h-10 rounded-none first:rounded-md last:rounded-md';
        $tabActive = 'bg-white shadow-sm text-gray-900 font-semibold ring-2 ring-indigo-500 ring-inset';
        $tabInactive = 'text-gray-600 hover:text-gray-900 hover:bg-white/70';
    @endphp

    <div class="rounded-lg border bg-white p-4">
        <nav class="min-w-0">
            <div class="flex w-full rounded-lg border border-gray-300 bg-gray-100 p-1 min-w-0 divide-x divide-gray-300 overflow-hidden">
                <a
                    href="{{ route('mypage.favorites', ['tab' => 'works']) }}"
                    class="{{ $tabBase }} {{ $tab === 'works' ? $tabActive : $tabInactive }}"
                    @if ($tab === 'works') aria-current="page" @endif
                >
                    作品
                </a>
                <a
                    href="{{ route('mypage.favorites', ['tab' => 'authors']) }}"
                    class="{{ $tabBase }} {{ $tab === 'authors' ? $tabActive : $tabInactive }}"
                    @if ($tab === 'authors') aria-current="page" @endif
                >
                    作者
                </a>
            </div>
        </nav>

        <div class="mt-4">
            @if ($tab === 'works')
                @if (isset($mangas) && count($mangas))
                    <div class="divide-y rounded-lg border bg-white overflow-hidden">
                        @foreach ($mangas as $manga)
                            <div class="px-4 py-3">
                                <div class="font-medium text-gray-900">{{ $manga->title ?? $manga['title'] ?? '（タイトル未設定）' }}</div>
                                @if (!empty($manga->author_name ?? $manga['author_name'] ?? null))
                                    <div class="text-sm text-gray-600">{{ $manga->author_name ?? $manga['author_name'] }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-lg border bg-gray-50 p-4 text-sm text-gray-600">
                        お気に入り（作品）はまだありません。
                    </div>
                @endif
            @else
                @if (isset($authors) && count($authors))
                    <div class="divide-y rounded-lg border bg-white overflow-hidden">
                        @foreach ($authors as $author)
                            <div class="px-4 py-3">
                                <div class="font-medium text-gray-900">{{ $author->name ?? $author['name'] ?? '（作者名未設定）' }}</div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-lg border bg-gray-50 p-4 text-sm text-gray-600">
                        お気に入り（作者）はまだありません。
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-public-layout>

