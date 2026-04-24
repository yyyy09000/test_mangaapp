<x-public-layout title="漫画を描く" :showHeader="false" :showFooter="false" mainClass="p-0 flex-1 w-full">
    <div class="h-[100dvh] flex flex-col bg-slate-950 text-white" x-data="mangaDraw()">
        <!-- Top bar (即ゾンっぽい: ダーク/最小情報) -->
        <header class="shrink-0 border-b border-white/10 bg-slate-900/80 backdrop-blur">
            <div class="px-3 py-2 flex items-center gap-2">
                <a
                    href="{{ route('mypage.posts') }}"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/15 bg-white/5 text-white hover:bg-white/10"
                    aria-label="閉じる"
                    title="閉じる"
                >
                    ×
                </a>

                <div class="min-w-0 flex-1">
                    <div class="text-sm font-semibold truncate" x-text="title || '無題'">無題</div>
                    <div class="text-[11px] text-white/60 truncate" x-text="'P ' + (pageIndex + 1) + ' / ' + pages.length"></div>
                </div>

                <button
                    type="button"
                    class="inline-flex h-10 items-center justify-center rounded-full border border-white/15 bg-white/5 px-4 text-sm font-medium text-white hover:bg-white/10"
                    x-on:click="saveToApp()"
                >
                    保存
                </button>

                <button
                    type="button"
                    class="inline-flex h-10 items-center justify-center rounded-full bg-white px-4 text-sm font-semibold text-slate-900 hover:bg-white/90 disabled:opacity-50"
                    x-on:click="openSubmitModal()"
                    :disabled="startup.open || submitting"
                >
                    投稿
                </button>
            </div>
        </header>

        <!-- Canvas area -->
        <main class="flex-1 overflow-auto px-3 py-3">
            <div class="mx-auto w-full max-w-[900px]">
                <div class="rounded-2xl border border-white/10 bg-slate-900/30 overflow-hidden shadow-[0_0_0_1px_rgba(255,255,255,0.05)]">
                    <div class="p-2 border-b border-white/10 bg-slate-900/50 flex items-center justify-between">
                        <div class="text-[11px] text-white/70">指/マウスで描けます</div>
                        <div class="text-[11px] text-white/50">横向き推奨</div>
                    </div>
                    <div class="p-3">
                        <canvas
                            x-ref="canvas"
                            class="w-full bg-white rounded-xl border border-black/10 touch-none"
                            style="aspect-ratio: 3 / 4;"
                        ></canvas>
                    </div>
                </div>
            </div>
        </main>

        <!-- Bottom: pages panel + tool dock -->
        <footer class="shrink-0 border-t border-white/10 bg-slate-900/80 backdrop-blur">
            <!-- pages strip -->
            <div class="px-3 pt-2" x-show="showPages" x-cloak>
                <div class="flex items-center gap-2">
                    <div class="text-[11px] text-white/70 shrink-0">ページ</div>
                    <div class="flex-1 overflow-x-auto">
                        <div class="flex items-center gap-2 min-w-max pb-2">
                            <template x-for="(p, idx) in pages" :key="p.id">
                                <button
                                    type="button"
                                    class="relative rounded-xl border overflow-hidden"
                                    :class="idx === pageIndex ? 'border-white/70 ring-2 ring-white/10' : 'border-white/10'"
                                    x-on:click="selectPage(idx)"
                                >
                                    <img :src="p.thumb || ''" alt="" class="h-16 w-12 object-cover bg-white/5" />
                                    <div class="absolute left-1 bottom-1 text-[10px] px-1 rounded bg-black/60 text-white" x-text="idx + 1"></div>
                                    <button
                                        type="button"
                                        class="absolute top-1 right-1 h-6 w-6 rounded-full bg-black/60 text-white hover:bg-black/70"
                                        x-on:click.stop="removePage(idx)"
                                        x-show="pages.length > 1"
                                        aria-label="ページ削除"
                                        title="ページ削除"
                                    >
                                        ×
                                    </button>
                                </button>
                            </template>

                            <button
                                type="button"
                                class="h-16 w-12 rounded-xl border border-dashed border-white/25 text-white/80 hover:bg-white/10"
                                x-on:click="addPage()"
                                aria-label="ページ追加"
                                title="ページ追加"
                            >
                                ＋
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- tool dock -->
            <div class="px-3 py-2 flex items-center gap-2">
                <button
                    type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 bg-white/5 hover:bg-white/10"
                    :class="tool==='pen' ? 'ring-2 ring-white/20' : ''"
                    x-on:click="setTool('pen')"
                    aria-label="ペン"
                    title="ペン"
                >
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20h9" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4 11.5-11.5z" />
                    </svg>
                </button>

                <button
                    type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 bg-white/5 hover:bg-white/10"
                    :class="tool==='eraser' ? 'ring-2 ring-white/20' : ''"
                    x-on:click="setTool('eraser')"
                    aria-label="消しゴム"
                    title="消しゴム"
                >
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 16.5 12.5 7a2 2 0 0 1 2.8 0l5.2 5.2a2 2 0 0 1 0 2.8L15.5 21H7l-4-4.5z" />
                    </svg>
                </button>

                <div class="flex items-center gap-2 px-2">
                    <input type="color" x-model="color" class="h-9 w-10 rounded-lg border border-white/15 bg-white/5 p-1" aria-label="色" />
                </div>

                <button
                    type="button"
                    class="inline-flex h-10 items-center justify-center rounded-xl border border-white/15 bg-white/5 px-3 text-xs font-medium hover:bg-white/10"
                    x-on:click="showSize = !showSize"
                >
                    太さ
                    <span class="ml-2 tabular-nums text-white/70" x-text="size"></span>
                </button>

                <div class="flex-1"></div>

                <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 bg-white/5 hover:bg-white/10" x-on:click="downloadPng()" aria-label="PNG" title="PNG">
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v12" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 10l5 5 5-5" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 21h14" />
                    </svg>
                </button>
                <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 bg-white/5 hover:bg-white/10 disabled:opacity-40" x-on:click="undo()" :disabled="!canUndo" aria-label="取り消し" title="取り消し">
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14 4 9l5-5" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 20a8 8 0 0 0-8-8H4" />
                    </svg>
                </button>
                <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 bg-white/5 hover:bg-white/10 disabled:opacity-40" x-on:click="redo()" :disabled="!canRedo" aria-label="やり直し" title="やり直し">
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 4l5 5-5 5" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 20a8 8 0 0 1 8-8h8" />
                    </svg>
                </button>
                <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 bg-white/5 hover:bg-white/10" x-on:click="clearPage()" aria-label="全消し" title="全消し">
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6h18" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 6V4h8v2" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l1 16h10l1-16" />
                    </svg>
                </button>
                <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 bg-white/5 hover:bg-white/10" x-on:click="togglePages()" aria-label="ページ" title="ページ">
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4h10a2 2 0 0 1 2 2v14H7a2 2 0 0 0-2 2V6a2 2 0 0 1 2-2z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20h12" />
                    </svg>
                </button>
            </div>
        </footer>

        <!-- size popover -->
        <div x-show="showSize" x-cloak class="fixed inset-0 z-50">
            <div class="absolute inset-0 bg-black/60" x-on:click="showSize=false"></div>
            <div class="absolute left-1/2 bottom-24 -translate-x-1/2 w-[min(92vw,420px)] rounded-2xl border border-white/10 bg-slate-900 p-4 shadow-xl">
                <div class="flex items-center justify-between">
                    <div class="text-sm font-semibold">太さ</div>
                    <button type="button" class="text-white/70 hover:text-white" x-on:click="showSize=false">閉じる</button>
                </div>
                <div class="mt-3 flex items-center gap-3">
                    <input type="range" min="1" max="40" step="1" x-model.number="size" class="w-full" />
                    <div class="w-10 text-right tabular-nums text-white/80" x-text="size"></div>
                </div>
            </div>
        </div>

        <!-- start chooser -->
        <div x-show="startup.open" x-cloak class="fixed inset-0 z-50">
            <div class="absolute inset-0 bg-black/70"></div>
            <div class="absolute left-1/2 top-1/2 w-[min(92vw,520px)] -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-white/10 bg-slate-900 p-5 shadow-2xl">
                <div class="text-lg font-semibold">描き始めますか？</div>
                <div class="mt-1 text-sm text-white/70">
                    <span x-show="startup.loading">下書きを読み込み中…</span>
                    <span x-show="!startup.loading">新規で描くか、途中から描くか選んでください。</span>
                </div>

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-xl border border-white/10 bg-white/5 p-4 text-left">
                        <div class="text-sm font-semibold">新規で書く</div>
                        <div class="mt-1 text-xs text-white/70">まっさらなページから開始</div>
                        <div class="mt-3">
                            <label class="block text-xs font-medium text-white/80" for="draft-title">作品名（新規のときだけ）</label>
                            <input
                                id="draft-title"
                                type="text"
                                x-model="startup.titleInput"
                                placeholder="例：即ゾン1話 下書き"
                                class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-white placeholder:text-white/40 focus:outline-none focus:ring-2 focus:ring-white/20"
                            />
                        </div>
                        <button
                            type="button"
                            class="mt-3 inline-flex w-full items-center justify-center rounded-xl bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15"
                            x-on:click="startNew()"
                            :disabled="startup.creating"
                        >
                            <span x-show="!startup.creating">新規で開始</span>
                            <span x-show="startup.creating">作成中…</span>
                        </button>
                    </div>

                    <div class="rounded-xl border border-white/10 bg-white/5 p-4 text-left">
                        <div class="flex items-center justify-between gap-2">
                            <div class="text-sm font-semibold">途中から書く</div>
                            <div class="text-xs text-white/60" x-show="startup.loading">読み込み中…</div>
                        </div>
                        <div class="mt-1 text-xs text-white/70">タイトルで選択できます。</div>

                        <div class="mt-3">
                            <input
                                type="search"
                                x-model="startup.query"
                                placeholder="タイトルで検索"
                                class="w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-white placeholder:text-white/40 focus:outline-none focus:ring-2 focus:ring-white/20"
                            />
                        </div>

                        <div class="mt-3 max-h-56 overflow-auto pr-1 space-y-2">
                            <template x-for="d in filteredDrafts()" :key="d.id">
                                <button
                                    type="button"
                                    class="w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-left hover:bg-white/10"
                                    x-on:click="openDraft(d.id)"
                                >
                                    <div class="text-sm font-semibold truncate" x-text="d.title || '無題'"></div>
                                    <div class="mt-0.5 text-[11px] text-white/60" x-text="d.updated_at || ''"></div>
                                </button>
                            </template>
                            <div class="text-xs text-white/60" x-show="!startup.loading && filteredDrafts().length === 0">
                                下書きがありません。
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex justify-end">
                    <a href="{{ route('mypage.posts') }}" class="text-sm text-white/70 hover:text-white">閉じる</a>
                </div>
            </div>
        </div>

        <!-- toast -->
        <div
            x-show="toast.open"
            x-cloak
            class="fixed left-1/2 top-16 z-50 -translate-x-1/2 rounded-full border border-white/10 bg-black/70 px-4 py-2 text-sm text-white shadow-lg"
            x-text="toast.message"
        ></div>

        <!-- submit modal -->
        <div x-show="submitModal.open" x-cloak class="fixed inset-0 z-50">
            <div class="absolute inset-0 bg-black/70" x-on:click="submitModal.open=false"></div>
            <div class="absolute left-1/2 top-1/2 w-[min(92vw,520px)] -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-white/10 bg-slate-900 p-5 shadow-2xl">
                <div class="text-lg font-semibold">投稿</div>
                <div class="mt-1 text-sm text-white/70">タグを付けて投稿できます。</div>

                <div class="mt-4">
                    <label class="block text-xs font-medium text-white/80" for="submit-series">シリーズ</label>
                    <select
                        id="submit-series"
                        x-model="submitModal.seriesId"
                        x-on:change="
                            if (submitModal.seriesId) {
                                // 既存シリーズに追加する場合：
                                // いま入力していたシリーズ名（作品名）をサブタイトルへ移す
                                const t = (submitModal.seriesTitle || '').trim();
                                const ch = (submitModal.chapterTitle || '').trim();
                                if (t && !ch) submitModal.chapterTitle = t;
                                submitModal.seriesTitle = '';
                                submitModal.tagsInput = '';
                            }
                        "
                        class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-white/20"
                    >
                        <option value="">新規で作る（第1話）</option>
                        @foreach (($mySeries ?? []) as $m)
                            <option value="{{ $m->id }}">既存：{{ $m->title }}</option>
                        @endforeach
                    </select>
                    <div class="mt-1 text-[11px] text-white/60">既存を選ぶと、その作品の「次の話」として追加されます。</div>
                </div>

                <div class="mt-4" x-show="!submitModal.seriesId" x-cloak>
                    <label class="block text-xs font-medium text-white/80" for="submit-series-title">シリーズ名（新規のとき）</label>
                    <input
                        id="submit-series-title"
                        type="text"
                        x-model="submitModal.seriesTitle"
                        placeholder="例：異世界転生マンガ"
                        class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-white placeholder:text-white/40 focus:outline-none focus:ring-2 focus:ring-white/20"
                    />
                    <div class="mt-1 text-[11px] text-white/60">空の場合は下書きのタイトルを使います。</div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-medium text-white/80" for="submit-chapter-title">サブタイトル（任意）</label>
                    <input
                        id="submit-chapter-title"
                        type="text"
                        x-model="submitModal.chapterTitle"
                        placeholder="例：出会い"
                        class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-white placeholder:text-white/40 focus:outline-none focus:ring-2 focus:ring-white/20"
                    />
                </div>

                <div class="mt-4" x-show="!submitModal.seriesId" x-cloak>
                    <label class="block text-xs font-medium text-white/80" for="submit-tags">タグ（複数OK）</label>
                    <input
                        id="submit-tags"
                        type="text"
                        x-model="submitModal.tagsInput"
                        placeholder="例：異世界, 学園, 魔法"
                        class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-white placeholder:text-white/40 focus:outline-none focus:ring-2 focus:ring-white/20"
                    />
                    <div class="mt-1 text-[11px] text-white/60">区切りは「,」「、」「スペース」OK（最大10個）。</div>
                </div>

                <div class="mt-4 rounded-xl border border-white/10 bg-white/5 p-3 text-[11px] text-white/70" x-show="!!submitModal.seriesId" x-cloak>
                    既存シリーズに追加する場合、タグは変更できません（入力不要）。
                </div>

                <div class="mt-5 flex items-center justify-end gap-2">
                    <button type="button" class="inline-flex h-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 px-4 text-sm font-medium text-white hover:bg-white/10" x-on:click="submitModal.open=false">
                        キャンセル
                    </button>
                    <button
                        type="button"
                        class="inline-flex h-10 items-center justify-center rounded-xl bg-white px-4 text-sm font-semibold text-slate-900 hover:bg-white/90 disabled:opacity-50"
                        x-on:click="submitToPosts()"
                        :disabled="submitting"
                    >
                        投稿する
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function mangaDraw() {
            const STORAGE_KEY = 'manga_draw_pages_v1';

            const makeId = () => Math.random().toString(36).slice(2) + Date.now().toString(36);

            return {
                title: '',
                currentDraftId: null,
                pages: [],
                pageIndex: 0,
                tool: 'pen',
                color: '#111827',
                size: 6,
                showPages: true,
                showSize: false,
                startup: {
                    open: true,
                    loading: true,
                    creating: false,
                    titleInput: '',
                    query: '',
                    drafts: [],
                },
                toast: { open: false, message: '' },
                submitting: false,
                submitModal: { open: false, tagsInput: '', seriesId: '', seriesTitle: '', chapterTitle: '' },
                isDrawing: false,
                ctx: null,
                dpr: 1,
                history: [],
                historyIndex: -1,

                get canUndo() { return this.historyIndex > 0; },
                get canRedo() { return this.historyIndex >= 0 && this.historyIndex < this.history.length - 1; },

                init() {
                    // まずは空で初期化（選択後に読み込む）
                    this.pages = [{ id: makeId(), data: null, thumb: null }];
                    this.pageIndex = 0;

                    this.$nextTick(() => {
                        this.setupCanvas();
                        this.renderCurrent();
                        this.pushHistory();
                    });
                    window.addEventListener('resize', () => {
                        this.setupCanvas();
                        this.renderCurrent();
                    });

                    setTimeout(() => { this.detectDrafts(); }, 0);
                },

                setupCanvas() {
                    const canvas = this.$refs.canvas;
                    const rect = canvas.getBoundingClientRect();
                    const cssW = Math.max(10, rect.width);
                    const cssH = Math.max(10, rect.height);

                    this.dpr = window.devicePixelRatio || 1;
                    canvas.width = Math.floor(cssW * this.dpr);
                    canvas.height = Math.floor(cssH * this.dpr);

                    this.ctx = canvas.getContext('2d');
                    this.ctx.setTransform(this.dpr, 0, 0, this.dpr, 0, 0);
                    this.ctx.lineCap = 'round';
                    this.ctx.lineJoin = 'round';

                    // pointer events
                    canvas.onpointerdown = (e) => this.pointerDown(e);
                    canvas.onpointermove = (e) => this.pointerMove(e);
                    canvas.onpointerup = () => this.pointerUp();
                    canvas.onpointercancel = () => this.pointerUp();
                    canvas.onpointerleave = () => this.pointerUp();
                },

                pointerPos(e) {
                    const canvas = this.$refs.canvas;
                    const rect = canvas.getBoundingClientRect();
                    return {
                        x: e.clientX - rect.left,
                        y: e.clientY - rect.top,
                    };
                },

                pointerDown(e) {
                    e.preventDefault();
                    const canvas = this.$refs.canvas;
                    canvas.setPointerCapture?.(e.pointerId);
                    this.isDrawing = true;
                    const { x, y } = this.pointerPos(e);
                    this.ctx.beginPath();
                    this.ctx.moveTo(x, y);
                },

                pointerMove(e) {
                    if (!this.isDrawing) return;
                    e.preventDefault();
                    const { x, y } = this.pointerPos(e);

                    if (this.tool === 'eraser') {
                        this.ctx.globalCompositeOperation = 'destination-out';
                        this.ctx.strokeStyle = 'rgba(0,0,0,1)';
                        this.ctx.lineWidth = Math.max(6, this.size);
                    } else {
                        this.ctx.globalCompositeOperation = 'source-over';
                        this.ctx.strokeStyle = this.color;
                        this.ctx.lineWidth = this.size;
                    }

                    this.ctx.lineTo(x, y);
                    this.ctx.stroke();
                },

                pointerUp() {
                    if (!this.isDrawing) return;
                    this.isDrawing = false;
                    this.ctx.closePath();
                    this.saveCurrent();
                    this.pushHistory();
                },

                setTool(t) {
                    this.tool = t;
                },

                togglePages() {
                    this.showPages = !this.showPages;
                },

                ensurePages() {
                    if (!this.pages.length) {
                        this.pages = [{ id: makeId(), data: null, thumb: null }];
                        this.pageIndex = 0;
                    }
                },

                selectPage(idx) {
                    this.saveCurrent();
                    this.pageIndex = idx;
                    this.history = [];
                    this.historyIndex = -1;
                    this.renderCurrent();
                    this.pushHistory();
                },

                addPage() {
                    this.saveCurrent();
                    this.pages.push({ id: makeId(), data: null, thumb: null });
                    this.pageIndex = this.pages.length - 1;
                    this.history = [];
                    this.historyIndex = -1;
                    this.clearCanvas();
                    this.saveAll();
                    this.pushHistory();
                },

                removePage(idx) {
                    if (this.pages.length <= 1) return;
                    this.saveCurrent();
                    this.pages.splice(idx, 1);
                    this.pageIndex = Math.min(this.pageIndex, this.pages.length - 1);
                    this.history = [];
                    this.historyIndex = -1;
                    this.renderCurrent();
                    this.saveAll();
                    this.pushHistory();
                },

                clearCanvas() {
                    const canvas = this.$refs.canvas;
                    this.ctx.save();
                    this.ctx.setTransform(1, 0, 0, 1, 0, 0);
                    this.ctx.clearRect(0, 0, canvas.width, canvas.height);
                    this.ctx.restore();
                },

                renderCurrent() {
                    this.ensurePages();
                    this.clearCanvas();
                    const p = this.pages[this.pageIndex];
                    if (!p?.data) return;
                    const img = new Image();
                    img.onload = () => {
                        this.clearCanvas();
                        // canvasはCSSサイズ基準で描く（transform済）
                        const canvas = this.$refs.canvas;
                        const w = canvas.getBoundingClientRect().width;
                        const h = canvas.getBoundingClientRect().height;
                        this.ctx.drawImage(img, 0, 0, w, h);
                    };
                    img.src = p.data;
                },

                snapshot() {
                    // CSSサイズで書き出す（px）
                    const canvas = this.$refs.canvas;
                    const w = canvas.getBoundingClientRect().width;
                    const h = canvas.getBoundingClientRect().height;
                    const out = document.createElement('canvas');
                    out.width = Math.floor(w);
                    out.height = Math.floor(h);
                    const octx = out.getContext('2d');
                    octx.fillStyle = '#ffffff';
                    octx.fillRect(0, 0, out.width, out.height);
                    octx.drawImage(canvas, 0, 0, out.width, out.height);
                    return out.toDataURL('image/png');
                },

                saveCurrent() {
                    this.ensurePages();
                    const data = this.snapshot();
                    const p = this.pages[this.pageIndex];
                    p.data = data;
                    p.thumb = data;
                    this.saveAll();
                },

                saveAll() {
                    try {
                        localStorage.setItem(STORAGE_KEY, JSON.stringify({
                            title: this.title || '',
                            pages: this.pages,
                            pageIndex: this.pageIndex,
                            savedAt: Date.now(),
                        }));
                    } catch (e) {}
                },

                load() {
                    try {
                        const raw = localStorage.getItem(STORAGE_KEY);
                        if (!raw) {
                            this.pages = [{ id: makeId(), data: null, thumb: null }];
                            this.pageIndex = 0;
                            return;
                        }
                        const parsed = JSON.parse(raw);
                        this.pages = parsed?.pages?.length ? parsed.pages : [{ id: makeId(), data: null, thumb: null }];
                        this.pageIndex = Math.min(parsed?.pageIndex ?? 0, this.pages.length - 1);
                    } catch (e) {
                        this.pages = [{ id: makeId(), data: null, thumb: null }];
                        this.pageIndex = 0;
                    }
                },

                csrf() {
                    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                },

                showToast(message) {
                    this.toast.message = message;
                    this.toast.open = true;
                    clearTimeout(this._toastTimer);
                    this._toastTimer = setTimeout(() => { this.toast.open = false; }, 1400);
                },

                async detectDrafts() {
                    try {
                        this.startup.loading = true;
                        const res = await fetch("{{ route('mypage.draw.drafts') }}", {
                            headers: { 'Accept': 'application/json' },
                            credentials: 'same-origin',
                        });
                        if (!res.ok) throw new Error('failed');
                        const json = await res.json();
                        this.startup.drafts = (json?.drafts || []).map(d => ({
                            id: d.id,
                            title: d.title,
                            updated_at: d.updated_at,
                        }));
                        this.startup.loading = false;
                        this.startup.open = true;
                    } catch (e) {
                        this.startup.loading = false;
                        this.startup.open = true;
                    }
                },

                filteredDrafts() {
                    const q = (this.startup.query || '').trim().toLowerCase();
                    const arr = this.startup.drafts || [];
                    if (!q) return arr;
                    return arr.filter(d => (d.title || '').toLowerCase().includes(q));
                },

                async startNew() {
                    try {
                        this.startup.creating = true;
                        const res = await fetch("{{ route('mypage.draw.drafts.create') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrf(),
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify({ title: (this.startup.titleInput || '').trim() }),
                        });
                        if (!res.ok) {
                            this.startup.creating = false;
                            this.showToast('作成に失敗しました');
                            return;
                        }
                        const json = await res.json();
                        this.currentDraftId = json.id;
                        this.title = (json.title || this.startup.titleInput || '').trim();
                        this.pages = json?.draft?.pages?.length ? json.draft.pages : [{ id: makeId(), data: null, thumb: null }];
                        this.pageIndex = Math.min(json?.draft?.pageIndex ?? 0, this.pages.length - 1);
                        this.history = [];
                        this.historyIndex = -1;
                        this.startup.open = false;
                        this.startup.creating = false;
                        this.$nextTick(() => {
                            this.setupCanvas();
                            this.renderCurrent();
                            this.pushHistory();
                        });
                        this.saveAll();
                        this.showToast('新規で開始しました');
                    } catch (e) {
                        this.startup.creating = false;
                        this.showToast('作成に失敗しました');
                    }
                },

                async openDraft(id) {
                    try {
                        const res = await fetch(`{{ url('/mypage/draw/drafts') }}/${id}`, {
                            headers: { 'Accept': 'application/json' },
                            credentials: 'same-origin',
                        });
                        if (!res.ok) {
                            this.showToast('読み込みに失敗しました');
                            return;
                        }
                        const json = await res.json();
                        const d = json.draft || {};
                        this.currentDraftId = json.id;
                        this.title = (json.title || d.title || '').trim();
                        this.pages = d?.pages?.length ? d.pages : [{ id: makeId(), data: null, thumb: null }];
                        this.pageIndex = Math.min(d?.pageIndex ?? 0, this.pages.length - 1);
                        this.history = [];
                        this.historyIndex = -1;
                        this.startup.open = false;
                        this.$nextTick(() => {
                            this.setupCanvas();
                            this.renderCurrent();
                            this.pushHistory();
                        });
                        this.saveAll();
                        this.showToast('下書きを開きました');
                    } catch (e) {
                        this.showToast('読み込みに失敗しました');
                    }
                },

                async saveToApp() {
                    try {
                        if (!this.currentDraftId) {
                            this.showToast('先に新規/途中からを選んでください');
                            return;
                        }
                        this.saveCurrent();
                        const payload = {
                            title: (this.title || '').trim(),
                            pageIndex: this.pageIndex,
                            pages: this.pages.map(p => ({
                                id: p.id,
                                data: p.data || null,
                                thumb: p.thumb || null,
                            })),
                        };

                        const res = await fetch(`{{ url('/mypage/draw/drafts') }}/${this.currentDraftId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrf(),
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify(payload),
                        });

                        if (!res.ok) {
                            this.showToast('保存に失敗しました');
                            return;
                        }

                        this.showToast('このアプリに保存しました');
                    } catch (e) {
                        this.showToast('保存に失敗しました');
                    }
                },

                async submitToPosts() {
                    if (this.startup.open) return;
                    if (!this.currentDraftId) {
                        this.showToast('先に新規/途中からを選んでください');
                        return;
                    }
                    try {
                        this.submitting = true;
                        await this.saveToApp();

                        const res = await fetch(`{{ url('/mypage/draw/drafts') }}/${this.currentDraftId}/submit`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrf(),
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify({
                                tags_input: (this.submitModal.tagsInput || '').trim(),
                                series_id: (this.submitModal.seriesId || '') ? Number(this.submitModal.seriesId) : null,
                                series_title: (this.submitModal.seriesTitle || '').trim(),
                                chapter_title: (this.submitModal.chapterTitle || '').trim(),
                            }),
                        });

                        if (!res.ok) {
                            const json = await res.json().catch(() => null);
                            this.showToast(json?.message || '投稿に失敗しました');
                            this.submitting = false;
                            return;
                        }

                        window.location.href = "{{ route('mypage.posts') }}";
                    } catch (e) {
                        this.showToast('投稿に失敗しました');
                        this.submitting = false;
                    }
                },

                openSubmitModal() {
                    if (this.startup.open) return;
                    if (!this.currentDraftId) {
                        this.showToast('先に新規/途中からを選んでください');
                        return;
                    }
                    this.submitModal.tagsInput = '';
                    this.submitModal.seriesId = '';
                    this.submitModal.seriesTitle = (this.title || '').trim();
                    this.submitModal.chapterTitle = '';
                    this.submitModal.open = true;
                },

                pushHistory() {
                    const snap = this.snapshot();
                    // redoを捨てる
                    if (this.historyIndex < this.history.length - 1) {
                        this.history = this.history.slice(0, this.historyIndex + 1);
                    }
                    this.history.push(snap);
                    this.historyIndex = this.history.length - 1;
                },

                undo() {
                    if (!this.canUndo) return;
                    this.historyIndex -= 1;
                    this.applyHistory();
                },

                redo() {
                    if (!this.canRedo) return;
                    this.historyIndex += 1;
                    this.applyHistory();
                },

                applyHistory() {
                    const snap = this.history[this.historyIndex];
                    if (!snap) return;
                    const p = this.pages[this.pageIndex];
                    p.data = snap;
                    p.thumb = snap;
                    this.renderCurrent();
                    this.saveAll();
                },

                clearPage() {
                    this.clearCanvas();
                    this.saveCurrent();
                    this.pushHistory();
                },

                downloadPng() {
                    this.saveCurrent();
                    const p = this.pages[this.pageIndex];
                    if (!p?.data) return;
                    const a = document.createElement('a');
                    a.href = p.data;
                    a.download = `manga-page-${this.pageIndex + 1}.png`;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                },
            }
        }
    </script>
</x-public-layout>

