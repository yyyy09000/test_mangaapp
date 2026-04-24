<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $manga->title }} / 第{{ $chapter->number }}話 編集
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="bg-white p-4 shadow-sm sm:rounded-lg text-sm text-gray-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.mangas.chapters.update', [$manga, $chapter]) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="number" value="話数" />
                            <x-text-input id="number" name="number" type="number" min="1" class="mt-1 block w-full" :value="old('number', $chapter->number)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('number')" />
                        </div>

                        <div>
                            <x-input-label for="title" value="タイトル（任意）" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $chapter->title)" />
                            <x-input-error class="mt-2" :messages="$errors->get('title')" />
                        </div>

                        <div>
                            <x-input-label for="published_at" value="公開日時（任意）" />
                            <x-text-input
                                id="published_at"
                                name="published_at"
                                type="datetime-local"
                                class="mt-1 block w-full"
                                :value="old('published_at', optional($chapter->published_at)->format('Y-m-d\\TH:i'))"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('published_at')" />
                        </div>

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" {{ old('is_published', $chapter->is_published) ? 'checked' : '' }}>
                            <span class="text-sm text-gray-700">公開する</span>
                        </label>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('admin.mangas.chapters.show', [$manga, $chapter]) }}" class="text-sm text-gray-600 hover:underline">戻る</a>
                            <x-primary-button>更新</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="font-semibold text-red-700">削除</div>
                            <div class="text-sm text-gray-600">話と配下のページが削除されます。</div>
                        </div>

                        <form method="POST" action="{{ route('admin.mangas.chapters.destroy', [$manga, $chapter]) }}" onsubmit="return confirm('本当に削除しますか？');">
                            @csrf
                            @method('DELETE')
                            <x-danger-button>削除する</x-danger-button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
