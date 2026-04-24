<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $manga->title }}
            </h2>

            <div class="flex items-center gap-2">
                <a href="{{ route('manga.show', $manga) }}" class="inline-flex items-center px-4 py-2 bg-white border rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-gray-50">
                    公開ページ
                </a>
                <a href="{{ route('admin.mangas.edit', $manga) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    編集
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="bg-white p-4 shadow-sm sm:rounded-lg text-sm text-gray-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 grid grid-cols-1 sm:grid-cols-[12rem_1fr] gap-6">
                    <div>
                        <div class="aspect-[3/4] rounded border bg-gray-50 overflow-hidden">
                            @if ($manga->cover_image_path)
                                <img class="w-full h-full object-cover" src="{{ asset('storage/' . $manga->cover_image_path) }}" alt="{{ $manga->title }}">
                            @endif
                        </div>
                        <div class="mt-2 text-xs text-gray-600">
                            Slug: <span class="font-mono">{{ $manga->slug }}</span>
                        </div>
                        <div class="mt-1">
                            @if ($manga->is_published)
                                <span class="inline-flex items-center px-2 py-1 rounded bg-green-50 text-green-700 text-xs">公開</span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded bg-gray-100 text-gray-700 text-xs">非公開</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <div class="font-semibold">説明</div>
                        <div class="mt-1 text-sm text-gray-700 whitespace-pre-wrap">
                            {{ $manga->description ?: '（なし）' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center justify-between gap-4">
                        <div class="font-semibold">話一覧</div>
                        <a href="{{ route('admin.mangas.chapters.create', $manga) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            話を追加
                        </a>
                    </div>

                    <div class="mt-4 divide-y rounded border">
                        @forelse ($chapters as $chapter)
                            <div class="px-4 py-3 flex items-center justify-between">
                                <div>
                                    <div class="font-medium">
                                        第{{ $chapter->number }}話
                                        @if ($chapter->title)
                                            <span class="text-gray-600 font-normal">/ {{ $chapter->title }}</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        @if ($chapter->is_published)
                                            公開
                                        @else
                                            非公開
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 text-sm">
                                    <a class="text-indigo-600 hover:underline" href="{{ route('admin.mangas.chapters.show', [$manga, $chapter]) }}">ページ管理</a>
                                    <a class="text-indigo-600 hover:underline" href="{{ route('admin.mangas.chapters.edit', [$manga, $chapter]) }}">編集</a>
                                </div>
                            </div>
                        @empty
                            <div class="px-4 py-3 text-sm text-gray-600">まだ話がありません。</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="text-sm">
                <a class="text-gray-600 hover:underline" href="{{ route('admin.mangas.index') }}">← 作品一覧へ</a>
            </div>
        </div>
    </div>
</x-app-layout>
