<x-public-layout title="作者">

    @if (!empty($authors) && count($authors))
        @php
            $favoriteAuthorKeySet = array_fill_keys((array) ($favoriteAuthorKeys ?? []), true);
        @endphp
        <div class="grid grid-cols-4 gap-3">
            @foreach ($authors as $author)
                @php
                    $palette = [
                        'bg-indigo-600',
                        'bg-sky-600',
                        'bg-emerald-600',
                        'bg-rose-600',
                        'bg-amber-500',
                        'bg-violet-600',
                        'bg-teal-600',
                        'bg-gray-800',
                    ];
                    $idx = abs(crc32((string) $author->author_name)) % count($palette);
                    $avatarBg = $palette[$idx];
                    $initial = mb_substr((string) $author->author_name, 0, 1);
                    $authorKey = $encodeKey($author->author_name, $author->author_account);
                    $isFav = isset($favoriteAuthorKeySet[$authorKey]);
                @endphp
                <div class="relative rounded-lg border bg-white p-3 hover:bg-gray-50">
                    @auth
                        <form method="POST" action="{{ route('favorites.authors.toggle', $authorKey) }}" class="absolute top-2 right-2 z-10">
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
                        href="{{ route('author.show', $authorKey) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="block"
                    >
                        <div class="flex flex-col items-center text-center gap-2">
                            <div class="h-12 w-12 rounded-full {{ $avatarBg }} text-white flex items-center justify-center font-semibold text-lg">
                                {{ $initial }}
                            </div>
                            <div class="font-medium text-gray-900 leading-snug line-clamp-2">{{ $author->author_name }}</div>
                        </div>
                        @if (!empty($author->works_count))
                            <div class="mt-2 text-[11px] text-gray-500 text-center">{{ $author->works_count }}作品</div>
                        @endif
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-lg border bg-white p-4 text-sm text-gray-700">
            作者情報がありません。
        </div>
    @endif
</x-public-layout>

