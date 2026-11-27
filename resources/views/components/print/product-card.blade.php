{{-- Product card. Expects an Alpine `product` object in scope (mirrors print/react ProductCard).
     Usage: <template x-for="product in items" :key="product.id"><x-print.product-card /></template> --}}
<a :href="'{{ url('/produtos') }}/' + product.slug"
    class="surface-card group flex flex-col overflow-hidden rounded-2xl border transition hover:shadow-theme-md"
    x-data="{ cat() { return window.prHelpers.getCategory(product.category); } }">
    <div class="relative aspect-[4/3] overflow-hidden bg-gray-100 dark:bg-gray-800">
        <img :src="window.prHelpers.productImages(product.imageSeed, 1)[0]" :alt="product.name" loading="lazy"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
        <span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium text-white"
            :style="`background-color: ${cat().color}`"
            x-text="$t('categories.' + cat().nameKey)"></span>
        <template x-if="product.popular">
            <span class="absolute right-3 top-3 rounded-full bg-brand-500 px-2.5 py-1 text-xs font-semibold text-white" x-text="$t('product.popular')"></span>
        </template>
    </div>
    <div class="flex flex-1 flex-col p-4">
        <h3 class="line-clamp-1 text-sm font-semibold text-heading group-hover:text-brand-600" x-text="product.name"></h3>
        <p class="mt-1 line-clamp-2 text-xs text-muted" x-text="product.description"></p>

        <div class="mt-3 flex items-center gap-3 text-xs text-muted">
            <span class="inline-flex items-center gap-1">
                <x-icon name="star" :size="13" class="text-warning-500" />
                <span x-text="product.rating.toFixed(1)"></span>
            </span>
            <span class="inline-flex items-center gap-1">
                <x-icon name="clock" :size="13" />
                <span x-text="$t('product.leadDays', { count: product.leadDays })"></span>
            </span>
        </div>

        <div class="mt-4 flex items-end justify-between border-t border-themed pt-3">
            <div>
                <span class="block text-[11px] text-muted" x-text="$t('product.from')"></span>
                <span class="text-base font-bold text-brand-600 dark:text-brand-400" x-text="$currency(product.basePrice)"></span>
            </div>
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-500 transition group-hover:bg-brand-500 group-hover:text-white dark:bg-brand-500/15">
                <x-icon name="arrow-right" :size="16" />
            </span>
        </div>
    </div>
</a>
