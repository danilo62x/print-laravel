<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($categories = \App\Support\PrData::categories())
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="productsPage(@js(request('cat', '')))">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('products.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('products.subtitle')"></p>
        </div>

        {{-- Filter bar --}}
        <div class="surface-card mb-5 flex flex-col gap-3 rounded-xl border p-3 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><x-icon name="search" :size="16" /></span>
                <input x-model="query" @input="page = 1" :placeholder="$t('common.search')"
                    class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2 pl-9 pr-3 text-sm text-body" />
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <select x-model="category" @change="page = 1" class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                    <option value="" x-text="$t('products.filtersCategory') + ': ' + $t('common.all')"></option>
                    @foreach ($categories as $c)
                        <option value="{{ $c['id'] }}" x-text="$t('categories.{{ $c['nameKey'] }}')"></option>
                    @endforeach
                </select>
                <select x-model="lead" @change="page = 1" class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                    <option value="" x-text="$t('products.leadAny')"></option>
                    <option value="2" x-text="$t('products.leadFast')"></option>
                    <option value="4" x-text="$t('products.leadMedium')"></option>
                </select>
                <select x-model="sort" class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                    <option value="popular" x-text="$t('products.sortPopular')"></option>
                    <option value="price-asc" x-text="$t('products.sortPriceAsc')"></option>
                    <option value="price-desc" x-text="$t('products.sortPriceDesc')"></option>
                    <option value="rating" x-text="$t('products.sortRating')"></option>
                </select>
            </div>
        </div>

        <p class="mb-4 text-sm text-muted" x-text="$t('products.resultsCount', { count: filtered.length })"></p>

        <template x-if="paged.length === 0">
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="printer" :size="28" /></span>
                <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('products.empty')"></h3>
                <p class="mt-2 max-w-sm text-sm text-muted" x-text="$t('products.emptyDesc')"></p>
            </div>
        </template>

        <template x-if="paged.length > 0">
            <div>
                <div class="grid grid-cols-2 gap-5 md:grid-cols-3 lg:grid-cols-4">
                    <template x-for="product in paged" :key="product.id">
                        <x-print.product-card />
                    </template>
                </div>
                <div class="mt-10 flex items-center justify-center gap-2" x-show="totalPages > 1">
                    <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page === 1" class="rounded-lg border border-themed px-3 py-1.5 text-sm text-body disabled:opacity-50" x-text="$t('common.previous')"></button>
                    <span class="px-2 text-sm text-muted" x-text="page + ' / ' + totalPages"></span>
                    <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages" class="rounded-lg border border-themed px-3 py-1.5 text-sm text-body disabled:opacity-50" x-text="$t('common.next')"></button>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function productsPage(initialCat) {
                return {
                    query: '', category: initialCat || '', lead: '', sort: 'popular', page: 1, pageSize: 8,
                    get filtered() {
                        let out = [...$store.print.products];
                        const q = this.query.trim().toLowerCase();
                        if (q) out = out.filter(p => p.name.toLowerCase().includes(q) || p.description.toLowerCase().includes(q));
                        if (this.category) out = out.filter(p => p.category === this.category);
                        if (this.lead) out = out.filter(p => p.leadDays <= Number(this.lead));
                        switch (this.sort) {
                            case 'price-asc': out.sort((a, b) => a.basePrice - b.basePrice); break;
                            case 'price-desc': out.sort((a, b) => b.basePrice - a.basePrice); break;
                            case 'rating': out.sort((a, b) => b.rating - a.rating); break;
                            default: out.sort((a, b) => Number(b.popular) - Number(a.popular) || b.reviews - a.reviews);
                        }
                        return out;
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
</x-layout.public>
