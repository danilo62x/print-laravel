<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($stages = \App\Support\PrData::stages())
    @php($stageIcons = collect($stages)->mapWithKeys(fn ($s) => [$s['id'] => $s['icon']]))
    <div x-data="productionBoard()">
        <x-app.page-header title="production.title" subtitle="production.subtitle" />

        <div class="flex gap-4 overflow-x-auto pb-4">
            @foreach ($stages as $stage)
                <div class="flex w-72 shrink-0 flex-col rounded-2xl border border-themed bg-card-bg p-3 surface-card">
                    <div class="mb-3 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg text-white" style="background-color: {{ $stage['color'] }}">
                                <x-icon name="{{ $stage['icon'] }}" :size="15" />
                            </span>
                            <span class="text-sm font-semibold text-heading" x-text="$t('stages.{{ $stage['nameKey'] }}')"></span>
                        </div>
                        <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-muted dark:bg-gray-800" x-text="ordersFor('{{ $stage['id'] }}').length"></span>
                    </div>

                    <div class="flex flex-1 flex-col gap-2.5 overflow-y-auto no-scrollbar" style="min-height: 100px">
                        <template x-for="order in ordersFor('{{ $stage['id'] }}')" :key="order.id">
                            <div class="surface-card rounded-xl border p-3 shadow-theme-xs transition hover:shadow-theme-md"
                                x-data="{ get overdue() { return window.prHelpers.isOverdue(order); }, get next() { return window.prHelpers.nextStage(order.stage); }, get remaining() { return window.prHelpers.daysUntil(order.deadline); } }">
                                <button type="button" @click="drawerId = order.id" class="block w-full text-left">
                                    <div class="flex items-start justify-between gap-2">
                                        <span class="text-xs font-semibold text-brand-600 dark:text-brand-400" x-text="order.code"></span>
                                        <template x-if="order.art"><x-icon name="file-image" :size="14" class="text-success-500" /></template>
                                        <template x-if="!order.art"><x-icon name="image" :size="14" class="text-gray-400" /></template>
                                    </div>
                                    <p class="mt-1 line-clamp-1 text-sm font-medium text-heading" x-text="order.items[0]?.name"></p>
                                    <p class="mt-0.5 text-xs text-muted" x-text="$store.print.clientName(order.clientId)"></p>
                                    <div class="mt-2.5 flex items-center justify-between text-xs">
                                        <span class="font-semibold text-heading" x-text="$currency(order.total)"></span>
                                        <span class="inline-flex items-center gap-1" :class="overdue ? 'text-error-500' : 'text-muted'">
                                            <x-icon name="calendar" :size="12" />
                                            <span x-text="overdue ? $t('orders.overdue') : $t('orders.dueIn', { count: Math.max(0, remaining) })"></span>
                                        </span>
                                    </div>
                                    <p class="mt-1 text-[11px] text-muted" x-text="$date(order.deadline)"></p>
                                </button>
                                <template x-if="next">
                                    <button type="button" @click="advance(order.id)"
                                        class="mt-3 flex h-8 w-full items-center justify-center gap-1.5 rounded-lg border border-themed text-xs font-medium text-body transition hover:border-brand-300 hover:text-brand-600">
                                        <span x-text="$t('production.advanceTo', { stage: $t('stages.' + next) })"></span>
                                        <x-icon name="arrow-right" :size="13" />
                                    </button>
                                </template>
                            </div>
                        </template>
                        <template x-if="ordersFor('{{ $stage['id'] }}').length === 0">
                            <div class="flex flex-1 items-center justify-center rounded-xl border border-dashed border-themed py-8 text-center text-xs text-muted" x-text="$t('production.emptyColumn')"></div>
                        </template>
                    </div>
                </div>
            @endforeach
        </div>

        <x-print.order-drawer />
    </div>

    @push('scripts')
        <script>
            function productionBoard() {
                return {
                    drawerId: null,
                    closeDrawer() { this.drawerId = null; },
                    ordersFor(stageId) { return $store.print.orders.filter(o => o.stage === stageId); },
                    advance(id) {
                        const order = $store.print.orderById(id);
                        const next = order ? window.prHelpers.nextStage(order.stage) : null;
                        $store.print.advanceProductionStatus(id);
                        if (next) $store.ui.notifySuccess($t('production.advancedTo', { stage: $t('stages.' + next) }));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
