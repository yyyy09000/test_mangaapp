<x-public-layout title="ジャンル">
    <div class="flex items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold">ジャンル</h1>
        </div>
    </div>

    @php
        $cardClass = 'group block rounded-lg border bg-white overflow-hidden hover:shadow-sm transition shrink-0 w-32 sm:w-40 md:w-44';
        $favoriteMangaSet = array_fill_keys((array) ($favoriteMangaIds ?? []), true);
    @endphp

    @if (!empty($genres) && count($genres))
        @foreach ($genres as $genre)
            <section class="mt-8">
                <h2 class="text-lg font-semibold">{{ $genre }}</h2>

                <div class="mt-3 -mx-4 px-4 overflow-x-auto">
                    <div class="flex gap-4 min-w-max pb-2">
                        @foreach (($mangasByGenre[$genre] ?? collect()) as $manga)
                            @php
                                $firstChapter = $manga->firstPublishedChapter;
                                $toFirst = !empty($firstChapter);
                                $isFav = isset($favoriteMangaSet[$manga->id]);
                            @endphp
                            <div class="{{ $cardClass }} relative">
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
                                    href="{{ $toFirst ? route('chapter.show', [$manga, $firstChapter]) : route('manga.show', $manga) }}"
                                    class="block"
                                    @if ($toFirst) target="_blank" rel="noopener noreferrer" @endif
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
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endforeach
    @else
        <div class="mt-6 rounded-lg border bg-white p-4 text-sm text-gray-700">公開中の作品がありません。</div>
    @endif
</x-public-layout>

