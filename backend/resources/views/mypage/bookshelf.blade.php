<x-public-layout title="本棚">
    @php
        $shelf = request()->string('shelf')->toString() ?: 'favorites';
        $shelf = in_array($shelf, ['favorites', 'history'], true) ? $shelf : 'favorites';

        $tab = request()->string('tab')->toString() ?: 'works';
        $tab = in_array($tab, ['works', 'authors'], true) ? $tab : 'works';

        $tabBase = 'flex items-center justify-center text-center font-medium transition flex-1 min-w-0 h-10 rounded-none first:rounded-md last:rounded-md';
        $tabActive = 'bg-white shadow-sm text-gray-900 font-semibold ring-2 ring-indigo-500 ring-inset';
        $tabInactive = 'text-gray-600 hover:text-gray-900 hover:bg-white/70';

        // 将来コントローラから渡す場合に備えて、棚ごとの変数も拾えるようにしておく
        $works = $shelf === 'favorites'
            ? ($favoriteMangas ?? $mangas ?? null)
            : ($historyEntries ?? $historyMangas ?? $mangas ?? null);
        $authorsList = $shelf === 'favorites'
            ? ($favoriteAuthors ?? $authors ?? null)
            : ($historyAuthors ?? $authors ?? null);
    @endphp

    <div class="rounded-lg border bg-white p-4">
        <nav class="min-w-0">
            <div class="flex w-full rounded-lg border border-gray-300 bg-gray-100 p-1 min-w-0 divide-x divide-gray-300 overflow-hidden">
                <a
                    href="{{ route('mypage.bookshelf', ['shelf' => $shelf, 'tab' => 'works']) }}"
                    class="{{ $tabBase }} {{ $tab === 'works' ? $tabActive : $tabInactive }}"
                    @if ($tab === 'works') aria-current="page" @endif
                >
                    作品
                </a>
                <a
                    href="{{ route('mypage.bookshelf', ['shelf' => $shelf, 'tab' => 'authors']) }}"
                    class="{{ $tabBase }} {{ $tab === 'authors' ? $tabActive : $tabInactive }}"
                    @if ($tab === 'authors') aria-current="page" @endif
                >
                    作者
                </a>
            </div>
        </nav>

        <div class="mt-4">
            @if ($tab === 'works')
                @if (isset($works) && count($works))
                    <div class="divide-y rounded-lg border bg-white overflow-hidden">
                        @foreach ($works as $row)
                            <div class="px-4 py-3">
                                @php
                                    $isHistoryEntry = is_object($row) && ($row instanceof \App\Models\MangaHistory);
                                    $manga = $isHistoryEntry ? $row->manga : $row;

                                    $title = $manga->title ?? $manga['title'] ?? '（タイトル未設定）';
                                    $authorName = $manga->author_name ?? $manga['author_name'] ?? null;

                                    $historyChapter = $isHistoryEntry ? ($row->chapter ?? null) : null;
                                    $firstChapter = $manga->firstPublishedChapter ?? null;
                                    $linkChapter = $historyChapter ?: $firstChapter;
                                    $toChapter = !empty($linkChapter);
                                @endphp
                                <a
                                    href="{{ $toChapter ? route('chapter.show', [$manga, $linkChapter]) : route('manga.show', $manga) }}"
                                    class="font-medium text-gray-900 hover:underline"
                                    @if ($toChapter) target="_blank" rel="noopener noreferrer" @endif
                                >
                                    {{ $title }}
                                </a>
                                @if (!empty($manga->author_name ?? $manga['author_name'] ?? null))
                                    <div class="text-sm text-gray-600">{{ $manga->author_name ?? $manga['author_name'] }}</div>
                                @endif

                                @if ($isHistoryEntry)
                                    <div class="mt-1 text-xs text-gray-500">
                                        @if (!empty($historyChapter?->number))
                                            最後に読んだ話：第{{ $historyChapter->number }}話
                                            @if (!empty($historyChapter?->title))
                                                （{{ $historyChapter->title }}）
                                            @endif
                                        @endif
                                        @if (!empty($row->last_read_at))
                                            <span class="mx-1">/</span>
                                            {{ $row->last_read_at->format('Y-m-d H:i') }}
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-lg border bg-gray-50 p-4 text-sm text-gray-600">
                        {{ $shelf === 'favorites' ? 'お気に入り（作品）はまだありません。' : '閲覧履歴（作品）はまだありません。' }}
                    </div>
                @endif
            @else
                @if (isset($authorsList) && count($authorsList))
                    <div class="divide-y rounded-lg border bg-white overflow-hidden">
                        @foreach ($authorsList as $author)
                            <div class="px-4 py-3">
                                @php
                                    $name = $author->author_name ?? $author->name ?? $author['name'] ?? '（作者名未設定）';
                                    $key = $author->author_key ?? null;
                                @endphp
                                @if ($key)
                                    <a href="{{ route('author.show', $key) }}" target="_blank" rel="noopener noreferrer" class="font-medium text-gray-900 hover:underline">
                                        {{ $name }}
                                    </a>
                                @else
                                    <div class="font-medium text-gray-900">{{ $name }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-lg border bg-gray-50 p-4 text-sm text-gray-600">
                        {{ $shelf === 'favorites' ? 'お気に入り（作者）はまだありません。' : '閲覧履歴（作者）はまだありません。' }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-public-layout>

