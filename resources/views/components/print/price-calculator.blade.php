{{-- Live price summary. Expects `product` and `selected` in the enclosing Alpine scope.
     Mirrors print/react PriceCalculator. --}}
<div class="rounded-2xl border border-themed bg-brand-50/60 p-5 dark:bg-brand-500/10"
    x-data="{
        get total() { return window.prHelpers.computePrice(product, selected); },
        get qty() { return window.prHelpers.selectedQty(product, selected); },
        get unit() { return this.qty > 0 ? this.total / this.qty : this.total; },
    }">
    <div class="flex items-center justify-between">
        <span class="text-sm text-muted" x-text="$t('product.estimatedTotal')"></span>
        <span class="inline-flex items-center gap-1 text-xs text-muted">
            <x-icon name="clock" :size="13" />
            <span x-text="$t('product.leadDays', { count: product.leadDays })"></span>
        </span>
    </div>
    <p class="mt-1 text-3xl font-bold text-brand-600 dark:text-brand-400" x-text="$currency(total)"></p>
    <p class="mt-1 text-xs text-muted"
        x-text="$t('product.unitPrice', { qty: qty.toLocaleString($lang), price: $currency(unit) })"></p>
</div>
