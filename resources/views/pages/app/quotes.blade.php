<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($statuses = \App\Support\PrData::quoteStatuses())
    <div x-data="quotesPage()">
        <x-app.page-header title="quotes.title" subtitle="quotes.subtitle" />

        <div class="surface-card mb-5 flex flex-col gap-3 rounded-xl border p-3 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><x-icon name="search" :size="16" /></span>
                <input x-model="query" @input="page = 1" :placeholder="$t('common.search')"
                    class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2 pl-9 pr-3 text-sm text-body" />
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <select x-model="status" @change="page = 1" class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                    <option value="" x-text="$t('quotes.filterStatus') + ': ' + $t('common.all')"></option>
                    @foreach ($statuses as $s)<option value="{{ $s['id'] }}" x-text="$t('quoteStatus.{{ $s['nameKey'] }}')"></option>@endforeach
                </select>
            </div>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('quotes.code')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('quotes.client')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('quotes.product')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('quotes.qty')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('quotes.estimate')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('quotes.status')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('quotes.created')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="q in paged" :key="q.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td class="px-5 py-3 font-medium text-brand-600 dark:text-brand-400" x-text="q.code"></td>
                                <td class="px-5 py-3 text-muted" x-text="$store.print.clientName(q.clientId)"></td>
                                <td class="px-5 py-3"><span class="line-clamp-1 text-body" x-text="$store.print.productById(q.productId)?.name"></span></td>
                                <td class="px-5 py-3 text-muted" x-text="q.qty.toLocaleString($lang)"></td>
                                <td class="px-5 py-3 font-semibold text-heading" x-text="$currency(q.estimate)"></td>
                                <td class="px-5 py-3"><x-print.quote-status-pill status="q.status" size="sm" /></td>
                                <td class="px-5 py-3 text-muted" x-text="$date(q.createdAt)"></td>
                                <td class="px-5 py-3 text-right">
                                    <template x-if="q.orderId">
                                        <span class="text-xs text-muted" x-text="$t('quotes.alreadyOrder')"></span>
                                    </template>
                                    <template x-if="!q.orderId">
                                        <button type="button" @click="convert(q.id)"
                                            class="inline-flex items-center gap-1 rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-brand-600">
                                            <x-icon name="arrow-right" :size="14" /> <span x-text="$t('quotes.convert')"></span>
                                        </button>
                                    </template>
                                </td>
                            </tr>
                        </template>
                        <template x-if="filtered.length === 0">
                            <tr><td colspan="8" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('quotes.empty')"></td></tr>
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
    </div>

    @push('scripts')
        <script>
            function quotesPage() {
                return {
                    query: '', status: '', page: 1, pageSize: 10,
                    get filtered() {
                        let out = [...$store.print.quotes];
                        const q = this.query.trim().toLowerCase();
                        if (q) out = out.filter(qt => qt.code.toLowerCase().includes(q));
                        if (this.status) out = out.filter(qt => qt.status === this.status);
                        return out.sort((a, b) => +new Date(b.createdAt) - +new Date(a.createdAt));
                    },
                    get totalPages() { return Math.max(1, Math.ceil(this.filtered.length / this.pageSize)); },
                    get paged() {
                        const p = Math.min(this.page, this.totalPages);
                        return this.filtered.slice((p - 1) * this.pageSize, p * this.pageSize);
                    },
                    convert(id) {
                        const order = $store.print.convertQuoteToOrder(id);
                        if (order) $store.ui.notifySuccess($t('quotes.converted', { code: order.code }));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
