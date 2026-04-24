<x-public-layout title="作品分析">
    <div
        class="space-y-4"
        x-data="{
            loading: true,
            error: '',
            serverTime: '',
            series: [],
            open: {},
            timer: null,
            async fetchData() {
                this.error = '';
                try {
                    const res = await fetch('{{ route('mypage.analytics.data') }}', {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin',
                    });
                    if (!res.ok) throw new Error('failed');
                    const json = await res.json();
                    this.serverTime = json?.server_time || '';
                    this.series = json?.series || [];
                    this.loading = false;
                } catch (e) {
                    this.loading = false;
                    this.error = '読み込みに失敗しました。';
                }
            },
            start() {
                this.fetchData();
                this.timer = setInterval(() => this.fetchData(), 8000);
            },
            stop() {
                if (this.timer) clearInterval(this.timer);
                this.timer = null;
            },
        }"
        x-init="start()"
        x-on:beforeunload.window="stop()"
    >
        <div class="rounded-lg border bg-white p-4">
            <div class="mt-3" x-show="loading" x-cloak>
                <div class="text-sm text-gray-600">読み込み中…</div>
            </div>
            <div class="mt-3" x-show="!!error" x-cloak>
                <div class="text-sm text-red-600" x-text="error"></div>
            </div>
        </div>

        <template x-if="!loading && !error && (!series || series.length === 0)">
            <div class="rounded-lg border bg-gray-50 p-4 text-sm text-gray-600">
                まだ作品がありません。
            </div>
        </template>

        <div class="grid gap-3">
            <template x-for="m in series" :key="m.id">
                <div class="rounded-lg border bg-white overflow-hidden">
                    <button
                        type="button"
                        class="w-full p-4 text-left hover:bg-gray-50"
                        x-on:click="open[m.id] = !open[m.id]"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-gray-900 truncate" x-text="m.title"></div>
                                <div class="mt-1 text-xs text-gray-500 tabular-nums" x-text="'更新: ' + (m.updated_at || '-')"></div>
                            </div>
                            <div class="shrink-0 text-xs text-gray-500" x-text="open[m.id] ? '▲' : '▼'"></div>
                        </div>

                        <div class="mt-3 grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <div class="rounded-lg border bg-gray-50 p-3">
                                <div class="text-[11px] text-gray-500">読者数</div>
                                <div class="mt-1 text-lg font-semibold tabular-nums text-gray-900" x-text="m.readers"></div>
                            </div>
                            <div class="rounded-lg border bg-gray-50 p-3">
                                <div class="text-[11px] text-gray-500">完読率</div>
                                <div class="mt-1 text-lg font-semibold tabular-nums text-gray-900" x-text="m.completion_rate + '%'"></div>
                                <div class="mt-0.5 text-[11px] text-gray-500" x-text="m.completed + ' / ' + m.readers"></div>
                            </div>
                            <div class="rounded-lg border bg-gray-50 p-3">
                                <div class="text-[11px] text-gray-500">いいね</div>
                                <div class="mt-1 text-lg font-semibold tabular-nums text-gray-900" x-text="m.likes"></div>
                                <div class="mt-0.5 text-[11px] text-gray-500" x-text="'直近1ヶ月 +' + (m.likes_30d || 0)"></div>
                            </div>
                            <div class="rounded-lg border bg-gray-50 p-3">
                                <div class="text-[11px] text-gray-500">コメント</div>
                                <div class="mt-1 text-lg font-semibold tabular-nums text-gray-900" x-text="m.comments"></div>
                                <div class="mt-0.5 text-[11px] text-gray-500" x-text="'直近1ヶ月の閲覧 +' + (m.views_30d || 0)"></div>
                            </div>
                        </div>
                    </button>

                    <div class="border-t bg-white p-4" x-show="open[m.id]" x-cloak>
                        <div class="text-xs font-semibold text-gray-700">話ごと</div>
                        <div class="mt-2 overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-left text-xs text-gray-500">
                                        <th class="py-2 pr-3">話</th>
                                        <th class="py-2 pr-3">サブタイトル</th>
                                        <th class="py-2 pr-3 text-right">読者数</th>
                                        <th class="py-2 pr-3 text-right">完読率</th>
                                        <th class="py-2 pr-3 text-right">いいね</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    <template x-for="ch in (m.chapters || [])" :key="ch.id">
                                        <tr>
                                            <td class="py-2 pr-3 whitespace-nowrap" x-text="'第' + ch.number + '話'"></td>
                                            <td class="py-2 pr-3 min-w-[180px]">
                                                <span class="text-gray-800" x-text="ch.title || '-'"></span>
                                            </td>
                                            <td class="py-2 pr-3 text-right tabular-nums" x-text="ch.readers || 0"></td>
                                            <td class="py-2 pr-3 text-right tabular-nums" x-text="(ch.completion_rate ?? 0) + '%'"></td>
                                            <td class="py-2 pr-3 text-right tabular-nums" x-text="ch.likes || 0"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-2 text-[11px] text-gray-500">
                            ※話ごとの完読率は「第1話の読者を100%」として、どれだけその話まで到達したか（到達率）です。
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</x-public-layout>

