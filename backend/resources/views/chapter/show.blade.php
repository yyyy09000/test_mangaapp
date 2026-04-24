<x-public-layout :title="$manga->title . ' 第' . $chapter->number . '話'" :showHeader="false" :showFooter="false" mainClass="max-w-6xl mx-auto px-4 py-6 flex-1 w-full">
    <a
        href="{{ route('manga.show', $manga) }}"
        class="fixed top-4 left-4 z-50 inline-flex h-10 w-10 items-center justify-center rounded-full border bg-white text-gray-900 shadow-sm hover:bg-gray-50"
        aria-label="閉じる"
        title="閉じる"
    >
        ×
    </a>

    <div class="pt-8">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <div class="text-sm text-gray-600">
            <a class="hover:underline" href="{{ route('manga.show', $manga) }}">{{ $manga->title }}</a>
            <span class="mx-1">/</span>
            <span>第{{ $chapter->number }}話</span>
            @if ($chapter->title)
                <span class="text-gray-500">（{{ $chapter->title }}）</span>
            @endif
        </div>
                <h1 class="mt-1 text-xl font-semibold">第{{ $chapter->number }}話</h1>
            </div>

            <div class="shrink-0 flex items-center gap-2">
                @auth
                    <form method="POST" action="{{ route('chapter.likes.toggle', [$manga, $chapter]) }}">
                        @csrf
                        <button type="submit" class="inline-flex h-10 w-10 items-center justify-center rounded-full border bg-white hover:bg-gray-50" aria-label="いいね" title="いいね">
                            @if (!empty($isLiked))
                                <svg viewBox="0 0 20 20" fill="currentColor" class="h-6 w-6 text-rose-600">
                                    <path d="M9.994 18.25c-.252 0-.504-.064-.73-.19C6.66 16.6 2.75 13.98 2.75 9.843 2.75 7.79 4.22 6.25 6.25 6.25c1.08 0 2.06.51 2.72 1.35.66-.84 1.64-1.35 2.72-1.35 2.03 0 3.5 1.54 3.5 3.593 0 4.137-3.91 6.757-6.514 8.217a1.53 1.53 0 0 1-.732.19Z"/>
                                </svg>
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" class="h-6 w-6 text-gray-700">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s-7-4.534-9.5-8.5C.5 8.5 3 6 6 6c1.657 0 3.156.843 4 2 0 0 1.5-2 4-2 3 0 5.5 2.5 3.5 6.5C19 16.466 12 21 12 21z"/>
                                </svg>
                            @endif
                        </button>
                    </form>
                @endauth
                <div class="text-xs text-gray-500 tabular-nums">{{ (int) ($likesCount ?? 0) }}</div>
            </div>
        </div>
    </div>

    <div class="mt-6 space-y-4">
        @forelse ($pages as $page)
            <div class="rounded-lg border bg-white overflow-hidden">
                <img
                    src="{{ asset('storage/' . $page->image_path) }}"
                    alt="page {{ $page->number }}"
                    class="w-full h-auto"
                    loading="lazy"
                />
            </div>
        @empty
            <div class="text-sm text-gray-600">
                ページがありません（管理画面から画像を追加してください）。
            </div>
        @endforelse
    </div>

    <section class="mt-8">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">この話のコメント</h2>
            <div class="text-xs text-gray-500">{{ isset($comments) ? count($comments) : 0 }}件</div>
        </div>

        <div class="mt-3 rounded-lg border bg-white p-4">
            @if (session('status'))
                <div class="mb-3 text-sm text-gray-700">{{ session('status') }}</div>
            @endif

            @auth
                <form method="POST" action="{{ route('chapter.comments.store', [$manga, $chapter]) }}" class="space-y-2">
                    @csrf
                    <textarea
                        name="body"
                        rows="3"
                        maxlength="1000"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300"
                        placeholder="この話にコメントを書く"
                        required
                    >{{ old('body') }}</textarea>
                    @error('body')
                        <div class="text-sm text-red-600">{{ $message }}</div>
                    @enderror
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">
                            送信
                        </button>
                    </div>
                </form>
            @else
                <div class="text-sm text-gray-600">
                    コメントするにはログインしてください。
                </div>
            @endauth
        </div>

        <div class="mt-3 divide-y rounded-lg border bg-white overflow-hidden">
            @forelse (($comments ?? []) as $c)
                <div class="px-4 py-3">
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-sm font-medium text-gray-900 truncate">{{ $c->user?->name ?? 'ユーザー' }}</div>
                            <div class="mt-0.5 text-xs text-gray-500">{{ $c->created_at?->format('Y-m-d H:i') }}</div>
                        </div>
                    </div>
                    <div class="mt-2 text-sm text-gray-800 whitespace-pre-wrap">{{ $c->body }}</div>
                </div>
            @empty
                <div class="px-4 py-4 text-sm text-gray-600">
                    まだコメントがありません。
                </div>
            @endforelse
        </div>
    </section>

    <div class="mt-10 rounded-lg border bg-white p-4">
        <div class="flex justify-center">
            @if ($nextChapter)
                <a
                    href="{{ route('chapter.show', [$manga, $nextChapter]) }}"
                    class="inline-flex items-center justify-center rounded-md bg-gray-900 px-6 py-3 text-sm font-medium text-white hover:bg-gray-800 w-full sm:w-auto"
                >
                    次のページ
                </a>
            @else
                <a
                    href="{{ route('manga.show', $manga) }}"
                    class="inline-flex items-center justify-center rounded-md bg-gray-900 px-6 py-3 text-sm font-medium text-white hover:bg-gray-800 w-full sm:w-auto"
                >
                    作品ページへ
                </a>
            @endif
        </div>

    </div>
</x-public-layout>
