<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $manga->title }} / 第{{ $chapter->number }}話 / ページ追加
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.mangas.chapters.pages.store', [$manga, $chapter]) }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <div>
                            <x-input-label for="number" value="ページ番号（例: 1）" />
                            <x-text-input id="number" name="number" type="number" min="1" class="mt-1 block w-full" :value="old('number')" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('number')" />
                        </div>

                        <div>
                            <x-input-label for="image" value="画像" />
                            <input id="image" name="image" type="file" accept="image/*" class="mt-1 block w-full text-sm" required />
                            <x-input-error class="mt-2" :messages="$errors->get('image')" />
                        </div>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('admin.mangas.chapters.show', [$manga, $chapter]) }}" class="text-sm text-gray-600 hover:underline">戻る</a>
                            <x-primary-button>追加</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
