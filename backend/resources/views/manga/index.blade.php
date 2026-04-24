<x-public-layout title="作品一覧">

    @php
        $cardClass = 'group block rounded-lg border bg-white overflow-hidden hover:shadow-sm transition';
        $favoriteMangaSet = array_fill_keys((array) ($favoriteMangaIds ?? []), true);
    @endphp

    @if (($q ?? '') !== '')
        <div class="mt-6 text-sm text-gray-600">
            「{{ $q }}」の検索結果：{{ $mangas->count() }}件
        </div>
    @endif

    <section class="mt-6">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">今日の更新</h2>
        </div>

        @php
            // 「複数の作品」を出すため、同一作品が重複する場合は最新の1件だけにする
            $todayWorks = ($todayUpdatedChapters ?? collect())->unique('manga_id')->values();

            // 時間によって順番を少し入れ替える（毎時）
            $seed = (int) now()->format('H');
            if ($todayWorks->count() > 1) {
                $shift = $seed % $todayWorks->count();
                $todayWorks = $todayWorks->slice($shift)->concat($todayWorks->take($shift))->values();
            }
        @endphp

        <div class="mt-3 flex items-center justify-between">
            <div class="text-sm font-semibold text-gray-900">更新された作品</div>
            <div class="text-xs text-gray-500">{{ $todayWorks->count() }}件</div>
        </div>

        <div class="mt-3 -mx-4 px-4 overflow-x-auto">
            <div class="flex gap-3 min-w-max pb-2">
                @forelse ($todayWorks as $chapter)
                    @php
                        $manga = $chapter->manga;
                        $isFav = !empty($manga?->id) && isset($favoriteMangaSet[$manga->id]);
                    @endphp
                    <div class="{{ $cardClass }} shrink-0 w-24 sm:w-32 md:w-40 relative">
                        @auth
                            <form method="POST" action="{{ route('favorites.mangas.toggle', $manga) }}" class="absolute top-2 right-2 z-10">
                                @csrf
                                <button type="submit" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/95 border shadow-sm hover:bg-white" aria-label="お気に入り" title="お気に入り">
                                    @if ($isFav)
                                        <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5 text-rose-600">
                                            <path d="M9.994 18.25c-.252 0-.504-.064-.73-.19C6.66 16.6 2.75 13.98 2.75 9.843 2.75 7.79 4.22 6.25 6.25 6.25c1.08 0 2.06.51 2.72 1.35.66-.84 1.64-1.35 2.72-1.35 2.03 0 3.5 1.54 3.5 3.593 0 4.137-3.91 6.757-6.514 8.217a1.53 1.53 0 0 1-.732.19Z"/>
                                        </svg>
                                    @else
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" class="h-5 w-5 text-gray-700">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s-7-4.534-9.5-8.5C.5 8.5 3 6 6 6c1.657 0 3.156.843 4 2 0 0 1.5-2 4-2 3 0 5.5 2.5 3.5 6.5C19 16.466 12 21 12 21z"/>
                                        </svg>
                                    @endif
                                </button>
                            </form>
                        @endauth

                        <a
                            href="{{ route('chapter.show', [$manga, $chapter]) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="block"
                        >
                            <div class="aspect-[4/5] bg-gray-100">
                                @if ($manga?->cover_image_path)
                                    <img
                                        src="{{ asset('storage/' . $manga->cover_image_path) }}"
                                        alt="{{ $manga->title }}"
                                        class="w-full h-full object-cover group-hover:scale-[1.01] transition"
                                        loading="lazy"
                                    />
                                @endif
                            </div>
                            <div class="p-3">
                                <div class="font-medium leading-snug truncate">{{ $manga->title }}</div>
                                @if ($manga->author_name)
                                    <div class="text-xs text-gray-600 mt-1 line-clamp-1">
                                        {{ $manga->author_name }}
                                        @if ($manga->author_account)
                                            <span class="text-gray-400">/</span>
                                            <span class="text-gray-600">{{ $manga->author_account }}</span>
                                        @endif
                                    </div>
                                @endif
                                <div class="mt-1 text-xs text-gray-600 line-clamp-1">
                                    第{{ $chapter->number }}話
                                    @if ($chapter->title)
                                        <span class="text-gray-500">/ {{ $chapter->title }}</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="text-sm text-gray-600">
                        今日更新された話がありません。
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="mt-10">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">新作</h2>
        </div>

        <div class="mt-3 -mx-4 px-4 overflow-x-auto">
            <div class="flex gap-4 min-w-max pb-2">
                @forelse ($newMangas as $manga)
                    @php
                        $isFav = isset($favoriteMangaSet[$manga->id]);
                    @endphp
                    <div class="{{ $cardClass }} shrink-0 w-24 sm:w-32 md:w-40 relative">
                        @auth
                            <form method="POST" action="{{ route('favorites.mangas.toggle', $manga) }}" class="absolute top-2 right-2 z-10">
                                @csrf
                                <button type="submit" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/95 border shadow-sm hover:bg-white" aria-label="お気に入り" title="お気に入り">
                                    @if ($isFav)
                                        <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5 text-rose-600">
                                            <path d="M9.994 18.25c-.252 0-.504-.064-.73-.19C6.66 16.6 2.75 13.98 2.75 9.843 2.75 7.79 4.22 6.25 6.25 6.25c1.08 0 2.06.51 2.72 1.35.66-.84 1.64-1.35 2.72-1.35 2.03 0 3.5 1.54 3.5 3.593 0 4.137-3.91 6.757-6.514 8.217a1.53 1.53 0 0 1-.732.19Z"/>
                                        </svg>
                                    @else
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" class="h-5 w-5 text-gray-700">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s-7-4.534-9.5-8.5C.5 8.5 3 6 6 6c1.657 0 3.156.843 4 2 0 0 1.5-2 4-2 3 0 5.5 2.5 3.5 6.5C19 16.466 12 21 12 21z"/>
                                        </svg>
                                    @endif
                                </button>
                            </form>
                        @endauth

                        <a
                            href="{{ route('manga.show', $manga) }}"
                            class="block"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <div class="aspect-[4/5] bg-gray-100">
                                @if ($manga->cover_image_path)
                                    <img
                                        src="{{ asset('storage/' . $manga->cover_image_path) }}"
                                        alt="{{ $manga->title }}"
                                        class="w-full h-full object-cover group-hover:scale-[1.01] transition"
                                        loading="lazy"
                                    />
                                @endif
                            </div>
                            <div class="p-3">
                                <div class="font-medium leading-snug truncate">{{ $manga->title }}</div>
                                @if ($manga->author_name)
                                    <div class="text-xs text-gray-600 mt-1 line-clamp-1">
                                        {{ $manga->author_name }}
                                        @if ($manga->author_account)
                                            <span class="text-gray-400">/</span>
                                            <span class="text-gray-600">{{ $manga->author_account }}</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="text-sm text-gray-600">
                        公開中の作品がありません。
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="mt-10">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">人気急上昇</h2>
        </div>

        <div class="mt-3 -mx-4 px-4 overflow-x-auto">
            <div class="flex gap-4 min-w-max pb-2">
                @forelse ($trendingMangas as $manga)
                    @php
                        $isFav = isset($favoriteMangaSet[$manga->id]);
                    @endphp
                    <div class="{{ $cardClass }} shrink-0 w-24 sm:w-32 md:w-40 relative">
                        @auth
                            <form method="POST" action="{{ route('favorites.mangas.toggle', $manga) }}" class="absolute top-2 right-2 z-10">
                                @csrf
                                <button type="submit" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/95 border shadow-sm hover:bg-white" aria-label="お気に入り" title="お気に入り">
                                    @if ($isFav)
                                        <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5 text-rose-600">
                                            <path d="M9.994 18.25c-.252 0-.504-.064-.73-.19C6.66 16.6 2.75 13.98 2.75 9.843 2.75 7.79 4.22 6.25 6.25 6.25c1.08 0 2.06.51 2.72 1.35.66-.84 1.64-1.35 2.72-1.35 2.03 0 3.5 1.54 3.5 3.593 0 4.137-3.91 6.757-6.514 8.217a1.53 1.53 0 0 1-.732.19Z"/>
                                        </svg>
                                    @else
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" class="h-5 w-5 text-gray-700">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s-7-4.534-9.5-8.5C.5 8.5 3 6 6 6c1.657 0 3.156.843 4 2 0 0 1.5-2 4-2 3 0 5.5 2.5 3.5 6.5C19 16.466 12 21 12 21z"/>
                                        </svg>
                                    @endif
                                </button>
                            </form>
                        @endauth

                        <a
                            href="{{ route('manga.show', $manga) }}"
                            class="block"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <div class="aspect-[4/5] bg-gray-100">
                                @if ($manga->cover_image_path)
                                    <img
                                        src="{{ asset('storage/' . $manga->cover_image_path) }}"
                                        alt="{{ $manga->title }}"
                                        class="w-full h-full object-cover group-hover:scale-[1.01] transition"
                                        loading="lazy"
                                    />
                                @endif
                            </div>
                            <div class="p-3">
                                <div class="font-medium leading-snug truncate">{{ $manga->title }}</div>
                                @if ($manga->author_name)
                                    <div class="text-xs text-gray-600 mt-1 line-clamp-1">
                                        {{ $manga->author_name }}
                                        @if ($manga->author_account)
                                            <span class="text-gray-400">/</span>
                                            <span class="text-gray-600">{{ $manga->author_account }}</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="text-sm text-gray-600">
                        データがありません。
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</x-public-layout>
