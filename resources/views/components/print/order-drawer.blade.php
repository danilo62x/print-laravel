{{-- Order detail drawer (mirrors print/react OrderDrawer). Expects the enclosing
     Alpine scope to expose `drawerId` (the open order id, or null) and `closeDrawer()`.
     Reads the live order from $store.print so stage advances re-render. --}}
@php($specOrder = ['tamanho', 'papel', 'acabamento', 'quantidade'])
<div x-data="{
        get order() { return drawerId == null ? null : $store.print.orderById(drawerId); },
        get next() { return this.order ? window.prHelpers.nextStage(this.order.stage) : null; },
        advance() {
            if (!this.order) return;
            const next = this.next;
            $store.print.advanceProductionStatus(this.order.id);
            if (next) $store.ui.notifySuccess($t('production.advancedTo', { stage: $t('stages.' + next) }));
        },
        attachArt(art) {
            if (this.order && art) {
                $store.print.attachArt(this.order.id, art.name, art.kind, art.sizeKb);
                $store.ui.notifySuccess($t('art.attached'));
            }
        },
    }">
    {{-- Backdrop --}}
    <div x-show="drawerId != null" x-cloak x-transition.opacity class="fixed inset-0 z-[70] bg-gray-900/50" @click="closeDrawer()"></div>

    {{-- Panel --}}
    <div x-show="drawerId != null" x-cloak
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
        class="surface-card fixed right-0 top-0 z-[71] flex h-screen w-full max-w-lg flex-col border-l shadow-theme-xl">
        <template x-if="order">
            <div class="flex h-full flex-col">
                {{-- Header --}}
                <div class="flex items-start justify-between border-b border-themed px-6 py-4">
                    <div>
                        <p class="text-lg font-semibold text-heading" x-text="order.code"></p>
                        <p class="text-sm text-muted" x-text="$store.print.clientName(order.clientId)"></p>
                    </div>
                    <button type="button" @click="closeDrawer()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>

                {{-- Body --}}
                <div class="flex-1 space-y-6 overflow-y-auto px-6 py-5">
                    <div class="flex items-center justify-between">
                        <x-print.stage-pill stage="order.stage" />
                        <span class="text-sm text-muted" x-text="$t('orders.placedOn', { date: $date(order.createdAt) })"></span>
                    </div>

                    <div class="rounded-xl border border-themed p-4">
                        <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-muted" x-text="$t('orders.progress')"></p>
                        <x-print.production-timeline current="order.stage" orientation="vertical" />
                    </div>

                    <div>
                        <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-muted" x-text="$t('orders.items')"></p>
                        <ul class="space-y-3">
                            <template x-for="(it, idx) in order.items" :key="idx">
                                <li class="rounded-xl border border-themed p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <p class="text-sm font-medium text-heading" x-text="it.name"></p>
                                        <p class="text-sm font-semibold text-heading" x-text="$currency(it.unitPrice * it.qty)"></p>
                                    </div>
                                    <div class="mt-2 flex flex-wrap gap-1.5">
                                        @foreach ($specOrder as $type)
                                            <template x-if="it.specs['{{ $type }}']">
                                                <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs text-body dark:bg-gray-800"><span x-text="$t('optionTypes.{{ $type }}')"></span>: <span x-text="it.specs['{{ $type }}']"></span></span>
                                            </template>
                                        @endforeach
                                        <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs text-body dark:bg-gray-800"><span x-text="$t('orders.qty')"></span>: <span x-text="it.qty.toLocaleString($lang)"></span></span>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <div>
                        <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-muted" x-text="$t('orders.art')"></p>
                        <x-print.art-upload-mock value="order.art ? { name: order.art.name, sizeKb: order.art.sizeKb, kind: order.art.kind } : null" onChange="attachArt($art)" />
                    </div>

                    <template x-if="order.notes">
                        <div class="rounded-xl border border-warning-200 bg-warning-50 p-4 text-sm text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/10 dark:text-warning-500">
                            <p class="font-medium" x-text="$t('orders.notes')"></p>
                            <p class="mt-1" x-text="order.notes"></p>
                        </div>
                    </template>

                    <div class="flex items-center justify-between border-t border-themed pt-4">
                        <span class="text-sm text-muted" x-text="$t('orders.total')"></span>
                        <span class="text-xl font-bold text-brand-600 dark:text-brand-400" x-text="$currency(order.total)"></span>
                    </div>
                </div>

                {{-- Footer --}}
                <template x-if="next">
                    <div class="border-t border-themed px-6 py-4">
                        <button type="button" @click="advance()" class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="arrow-right" :size="16" />
                            <span x-text="$t('production.advanceTo', { stage: $t('stages.' + next) })"></span>
                        </button>
                    </div>
                </template>
            </div>
        </template>
    </div>
</div>
