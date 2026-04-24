<x-public-layout title="投稿">
    <div class="space-y-6">
        @if (session('status'))
            <div class="rounded-lg border bg-white p-4 text-sm text-gray-700">
                {{ session('status') }}
            </div>
        @endif

        <div class="rounded-lg border bg-white p-4">
            <div class="text-sm font-semibold text-gray-900">漫画を投稿</div>

            <div class="mt-4 rounded-lg border bg-gray-50 p-3">
                <div class="flex items-center justify-between gap-3">
                    <div class="text-sm font-medium text-gray-900">漫画を描くアプリ</div>
                </div>

                @php
                    $drawApps = [
                        [
                            'name' => 'CLIP STUDIO PAINT',
                            'icon' => 'https://play-lh.googleusercontent.com/ee8GjOdx7E-lS3BBKz13LNFjTiq_SS0Ag-NpyHUJLS3iWKbGRDXhtXZz6E1TNTWX7JM=s128-rw',
                            'ios' => [
                                'web' => 'https://apps.apple.com/jp/app/clip-studio-paint/id1262985592',
                                'app' => 'itms-apps://apps.apple.com/app/id1262985592',
                            ],
                            'android' => [
                                'web' => 'https://play.google.com/store/apps/details?id=jp.co.celsys.clipstudiopaint.googleplay&hl=ja&gl=JP',
                                'app' => 'market://details?id=jp.co.celsys.clipstudiopaint.googleplay',
                            ],
                        ],
                        [
                            'name' => 'MediBang Paint',
                            'icon' => 'https://play-lh.googleusercontent.com/8e4_oZqTz-L1xdz-eYfDp58LN4Z77kbTwKnvmWUI0Cg5s3mmEOtQ4et0f4sDqHzhHkF9=s128-rw',
                            'ios' => [
                                'web' => 'https://apps.apple.com/jp/app/medibang-paint-drawing-art/id1003588804',
                                'app' => 'itms-apps://apps.apple.com/app/id1003588804',
                            ],
                            'android' => [
                                'web' => 'https://play.google.com/store/apps/details?id=com.medibang.android.paint.tablet&hl=ja&gl=JP',
                                'app' => 'market://details?id=com.medibang.android.paint.tablet',
                            ],
                        ],
                        [
                            'name' => 'ibis Paint X',
                            'icon' => 'https://play-lh.googleusercontent.com/QcfhlXm32JDnj3WM2-TSL78ad99x4slovX4OzCSLSPU3uRN-mGXpKyM_yeXiewhz0Lk=s128-rw',
                            'ios' => [
                                'web' => 'https://apps.apple.com/jp/app/ibis-paint-x/id450722833',
                                'app' => 'itms-apps://apps.apple.com/app/id450722833',
                            ],
                            'android' => [
                                'web' => 'https://play.google.com/store/apps/details?id=jp.ne.ibis.ibispaintx.app&hl=ja&gl=JP',
                                'app' => 'market://details?id=jp.ne.ibis.ibispaintx.app',
                            ],
                        ],
                        [
                            'name' => 'JUMP PAINT',
                            'icon' => 'https://play-lh.googleusercontent.com/xO25zQbtK5eUstiPwxUN9s3DPpEwHZTprChK1ttUq6BKM879U8xPlOnYWBdkOassQw=s128-rw',
                            'ios' => [
                                'web' => 'https://apps.apple.com/jp/app/jump-paint-by-medibang/id1230936997',
                                'app' => 'itms-apps://apps.apple.com/app/id1230936997',
                            ],
                            'android' => [
                                'web' => 'https://play.google.com/store/apps/details?id=com.medibang.android.jumppaint&hl=ja&gl=JP',
                                'app' => 'market://details?id=com.medibang.android.jumppaint',
                            ],
                        ],
                    ];
                @endphp

                <div
                    class="mt-3 grid grid-cols-3 sm:grid-cols-5 gap-3"
                    x-data="{
                        platform() {
                            const ua = navigator.userAgent || '';
                            if (/iPhone|iPad|iPod/i.test(ua)) return 'ios';
                            if (/Android/i.test(ua)) return 'android';
                            return 'other';
                        },
                        openStore(app) {
                            const p = this.platform();
                            const iosUrl = app?.ios?.web;
                            const iosApp = app?.ios?.app;
                            const andWeb = app?.android?.web;
                            const andMarket = app?.android?.app;

                            if (p === 'ios') {
                                // まずApp Storeアプリを試し、ダメならWeb
                                if (iosApp) window.location.href = iosApp;
                                if (iosUrl) setTimeout(() => { window.location.href = iosUrl; }, 400);
                                return;
                            }
                            if (p === 'android') {
                                // まずPlayストアアプリを試し、ダメならWeb
                                if (andMarket) window.location.href = andMarket;
                                if (andWeb) setTimeout(() => { window.location.href = andWeb; }, 400);
                                return;
                            }

                            // PCなどは両方選べるようにする
                            if (iosUrl) return window.open(iosUrl, '_blank', 'noopener,noreferrer');
                            if (andWeb) return window.open(andWeb, '_blank', 'noopener,noreferrer');
                        },
                    }"
                >
                    @foreach ($drawApps as $app)
                        <button
                            type="button"
                            class="group rounded-lg border bg-white p-3 hover:bg-gray-50 text-left"
                            x-on:click="openStore(@js($app))"
                        >
                            <div class="flex flex-col items-center gap-2">
                                <div class="h-12 w-12 rounded-2xl bg-white flex items-center justify-center shadow-sm overflow-hidden border">
                                    <img
                                        src="{{ $app['icon'] }}"
                                        alt="{{ $app['name'] }}"
                                        class="h-full w-full object-cover"
                                        loading="lazy"
                                        referrerpolicy="no-referrer"
                                        onerror="this.style.display='none'; this.parentElement.classList.add('bg-gray-100');"
                                    />
                                </div>
                                <div class="text-[11px] leading-tight text-gray-900 text-center line-clamp-2">
                                    {{ $app['name'] }}
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-3">
                <a
                    href="{{ route('mypage.draw') }}"
                    class="inline-flex w-full items-center justify-center rounded-md bg-gray-900 px-3 py-2 text-sm font-medium text-white hover:bg-gray-800"
                >
                    漫画を描く
                </a>
            </div>

            <form
                method="POST"
                action="{{ route('mypage.posts.store') }}"
                enctype="multipart/form-data"
                class="mt-4 space-y-4"
                x-data="{
                    mode: '{{ old('upload_type', 'photos') }}',
                    title: @js(old('title') ?? ''),
                    seriesId: @js(old('series_id') ?? ''),
                    seriesMap: @js(collect($mySeries ?? [])->mapWithKeys(fn($m) => [(string) $m->id => (string) $m->title])),
                    get isExistingSeries() {
                        const id = String(this.seriesId || '');
                        return !!id && !!(this.seriesMap && this.seriesMap[id]);
                    },
                    syncTitle() {
                        const id = String(this.seriesId || '');
                        if (id && this.seriesMap?.[id]) {
                            this.title = this.seriesMap[id];
                        }
                    }
                }"
                x-init="syncTitle()"
            >
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-900" for="title">シリーズ名</label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        x-model="title"
                        x-on:focus="syncTitle()"
                        :readonly="isExistingSeries"
                        class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300"
                        required
                    />
                    <div class="mt-1 text-xs text-gray-500" x-show="isExistingSeries" x-cloak>既存シリーズを選ぶと自動で入ります（編集できません）。</div>
                    @error('title')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-900" for="series_id">シリーズ</label>
                    <select
                        id="series_id"
                        name="series_id"
                        x-model="seriesId"
                        x-on:change="syncTitle()"
                        class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300"
                    >
                        <option value="">新規で作る（第1話）</option>
                        @foreach (($mySeries ?? []) as $m)
                            <option value="{{ $m->id }}" @selected((string) old('series_id') === (string) $m->id)>
                                既存：{{ $m->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('series_id')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                    <div class="mt-1 text-xs text-gray-500">既存シリーズを選ぶと、その作品の「次の話」として追加されます。</div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-900" for="chapter_title">サブタイトル（任意）</label>
                    <input
                        id="chapter_title"
                        name="chapter_title"
                        type="text"
                        value="{{ old('chapter_title') }}"
                        placeholder="例：出会い"
                        class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300"
                    />
                    @error('chapter_title')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div x-show="!isExistingSeries" x-cloak>
                    <label class="block text-sm font-medium text-gray-900" for="tags_input">タグ（複数OK）</label>
                    <input
                        id="tags_input"
                        name="tags_input"
                        type="text"
                        value="{{ old('tags_input') }}"
                        placeholder="例：異世界, 学園, 魔法"
                        class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300"
                    />
                    @error('tags_input')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                    <div class="mt-1 text-xs text-gray-500">区切りは「,」「、」「スペース」OK（最大10個）。</div>
                </div>

                <div x-show="isExistingSeries" x-cloak class="rounded-lg border bg-gray-50 p-3 text-xs text-gray-600">
                    既存シリーズに追加する場合、タグは変更できません（入力不要）。
                </div>

                <div>
                    <div class="text-sm font-medium text-gray-900">投稿方法</div>
                    <div class="mt-2 flex items-center gap-4 text-sm">
                        <label class="inline-flex items-center gap-2">
                            <input type="radio" name="upload_type" value="photos" x-model="mode" @checked(old('upload_type', 'photos') === 'photos') />
                            <span>写真</span>
                        </label>
                        <label class="inline-flex items-center gap-2">
                            <input type="radio" name="upload_type" value="file" x-model="mode" @checked(old('upload_type') === 'file') />
                            <span>ファイル</span>
                        </label>
                    </div>
                    @error('upload_type')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div x-show="mode === 'photos'" x-cloak>
                    <label class="block text-sm font-medium text-gray-900" for="photos">写真（複数選択OK）</label>
                    <input
                        id="photos"
                        name="photos[]"
                        type="file"
                        accept="image/*"
                        multiple
                        class="mt-1 block w-full text-sm"
                    />
                    @error('photos')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                    @error('photos.*')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div x-show="mode === 'file'" x-cloak>
                    <label class="block text-sm font-medium text-gray-900" for="file">ファイル（PDF / ZIP）</label>
                    <input
                        id="file"
                        name="file"
                        type="file"
                        accept="application/pdf,application/zip"
                        class="mt-1 block w-full text-sm"
                    />
                    @error('file')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                    <div class="mt-1 text-xs text-gray-500">PDFまたはZIPでアップロードしてください。</div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">
                        投稿する
                    </button>
                </div>
            </form>
        </div>

        <div class="rounded-lg border bg-white overflow-hidden">
            <div class="px-4 py-3 border-b">
                <div class="text-sm font-semibold text-gray-900">投稿履歴</div>
            </div>

            @if (!empty($seriesGroups) && count($seriesGroups))
                <div class="divide-y">
                    @foreach ($seriesGroups as $group)
                        <details class="px-4 py-3 group">
                            <summary class="list-none cursor-pointer select-none">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="font-medium text-gray-900 truncate">
                                            {{ $group['series_title'] ?? '無題' }}
                                        </div>
                                        <div class="mt-0.5 text-xs text-gray-500">
                                            {{ count($group['items'] ?? []) }} 件
                                            <span class="mx-1">/</span>
                                            タップで開く
                                        </div>
                                    </div>
                                    <div class="shrink-0 text-xs text-gray-500 group-open:rotate-180 transition">
                                        ▼
                                    </div>
                                </div>
                            </summary>

                            <div class="mt-3 space-y-2">
                                @foreach (($group['items'] ?? []) as $row)
                                    @php
                                        /** @var \App\Models\MangaSubmission $submission */
                                        $submission = $row['submission'];
                                        $chapterNumber = $row['chapter_number'] ?? null;
                                        $submissionTags = $submission->tags;
                                        $submissionTags = array_values(array_filter((array) $submissionTags));
                                        $submissionGenres = $submission->genres;
                                        if (empty($submissionGenres) && !empty($submission->genre)) {
                                            $submissionGenres = [$submission->genre];
                                        }
                                        $submissionGenres = array_values(array_filter((array) $submissionGenres));
                                    @endphp

                                    <div class="rounded-lg border bg-gray-50 p-3">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <div class="text-sm font-medium text-gray-900 truncate">
                                                    @if ($chapterNumber)
                                                        第{{ $chapterNumber }}話
                                                        @if (!empty($row['chapter']?->title))
                                                            ：{{ $row['chapter']->title }}
                                                        @endif
                                                    @else
                                                        投稿
                                                    @endif
                                                </div>
                                                <div class="mt-0.5 text-xs text-gray-500">
                                                    {{ $submission->created_at?->format('Y-m-d H:i') }}
                                                    @if (!empty($submissionTags))
                                                        <span class="mx-1">/</span>
                                                        {{ implode('・', $submissionTags) }}
                                                    @endif
                                                    @if (!empty($submissionGenres))
                                                        <span class="mx-1">/</span>
                                                        ジャンル：{{ implode('・', $submissionGenres) }}
                                                    @endif
                                                    <span class="mx-1">/</span>
                                                    {{ $submission->upload_type === 'photos' ? '写真' : 'ファイル' }}
                                                    <span class="mx-1">/</span>
                                                    {{ $submission->status }}
                                                </div>
                                            </div>

                                            <div class="shrink-0">
                                                <button
                                                    type="button"
                                                    class="inline-flex items-center justify-center rounded-md border bg-white px-3 py-2 text-xs font-medium text-gray-900 hover:bg-gray-100"
                                                    x-data
                                                    x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-submission-{{ $submission->id }}')"
                                                >
                                                    削除
                                                </button>
                                            </div>
                                        </div>

                                        @if (!empty($submission->files))
                                            <div class="mt-2 text-sm text-gray-700">
                                                @if ($submission->upload_type === 'photos')
                                                    @php
                                                        $photos = $submission->files['photos'] ?? [];
                                                    @endphp
                                                    <div class="flex flex-wrap gap-2">
                                                        @foreach (array_slice($photos, 0, 6) as $path)
                                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($path) }}" target="_blank" class="inline-flex items-center rounded-md border bg-white px-2 py-1 text-xs hover:bg-gray-100">
                                                                画像
                                                            </a>
                                                        @endforeach
                                                        @if (count($photos) > 6)
                                                            <div class="text-xs text-gray-500">他 {{ count($photos) - 6 }} 件</div>
                                                        @endif
                                                    </div>
                                                @else
                                                    @php
                                                        $filePath = $submission->files['file'] ?? null;
                                                    @endphp
                                                    @if ($filePath)
                                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($filePath) }}" target="_blank" class="inline-flex items-center rounded-md border bg-white px-2 py-1 text-xs hover:bg-gray-100">
                                                            ファイルを開く
                                                        </a>
                                                    @endif
                                                @endif
                                            </div>
                                        @endif

                                        <x-modal name="confirm-delete-submission-{{ $submission->id }}" focusable>
                                            <div class="p-6">
                                                <h2 class="text-lg font-medium text-gray-900">削除しますか？</h2>
                                                <div class="mt-2 text-sm text-gray-600">
                                                    削除すると、この投稿で作った「話（チャプター）」が消えます（画像も削除されます）。
                                                </div>
                                                <div class="mt-6 flex justify-end gap-3">
                                                    <x-secondary-button x-on:click="$dispatch('close')">キャンセル</x-secondary-button>
                                                    <form method="POST" action="{{ route('mypage.posts.destroy', $submission) }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <x-primary-button type="submit">削除する</x-primary-button>
                                                    </form>
                                                </div>
                                            </div>
                                        </x-modal>
                                    </div>
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                </div>
            @else
                <div class="px-4 py-4 text-sm text-gray-600">
                    まだ投稿がありません。
                </div>
            @endif
        </div>
    </div>
</x-public-layout>

