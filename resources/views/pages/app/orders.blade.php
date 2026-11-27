<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($categories = \App\Support\PrData::categories())
    @php($stages = \App\Support\PrData::stages())
    <div x-data="ordersPage()">
        <x-app.page-header title="orders.title" subtitle="orders.subtitle" />

        {{-- Filter bar --}}
        <div class="surface-card mb-5 flex flex-col gap-3 rounded-xl border p-3 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><x-icon name="search" :size="16" /></span>
                <input x-model="query" @input="page = 1" :placeholder="$t('common.search')"
                    class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2 pl-9 pr-3 text-sm text-body" />
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <select x-model="stage" @change="page = 1" class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                    <option value="" x-text="$t('orders.filterStage') + ': ' + $t('common.all')"></option>
                    @foreach ($stages as $s)<option value="{{ $s['id'] }}" x-text="$t('stages.{{ $s['nameKey'] }}')"></option>@endforeach
                </select>
                <select x-model="category" @change="page = 1" class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                    <option value="" x-text="$t('orders.filterCategory') + ': ' + $t('common.all')"></option>
                    @foreach ($categories as $c)<option value="{{ $c['id'] }}" x-text="$t('categories.{{ $c['nameKey'] }}')"></option>@endforeach
                </select>
                <select x-model="days" @change="page = 1" class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                    <option value="" x-text="$t('orders.periodAll')"></option>
                    <option value="30" x-text="$t('orders.period30')"></option>
                    <option value="90" x-text="$t('orders.period90')"></option>
                </select>
            </div>
        </div>

        {{-- Table --}}
        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('orders.code')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('orders.client')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('orders.product')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('orders.stage')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('orders.deadline')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('orders.total')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="o in paged" :key="o.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td class="px-5 py-3 font-medium text-brand-600 dark:text-brand-400" x-text="o.code"></td>
                                <td class="px-5 py-3 text-muted" x-text="$store.print.clientName(o.clientId)"></td>
                                <td class="px-5 py-3"><span class="line-clamp-1 text-body" x-text="o.items[0]?.name"></span></td>
                                <td class="px-5 py-3"><x-print.stage-pill stage="o.stage" size="sm" /></td>
                                <td class="px-5 py-3 text-muted" x-text="$date(o.deadline)"></td>
                                <td class="px-5 py-3 font-semibold text-heading" x-text="$currency(o.total)"></td>
                                <td class="px-5 py-3 text-right">
                                    <button type="button" @click="drawerId = o.id"
                                        class="inline-flex items-center gap-1 rounded-lg border border-themed px-3 py-1.5 text-xs font-medium text-body transition hover:border-brand-300 hover:text-brand-600">
                                        <x-icon name="eye" :size="14" /> <span x-text="$t('orders.view')"></span>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <template x-if="filtered.length === 0">
                            <tr><td colspan="7" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('orders.empty')"></td></tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm" x-show="totalPages > 1">
                <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page === 1" class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-50" x-text="$t('common.previous')"></button>
                <span class="text-muted" x-text="page + ' / ' + totalPages"></span>
                <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages" class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-50" x-text="$t('common.next')"></button>
            </div>
        </div>

        <x-print.order-drawer />
    </div>

    @push('scripts')
        <script>
            function ordersPage() {
                return {
                    query: '', stage: '', category: '', days: '', page: 1, pageSize: 10,
                    drawerId: null,
                    closeDrawer() { this.drawerId = null; },
                    get filtered() {
                        let out = [...$store.print.orders];
                        const q = this.query.trim().toLowerCase();
                        if (q) out = out.filter(o => o.code.toLowerCase().includes(q) || o.items.some(it => it.name.toLowerCase().includes(q)));
                        if (this.stage) out = out.filter(o => o.stage === this.stage);
                        if (this.category) out = out.filter(o => o.items.some(it => it.category === this.category));
                        if (this.days) {
                            const cutoff = Date.now() - Number(this.days) * 86400000;
                            out = out.filter(o => +new Date(o.createdAt) >= cutoff);
                        }
                        return out.sort((a, b) => +new Date(b.createdAt) - +new Date(a.createdAt));
                    },
                    get totalPages() { return Math.max(1, Math.ceil(this.filtered.length / this.pageSize)); },
                    get paged() {
                        const p = Math.min(this.page, this.totalPages);
                        return this.filtered.slice((p - 1) * this.pageSize, p * this.pageSize);
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
