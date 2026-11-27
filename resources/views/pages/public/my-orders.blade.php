<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($categoryIcons = [
        'cartao-visita' => ['icon' => 'credit-card', 'color' => '#465fff'], 'flyer' => ['icon' => 'file-image', 'color' => '#0ba5ec'],
        'banner' => ['icon' => 'image', 'color' => '#f79009'], 'adesivo' => ['icon' => 'tag', 'color' => '#12b76a'],
        'panfleto' => ['icon' => 'file-text', 'color' => '#9333ea'], 'cartaz' => ['icon' => 'layers', 'color' => '#f04438'],
        'brinde' => ['icon' => 'package', 'color' => '#7592ff'],
    ])
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8" x-data="myOrders()">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('myOrders.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-text="$t('myOrders.subtitle')"></p>
            </div>
            <div>
                <label class="mb-1 block text-xs text-muted" x-text="$t('myOrders.selectClient')"></label>
                <select x-model.number="clientId" class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                    <template x-for="c in $store.print.clients" :key="c.id">
                        <option :value="c.id" x-text="c.name"></option>
                    </template>
                </select>
            </div>
        </div>

        <template x-if="myOrders.length === 0">
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="package" :size="28" /></span>
                <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('myOrders.empty')"></h3>
                <p class="mt-2 max-w-sm text-sm text-muted" x-text="$t('myOrders.emptyDesc')"></p>
                <a href="{{ route('products') }}" class="mt-6 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('quote.browseProducts')"></a>
            </div>
        </template>

        <div class="space-y-5" x-show="myOrders.length > 0">
            <template x-for="order in myOrders" :key="order.id">
                <div class="surface-card rounded-2xl border p-5" x-data="{ get item() { return order.items[0]; }, get cat() { return window.prHelpers.getCategory(this.item.category); } }">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl text-white" :style="`background-color: ${cat.color}`">
                                @foreach ($categoryIcons as $cid => $ci)
                                    <span x-show="cat.id === '{{ $cid }}'"><x-icon name="{{ $ci['icon'] }}" :size="20" /></span>
                                @endforeach
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-heading" x-text="$t('myOrders.orderCode', { code: order.code })"></p>
                                <p class="text-xs text-muted" x-text="item.name"></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <x-print.stage-pill stage="order.stage" />
                            <p class="mt-1 text-sm font-bold text-heading" x-text="$currency(order.total)"></p>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-x-6 gap-y-1 text-xs text-muted">
                        <span x-text="$t('myOrders.placedOn', { date: $date(order.createdAt) })"></span>
                        <span x-text="$t('myOrders.deliveryBy', { date: $date(order.deadline) })"></span>
                    </div>

                    <div class="mt-5 border-t border-themed pt-5">
                        <p class="mb-4 text-xs font-semibold uppercase tracking-wide text-muted" x-text="$t('myOrders.trackTitle')"></p>
                        <x-print.production-timeline current="order.stage" />
                    </div>
                </div>
            </template>
        </div>
    </div>

    @push('scripts')
        <script>
            function myOrders() {
                return {
                    clientId: ($store.print.clients[0]?.id) ?? 1,
                    get myOrders() { return window.prHelpers.ordersForClient($store.print.orders, this.clientId); },
                };
            }
        </script>
    @endpush
</x-layout.public>
