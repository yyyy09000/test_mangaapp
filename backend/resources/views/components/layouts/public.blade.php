@props(['title' => null, 'showHeader' => true, 'showFooter' => true, 'mainClass' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Manga') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900 min-h-screen flex flex-col">
        @if ($showHeader)
        <header class="border-b bg-white">
            <div class="max-w-6xl mx-auto px-4 py-4 flex flex-nowrap items-center gap-4 relative">
                @php
                    $tabBase = 'flex items-center justify-center text-center font-medium transition flex-1 min-w-0 h-10 rounded-none first:rounded-md last:rounded-md';
                    $tabActive = 'bg-white shadow-sm text-gray-900 font-semibold ring-2 ring-indigo-500 ring-inset';
                    $tabInactive = 'text-gray-600 hover:text-gray-900 hover:bg-white/70';
                    $showHeaderTabs = !request()->routeIs('search') && !request()->routeIs('mypage*');
                    $isSearchPage = request()->routeIs('search');
                    $isMypagePage = request()->routeIs('mypage') || request()->routeIs('mypage.*') || request()->is('mypage/*');
                    $isBookshelfPage = request()->routeIs('mypage.bookshelf') || request()->routeIs('mypage.favorites') || request()->routeIs('mypage.history');
                    $isWorks = request()->routeIs('manga.*') || request()->routeIs('chapter.*');
                    $isAuthor = request()->routeIs('author.*');
                    $isGenre = request()->routeIs('genre.index');
                @endphp

                @if ($showHeaderTabs)
                    <nav class="min-w-0 flex-1">
                        <div class="flex w-full rounded-lg border border-gray-300 bg-gray-100 p-1 min-w-0 divide-x divide-gray-300 overflow-hidden">
                            <a
                                class="{{ $tabBase }} {{ $isWorks ? $tabActive : $tabInactive }}"
                                href="{{ route('manga.index') }}"
                                @if ($isWorks) aria-current="page" @endif
                            >
                                作品
                            </a>
                            <a
                                class="{{ $tabBase }} {{ $isAuthor ? $tabActive : $tabInactive }}"
                                href="{{ route('author.index') }}"
                                @if ($isAuthor) aria-current="page" @endif
                            >
                                作者
                            </a>
                            <a
                                class="{{ $tabBase }} {{ $isGenre ? $tabActive : $tabInactive }}"
                                href="{{ route('genre.index') }}"
                                @if ($isGenre) aria-current="page" @endif
                            >
                                ジャンル
                            </a>
                        </div>
                    </nav>
                @elseif ($isSearchPage)
                    <form method="GET" action="{{ route('search') }}" class="flex-1 min-w-0 flex items-center gap-2">
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="作品を検索"
                            class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300"
                        />
                        <button type="submit" class="h-10 px-3 rounded-lg border border-gray-300 bg-gray-100 text-sm font-medium hover:bg-gray-200">
                            検索
                        </button>
                    </form>
                @else
                    @if ($isBookshelfPage)
                        <nav class="min-w-0 flex-1">
                            <div class="flex w-full rounded-lg border border-gray-300 bg-gray-100 p-1 min-w-0 divide-x divide-gray-300 overflow-hidden">
                                <a
                                    href="{{ route('mypage.bookshelf', ['shelf' => 'favorites', 'tab' => request('tab', 'works')]) }}"
                                    class="{{ $tabBase }} {{ request('shelf', 'favorites') === 'favorites' ? $tabActive : $tabInactive }}"
                                    @if (request('shelf', 'favorites') === 'favorites') aria-current="page" @endif
                                >
                                    お気に入り
                                </a>
                                <a
                                    href="{{ route('mypage.bookshelf', ['shelf' => 'history', 'tab' => request('tab', 'works')]) }}"
                                    class="{{ $tabBase }} {{ request('shelf', 'favorites') === 'history' ? $tabActive : $tabInactive }}"
                                    @if (request('shelf', 'favorites') === 'history') aria-current="page" @endif
                                >
                                    閲覧履歴
                                </a>
                            </div>
                        </nav>
                    @else
                        <div class="flex-1"></div>
                    @endif
                @endif

                <div class="text-sm text-gray-700 flex flex-nowrap items-center gap-4 whitespace-nowrap">
                    @auth
                        @if (auth()->user()->is_admin)
                            <a class="hover:underline" href="{{ route('admin.mangas.index') }}">管理</a>
                            <a class="hover:underline" href="{{ route('dashboard') }}">ダッシュボード</a>
                        @endif
                    @endauth
                </div>

                @if ($isMypagePage && !$isBookshelfPage)
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="text-sm font-semibold text-gray-900">マイページ</div>
                    </div>
                @endif
            </div>
        </header>
        @endif

        <main class="{{ $mainClass ?: 'max-w-6xl mx-auto px-4 py-8 flex-1 w-full' }}">
            {{ $slot }}
        </main>

        @php
            $bottomTabBase = 'flex items-center justify-center text-center font-medium transition flex-1 min-w-0 h-11 rounded-none first:rounded-md last:rounded-md';
            $bottomTabActive = 'bg-white shadow-sm text-gray-900 font-semibold ring-2 ring-indigo-500 ring-inset';
            $bottomTabInactive = 'text-gray-600 hover:text-gray-900 hover:bg-white/70';
            $isHome = request()->routeIs('manga.*') || request()->routeIs('chapter.*') || request()->is('/');
            $isSearch = request()->routeIs('search');
            $isMypage = request()->routeIs('mypage') || request()->routeIs('mypage.*') || request()->is('mypage/*');
        @endphp

        @if ($showFooter)
        <footer class="border-t bg-white">
            <div class="max-w-6xl mx-auto px-4 py-3">
                <nav class="flex w-full rounded-lg border border-gray-300 bg-gray-100 p-1 min-w-0 divide-x divide-gray-300 overflow-hidden">
                    <a
                        href="{{ url('/') }}"
                        class="{{ $bottomTabBase }} {{ $isHome ? $bottomTabActive : $bottomTabInactive }}"
                        @if ($isHome) aria-current="page" @endif
                    >
                        Home
                    </a>
                    <a
                        href="{{ route('search') }}"
                        class="{{ $bottomTabBase }} {{ $isSearch ? $bottomTabActive : $bottomTabInactive }}"
                        @if ($isSearch) aria-current="page" @endif
                    >
                        検索
                    </a>
                    <a
                        href="{{ route('mypage') }}"
                        class="{{ $bottomTabBase }} {{ $isMypage ? $bottomTabActive : $bottomTabInactive }}"
                        @if ($isMypage) aria-current="page" @endif
                    >
                        マイページ
                    </a>
                </nav>
            </div>
        </footer>
        @endif
    </body>
</html>
