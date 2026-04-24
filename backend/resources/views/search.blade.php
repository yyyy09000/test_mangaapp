<x-public-layout title="検索">
    @php
        // iPhone幅でカードが大きくなりすぎないように固定幅にする
        $cardClass = 'group block rounded-lg border bg-white overflow-hidden hover:shadow-sm transition w-32 sm:w-36 md:w-40';
    @endphp

    <section>
        <h2 class="text-lg font-semibold">作品</h2>
        <div class="mt-2 text-sm text-gray-600">
            @if ($q !== '')
                「{{ $q }}」の検索結果：{{ $mangas->count() }}件
            @else
                検索してください。
            @endif
        </div>

        <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 justify-items-center">
            @forelse ($mangas as $manga)
                <a href="{{ route('manga.show', $manga) }}" class="{{ $cardClass }}">
                    <div class="aspect-[3/4] bg-gray-100">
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
                        <div class="font-medium leading-snug">{{ $manga->title }}</div>
                    </div>
                </a>
            @empty
                <div class="col-span-full text-sm text-gray-600">
                    該当する作品がありません。
                </div>
            @endforelse
        </div>
    </section>

    <section class="mt-10">
        <h2 class="text-lg font-semibold">作者</h2>
        <div class="mt-3 rounded-lg border bg-white p-4 text-sm text-gray-600">
            @if (!empty($authors))
                <div class="flex flex-wrap gap-2">
                    @foreach ($authors as $author)
                        <span class="px-3 py-1 rounded-full border bg-gray-50">{{ $author }}</span>
                    @endforeach
                </div>
            @else
                該当する作者がありません（作者情報は未対応）。
            @endif
        </div>
    </section>
</x-public-layout>

