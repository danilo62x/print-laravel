<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($categories = \App\Support\PrData::categories())
    @php($catMeta = collect($categories)->mapWithKeys(fn ($c) => [$c['id'] => $c]))
    <div x-data="productsAdmin()">
        <x-app.page-header title="productsAdmin.title" subtitle="productsAdmin.subtitle">
            <x-slot:action>
                <button type="button" @click="openCreate()" class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /> <span x-text="$t('productsAdmin.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('productsAdmin.name')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('productsAdmin.category')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('productsAdmin.basePrice')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('productsAdmin.leadDays')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('productsAdmin.options')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="p in paged" :key="p.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                <td class="px-5 py-3 font-medium text-heading" x-text="p.name"></td>
                                <td class="px-5 py-3" x-data="{ get cat() { return window.prHelpers.getCategory(p.category); } }">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300" x-text="$t('categories.' + cat.nameKey)"></span>
                                </td>
                                <td class="px-5 py-3 font-semibold text-heading" x-text="$currency(p.basePrice)"></td>
                                <td class="px-5 py-3 text-muted" x-text="p.leadDays"></td>
                                <td class="px-5 py-3 text-muted" x-text="p.optionGroups.length"></td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <button type="button" @click="openEdit(p)" :aria-label="$t('common.edit')" class="flex h-8 w-8 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-brand-600"><x-icon name="edit" :size="15" /></button>
                                        <button type="button" @click="$store.print.removeProduct(p.id); $store.ui.notifySuccess($t('productsAdmin.deleted'))" :aria-label="$t('common.delete')" class="flex h-8 w-8 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-error-500"><x-icon name="trash" :size="15" /></button>
                                    </div>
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

        {{-- Modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="modalOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modalOpen = false"></div>
            <div class="surface-card relative w-full max-w-lg rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="editing ? $t('productsAdmin.editModalTitle') : $t('productsAdmin.newModalTitle')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <form class="space-y-4" @submit.prevent="submit()">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('productsAdmin.name')"></label>
                        <input x-model="form.name" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.name ? 'border-error-500' : 'border-themed'" />
                        <p x-show="errors.name" x-cloak class="text-xs text-error-500" x-text="errors.name"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('productsAdmin.category')"></label>
                            <select x-model="form.category" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                @foreach ($categories as $c)<option value="{{ $c['id'] }}" x-text="$t('categories.{{ $c['nameKey'] }}')"></option>@endforeach
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('productsAdmin.leadDays')"></label>
                            <input type="number" min="1" x-model.number="form.leadDays" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('productsAdmin.basePrice')"></label>
                        <input type="number" min="0" step="0.01" x-model.number="form.basePrice" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.basePrice ? 'border-error-500' : 'border-themed'" />
                        <p x-show="errors.basePrice" x-cloak class="text-xs text-error-500" x-text="errors.basePrice"></p>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('quote.message')"></label>
                        <textarea x-model="form.description" rows="3" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function productsAdmin() {
                return {
                    page: 1, pageSize: 10,
                    modalOpen: false, editing: null, form: {}, errors: {},
                    get totalPages() { return Math.max(1, Math.ceil($store.print.products.length / this.pageSize)); },
                    get paged() {
                        const p = Math.min(this.page, this.totalPages);
                        return $store.print.products.slice((p - 1) * this.pageSize, p * this.pageSize);
                    },
                    openCreate() {
                        this.editing = null;
                        this.form = { name: '', category: 'cartao-visita', basePrice: 0, leadDays: 3, description: '' };
                        this.errors = {};
                        this.modalOpen = true;
                    },
                    openEdit(p) {
                        this.editing = p;
                        this.form = { name: p.name, category: p.category, basePrice: p.basePrice, leadDays: p.leadDays, description: p.description };
                        this.errors = {};
                        this.modalOpen = true;
                    },
                    submit() {
                        const e = {};
                        if (!this.form.name.trim()) e.name = $t('productsAdmin.errors.name');
                        if (this.form.basePrice === '' || this.form.basePrice < 0 || isNaN(this.form.basePrice)) e.basePrice = $t('productsAdmin.errors.price');
                        this.errors = e;
                        if (Object.keys(e).length) return;
                        if (this.editing) {
                            $store.print.updateProduct(this.editing.id, {
                                name: this.form.name, category: this.form.category,
                                basePrice: Number(this.form.basePrice), leadDays: Number(this.form.leadDays), description: this.form.description,
                            });
                            $store.ui.notifySuccess($t('productsAdmin.updated'));
                        } else {
                            $store.print.addProduct({
                                slug: this.form.name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''),
                                name: this.form.name, category: this.form.category, description: this.form.description,
                                imageSeed: `new-${Date.now()}`, basePrice: Number(this.form.basePrice), leadDays: Number(this.form.leadDays),
                                rating: 5, reviews: 0, popular: false, optionGroups: [],
                            });
                            $store.ui.notifySuccess($t('productsAdmin.created'));
                        }
                        this.modalOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
