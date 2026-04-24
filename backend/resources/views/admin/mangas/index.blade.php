<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                作品管理
            </h2>

            <a href="{{ route('admin.mangas.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                新規作成
            </a>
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
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="text-left text-gray-600">
                                <tr class="border-b">
                                    <th class="py-2 pr-4">ID</th>
                                    <th class="py-2 pr-4">タイトル</th>
                                    <th class="py-2 pr-4">Slug</th>
                                    <th class="py-2 pr-4">公開</th>
                                    <th class="py-2 pr-4"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse ($mangas as $manga)
                                    <tr>
                                        <td class="py-2 pr-4 text-gray-500">{{ $manga->id }}</td>
                                        <td class="py-2 pr-4 font-medium">
                                            <a class="hover:underline" href="{{ route('admin.mangas.show', $manga) }}">{{ $manga->title }}</a>
                                        </td>
                                        <td class="py-2 pr-4 text-gray-600">{{ $manga->slug }}</td>
                                        <td class="py-2 pr-4">
                                            @if ($manga->is_published)
                                                <span class="inline-flex items-center px-2 py-1 rounded bg-green-50 text-green-700">公開</span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-1 rounded bg-gray-100 text-gray-700">非公開</span>
                                            @endif
                                        </td>
                                        <td class="py-2 pr-4 text-right whitespace-nowrap">
                                            <a class="text-indigo-600 hover:underline" href="{{ route('admin.mangas.edit', $manga) }}">編集</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-6 text-gray-600" colspan="5">まだ作品がありません。</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
