<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" x-data="quotePage()">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('quote.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('quote.subtitle')"></p>
        </div>

        <div class="grid gap-8 lg:grid-cols-3">
            {{-- Left: estimator + items --}}
            <div class="space-y-8 lg:col-span-2">
                {{-- Inline estimator --}}
                <div class="surface-card rounded-2xl border p-5">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('quote.estimate')"></h2>
                    <div class="mt-4 space-y-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('quote.product')"></label>
                            <select x-model="productId" @change="chooseProduct()" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                <option value="" x-text="$t('quote.selectProduct')"></option>
                                <template x-for="p in $store.print.products" :key="p.id">
                                    <option :value="p.id" x-text="p.name"></option>
                                </template>
                            </select>
                        </div>

                        <template x-if="product">
                            <div class="space-y-4">
                                <x-print.option-picker />
                                <div class="flex items-center justify-between rounded-xl border border-themed bg-brand-50/60 p-4 dark:bg-brand-500/10">
                                    <div>
                                        <p class="text-xs text-muted" x-text="$t('product.estimatedTotal')"></p>
                                        <p class="text-2xl font-bold text-brand-600 dark:text-brand-400" x-text="$currency(estimate)"></p>
                                    </div>
                                    <button type="button" @click="addEstimate()" class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                                        <x-icon name="plus" :size="16" /> <span x-text="$t('quote.addEstimate')"></span>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Items --}}
                <div class="surface-card rounded-2xl border p-5">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('quote.cartTitle')"></h2>
                    <template x-if="$store.cart.items.length === 0">
                        <div class="flex flex-col items-center justify-center py-16 text-center">
                            <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="shopping-cart" :size="28" /></span>
                            <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('quote.cartEmpty')"></h3>
                            <p class="mt-2 max-w-sm text-sm text-muted" x-text="$t('quote.cartEmptyDesc')"></p>
                            <a href="{{ route('products') }}" class="mt-6 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('quote.browseProducts')"></a>
                        </div>
                    </template>
                    <ul class="mt-4 space-y-3" x-show="$store.cart.items.length > 0">
                        <template x-for="it in $store.cart.items" :key="it.id">
                            <li class="flex gap-3 rounded-xl border border-themed p-3" x-data="{ cat() { return window.prHelpers.getCategory(it.category); } }">
                                <img :src="it.image" alt="" class="h-16 w-16 shrink-0 rounded-lg object-cover" />
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-medium text-heading" x-text="it.name"></p>
                                    <div class="mt-1 flex flex-wrap gap-1">
                                        <template x-for="type in ['tamanho','papel','acabamento','quantidade']" :key="type">
                                            <template x-if="it.specs[type]">
                                                <span class="rounded bg-gray-100 px-1.5 py-0.5 text-[11px] text-body dark:bg-gray-800" x-text="it.specs[type]"></span>
                                            </template>
                                        </template>
                                    </div>
                                    <p class="mt-1 text-xs text-muted">
                                        <span x-text="$t('categories.' + cat().nameKey)"></span> · <span x-text="it.qty.toLocaleString($lang)"></span> un
                                    </p>
                                </div>
                                <div class="flex flex-col items-end justify-between">
                                    <span class="text-sm font-bold text-heading" x-text="$currency(it.price)"></span>
                                    <button type="button" @click="$store.cart.remove(it.id)" class="text-gray-400 transition hover:text-error-500" :aria-label="$t('quote.removeItem')">
                                        <x-icon name="trash" :size="16" />
                                    </button>
                                </div>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>

            {{-- Right: summary + contact --}}
            <div class="space-y-6">
                <div class="surface-card rounded-2xl border p-5">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('quote.summary')"></h2>
                    <div class="mt-4 flex items-center justify-between border-t border-themed pt-4">
                        <span class="text-sm text-muted" x-text="$t('quote.itemsTotal')"></span>
                        <span class="text-xl font-bold text-brand-600 dark:text-brand-400" x-text="$currency($store.cart.total)"></span>
                    </div>
                </div>

                <div class="surface-card rounded-2xl border p-5">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('quote.contactData')"></h2>
                    <form class="mt-4 space-y-4" @submit.prevent="submit()">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('quote.name')"></label>
                            <input x-model="form.name" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.name ? 'border-error-500' : 'border-themed'" />
                            <p x-show="errors.name" x-cloak class="text-xs text-error-500" x-text="errors.name"></p>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('quote.email')"></label>
                            <input type="email" x-model="form.email" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.email ? 'border-error-500' : 'border-themed'" />
                            <p x-show="errors.email" x-cloak class="text-xs text-error-500" x-text="errors.email"></p>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('quote.phone')"></label>
                            <input x-model="form.phone" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('quote.message')"></label>
                            <textarea x-model="form.message" rows="3" :placeholder="$t('quote.messagePlaceholder')" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
                        </div>
                        <button type="submit" class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="file-text" :size="16" /> <span x-text="$t('quote.submit')"></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function quotePage() {
                return {
                    productId: '',
                    product: null,
                    selected: {},
                    form: { name: '', email: '', phone: '', message: '' },
                    errors: {},
                    get estimate() { return this.product ? window.prHelpers.computePrice(this.product, this.selected) : 0; },
                    chooseProduct() {
                        const p = $store.print.products.find(pr => pr.id === Number(this.productId));
                        this.product = p || null;
                        this.selected = p ? window.prHelpers.defaultSelection(p) : {};
                    },
                    pick(type, value) { this.selected = { ...this.selected, [type]: value }; },
                    addEstimate() {
                        if (!this.product) return;
                        $store.cart.add({
                            productId: this.product.id,
                            slug: this.product.slug,
                            name: this.product.name,
                            category: this.product.category,
                            image: window.prHelpers.productImages(this.product.imageSeed, 1)[0],
                            specs: this.selected,
                            qty: window.prHelpers.selectedQty(this.product, this.selected),
                            price: window.prHelpers.computePrice(this.product, this.selected),
                        });
                        $store.ui.notifySuccess($t('quote.estimateAdded'));
                    },
                    submit() {
                        const e = {};
                        if (!this.form.name.trim()) e.name = $t('quote.errors.name');
                        if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(this.form.email)) e.email = $t('quote.errors.email');
                        this.errors = e;
                        if (Object.keys(e).length) return;
                        $store.ui.notifySuccess($t('quote.submitted'));
                        this.form = { name: '', email: '', phone: '', message: '' };
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
