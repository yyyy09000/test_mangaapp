<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            作品編集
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
                    <form method="POST" action="{{ route('admin.mangas.update', $manga) }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="title" value="タイトル" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $manga->title)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('title')" />
                        </div>

                        <div>
                            <x-input-label for="slug" value="Slug（任意 / 英数字とハイフン）" />
                            <x-text-input id="slug" name="slug" type="text" class="mt-1 block w-full" :value="old('slug', $manga->slug)" />
                            <p class="mt-1 text-xs text-gray-500">空にすると変更しません。</p>
                            <x-input-error class="mt-2" :messages="$errors->get('slug')" />
                        </div>

                        <div>
                            <x-input-label for="description" value="説明（任意）" />
                            <textarea id="description" name="description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" rows="5">{{ old('description', $manga->description) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                            <div>
                                <x-input-label for="cover" value="表紙画像（任意 / 上書き）" />
                                <input id="cover" name="cover" type="file" accept="image/*" class="mt-1 block w-full text-sm" />
                                <x-input-error class="mt-2" :messages="$errors->get('cover')" />
                            </div>
                            <div>
                                @if ($manga->cover_image_path)
                                    <div class="text-xs text-gray-500 mb-1">現在の表紙</div>
                                    <img class="w-40 aspect-[3/4] object-cover rounded border" src="{{ asset('storage/' . $manga->cover_image_path) }}" alt="{{ $manga->title }}">
                                @else
                                    <div class="text-xs text-gray-500">表紙なし</div>
                                @endif
                            </div>
                        </div>

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" {{ old('is_published', $manga->is_published) ? 'checked' : '' }}>
                            <span class="text-sm text-gray-700">公開する</span>
                        </label>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('admin.mangas.show', $manga) }}" class="text-sm text-gray-600 hover:underline">戻る</a>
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
                            <div class="text-sm text-gray-600">作品と配下の話/ページが削除されます。</div>
                        </div>

                        <form method="POST" action="{{ route('admin.mangas.destroy', $manga) }}" onsubmit="return confirm('本当に削除しますか？');">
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
