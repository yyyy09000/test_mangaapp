<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $manga->title }} / 第{{ $chapter->number }}話
            </h2>

            <div class="flex items-center gap-2">
                <a href="{{ route('chapter.show', [$manga, $chapter]) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-4 py-2 bg-white border rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-gray-50">
                    公開ページ
                </a>
                <a href="{{ route('admin.mangas.chapters.edit', [$manga, $chapter]) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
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
                <div class="p-6 text-gray-900">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <div class="font-semibold">ページ一覧</div>
                            <div class="text-sm text-gray-600">画像は `storage/app/public` に保存されます。</div>
                        </div>
                        <a href="{{ route('admin.mangas.chapters.pages.create', [$manga, $chapter]) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            ページを追加
                        </a>
                    </div>

                    <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-4">
                        @forelse ($pages as $page)
                            <div class="rounded border bg-white overflow-hidden">
                                <div class="aspect-[3/4] bg-gray-50">
                                    <img class="w-full h-full object-cover" src="{{ asset('storage/' . $page->image_path) }}" alt="page {{ $page->number }}">
                                </div>
                                <div class="p-2 text-xs flex items-center justify-between">
                                    <div>p{{ $page->number }}</div>
                                    <form method="POST" action="{{ route('admin.mangas.chapters.pages.destroy', [$manga, $chapter, $page]) }}" onsubmit="return confirm('このページを削除しますか？');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-700 hover:underline" type="submit">削除</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-sm text-gray-600">
                                まだページがありません。
                            </div>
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
