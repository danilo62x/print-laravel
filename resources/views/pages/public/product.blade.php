<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($cat = collect(\App\Support\PrData::categories())->firstWhere('id', $product['category']))
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="productDetail(@js($product))">

        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-1.5 text-sm">
                <li class="flex items-center gap-1.5">
                    <a href="{{ route('home') }}" class="text-muted transition hover:text-brand-600" x-text="$t('product.breadcrumbHome')"></a>
                    <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                </li>
                <li class="flex items-center gap-1.5">
                    <a href="{{ route('products') }}" class="text-muted transition hover:text-brand-600" x-text="$t('product.breadcrumbProducts')"></a>
                    <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                </li>
                <li><span class="font-medium text-heading">{{ $product['name'] }}</span></li>
            </ol>
        </nav>

        <div class="mt-6 grid gap-10 lg:grid-cols-2">
            {{-- Gallery --}}
            <div>
                <div class="overflow-hidden rounded-2xl border border-themed bg-gray-100 dark:bg-gray-800">
                    <img :src="images[activeImg]" alt="{{ $product['name'] }}" class="aspect-[4/3] w-full object-cover" />
                </div>
                <div class="mt-3 grid grid-cols-4 gap-3">
                    <template x-for="(img, i) in images" :key="img">
                        <button type="button" @click="activeImg = i"
                            class="overflow-hidden rounded-xl border-2 transition"
                            :class="i === activeImg ? 'border-brand-500' : 'border-transparent'">
                            <img :src="img" alt="" class="aspect-square w-full object-cover" />
                        </button>
                    </template>
                </div>
            </div>

            {{-- Config --}}
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium text-white" style="background-color: {{ $cat['color'] }}">
                    <x-icon name="{{ $cat['icon'] }}" :size="12" :strokeWidth="2.2" />
                    <span x-text="$t('categories.{{ $cat['nameKey'] }}')"></span>
                </span>
                <h1 class="mt-3 text-2xl font-bold text-heading">{{ $product['name'] }}</h1>
                <div class="mt-2 flex items-center gap-3 text-sm text-muted">
                    <span class="inline-flex items-center gap-1">
                        <x-icon name="star" :size="15" class="text-warning-500" />
                        <span x-text="$t('product.ratingReviews', { rating: product.rating.toFixed(1), count: product.reviews })"></span>
                    </span>
                </div>
                <p class="mt-4 text-sm text-muted">{{ $product['description'] }}</p>

                <div class="mt-6">
                    <h2 class="mb-4 text-sm font-semibold uppercase tracking-wide text-muted" x-text="$t('product.configure')"></h2>
                    <x-print.option-picker />
                </div>

                <div class="mt-6">
                    <h2 class="mb-3 text-sm font-semibold uppercase tracking-wide text-muted" x-text="$t('product.uploadArt')"></h2>
                    <x-print.art-upload-mock />
                    <p class="mt-2 text-xs text-muted" x-text="$t('product.uploadArtHint')"></p>
                </div>

                <div class="mt-6">
                    <x-print.price-calculator />
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <button type="button" @click="addToOrder()"
                        class="flex h-12 flex-1 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white shadow-theme-sm transition hover:bg-brand-600">
                        <x-icon name="shopping-cart" :size="18" /> <span x-text="$t('product.addToOrder')"></span>
                    </button>
                    <a href="{{ route('quote') }}"
                        class="flex h-12 items-center justify-center gap-2 rounded-lg border border-themed px-6 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                        x-text="$t('product.buyNow')"></a>
                </div>
            </div>
        </div>

        {{-- Related --}}
        <section class="mt-16" x-show="related.length > 0">
            <h2 class="text-xl font-bold text-heading" x-text="$t('product.relatedTitle')"></h2>
            <div class="mt-6 grid grid-cols-2 gap-5 md:grid-cols-4">
                <template x-for="product in related" :key="product.id">
                    <x-print.product-card />
                </template>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            function productDetail(initialProduct) {
                return {
                    product: initialProduct,
                    selected: window.prHelpers.defaultSelection(initialProduct),
                    activeImg: 0,
                    get images() { return window.prHelpers.productImages(this.product.imageSeed, 4); },
                    get related() {
                        return $store.print.products
                            .filter(p => p.category === this.product.category && p.id !== this.product.id)
                            .slice(0, 4);
                    },
                    pick(type, value) { this.selected = { ...this.selected, [type]: value }; },
                    addToOrder() {
                        $store.cart.add({
                            productId: this.product.id,
                            slug: this.product.slug,
                            name: this.product.name,
                            category: this.product.category,
                            image: this.images[0],
                            specs: this.selected,
                            qty: window.prHelpers.selectedQty(this.product, this.selected),
                            price: window.prHelpers.computePrice(this.product, this.selected),
                        });
                        $store.ui.notifySuccess($t('product.added'));
                        window.location.href = '{{ route('quote') }}';
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
