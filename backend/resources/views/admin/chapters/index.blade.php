<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $manga->title }} / 話一覧
            </h2>

            <a href="{{ route('admin.mangas.chapters.create', $manga) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                話を追加
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="divide-y rounded border">
                        @forelse ($chapters as $chapter)
                            <div class="px-4 py-3 flex items-center justify-between">
                                <div class="font-medium">第{{ $chapter->number }}話</div>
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
                <a class="text-gray-600 hover:underline" href="{{ route('admin.mangas.show', $manga) }}">← 作品へ戻る</a>
            </div>
        </div>
    </div>
</x-app-layout>
