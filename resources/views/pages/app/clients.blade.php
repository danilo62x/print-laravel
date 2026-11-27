<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="clientsPage()">
        <x-app.page-header title="clients.title" subtitle="clients.subtitle" />

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('clients.name')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('clients.contact')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('clients.type')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('clients.city')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('clients.orders')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="c in paged" :key="c.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="c.avatar" :alt="c.name" class="h-9 w-9 rounded-full object-cover" />
                                        <span class="font-medium text-heading" x-text="c.name"></span>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <p class="text-body" x-text="c.email"></p>
                                    <p class="text-xs text-muted" x-text="c.phone"></p>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="c.type === 'empresa' ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300'"
                                        x-text="c.type === 'empresa' ? $t('clients.typeCompany') : $t('clients.typePerson')"></span>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="c.city"></td>
                                <td class="px-5 py-3 text-muted" x-text="orderCount(c.id)"></td>
                                <td class="px-5 py-3 text-right">
                                    <button type="button" @click="open(c)" class="inline-flex items-center gap-1 rounded-lg border border-themed px-3 py-1.5 text-xs font-medium text-body transition hover:border-brand-300 hover:text-brand-600">
                                        <x-icon name="eye" :size="14" /> <span x-text="$t('clients.view')"></span>
                                    </button>
                                </td>
                            </tr>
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

        {{-- Profile modal --}}
        <div x-show="active" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="active = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="active = null"></div>
            <div class="surface-card relative w-full max-w-2xl rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <template x-if="active">
                    <div>
                        <div class="mb-5 flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-heading" x-text="active.name"></h3>
                                <p class="text-sm text-muted" x-text="active.email"></p>
                            </div>
                            <button type="button" @click="active = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                        </div>
                        <div class="space-y-5">
                            <div class="flex flex-wrap items-center gap-4">
                                <img :src="active.avatar" :alt="active.name" class="h-14 w-14 rounded-full object-cover" />
                                <div class="flex-1">
                                    <div class="flex flex-wrap gap-2">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="active.type === 'empresa' ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300'" x-text="active.type === 'empresa' ? $t('clients.typeCompany') : $t('clients.typePerson')"></span>
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300"><x-icon name="map-pin" :size="12" :strokeWidth="2.2" /> <span x-text="active.city"></span></span>
                                    </div>
                                    <p class="mt-2 text-sm text-muted"><span x-text="active.phone"></span> · <span x-text="active.company"></span></p>
                                </div>
                                <div class="rounded-xl border border-themed px-4 py-2 text-right">
                                    <p class="text-xs text-muted" x-text="$t('clients.totalSpent')"></p>
                                    <p class="text-lg font-bold text-brand-600 dark:text-brand-400" x-text="$currency(totalSpent)"></p>
                                </div>
                            </div>

                            <div>
                                <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-muted" x-text="$t('clients.clientOrders')"></p>
                                <template x-if="clientOrders.length === 0">
                                    <p class="rounded-xl border border-dashed border-themed py-6 text-center text-sm text-muted" x-text="$t('clients.noOrders')"></p>
                                </template>
                                <ul class="space-y-2" x-show="clientOrders.length > 0">
                                    <template x-for="o in clientOrders" :key="o.id">
                                        <li class="flex items-center justify-between rounded-xl border border-themed p-3">
                                            <div>
                                                <p class="text-sm font-medium text-heading" x-text="o.code"></p>
                                                <p class="text-xs text-muted"><span x-text="o.items[0]?.name"></span> · <span x-text="$date(o.createdAt)"></span></p>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <x-print.stage-pill stage="o.stage" size="sm" />
                                                <span class="text-sm font-semibold text-heading" x-text="$currency(o.total)"></span>
                                            </div>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function clientsPage() {
                return {
                    page: 1, pageSize: 10, active: null,
                    get totalPages() { return Math.max(1, Math.ceil($store.print.clients.length / this.pageSize)); },
                    get paged() {
                        const p = Math.min(this.page, this.totalPages);
                        return $store.print.clients.slice((p - 1) * this.pageSize, p * this.pageSize);
                    },
                    orderCount(id) { return $store.print.orders.filter(o => o.clientId === id).length; },
                    open(c) { this.active = c; },
                    get clientOrders() { return this.active ? window.prHelpers.ordersForClient($store.print.orders, this.active.id) : []; },
                    get totalSpent() { return this.clientOrders.reduce((s, o) => s + o.total, 0); },
                };
            }
        </script>
    @endpush
</x-layout.app>
