<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $manga->title }} / 話作成
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.mangas.chapters.store', $manga) }}" class="space-y-6">
                        @csrf

                        <div>
                            <x-input-label for="number" value="話数（例: 1）" />
                            <x-text-input id="number" name="number" type="number" min="1" class="mt-1 block w-full" :value="old('number')" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('number')" />
                        </div>

                        <div>
                            <x-input-label for="title" value="タイトル（任意）" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" />
                            <x-input-error class="mt-2" :messages="$errors->get('title')" />
                        </div>

                        <div>
                            <x-input-label for="published_at" value="公開日時（任意）" />
                            <x-text-input id="published_at" name="published_at" type="datetime-local" class="mt-1 block w-full" :value="old('published_at')" />
                            <x-input-error class="mt-2" :messages="$errors->get('published_at')" />
                        </div>

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" {{ old('is_published') ? 'checked' : '' }}>
                            <span class="text-sm text-gray-700">公開する</span>
                        </label>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('admin.mangas.show', $manga) }}" class="text-sm text-gray-600 hover:underline">戻る</a>
                            <x-primary-button>作成</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
