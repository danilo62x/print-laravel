{{-- Option picker. Expects `product` (object) and `selected` (map) in the enclosing
     Alpine scope, plus a `pick(type, value)` method. Mirrors print/react OptionPicker. --}}
@php($typeIcons = ['tamanho' => 'ruler', 'papel' => 'layers', 'acabamento' => 'scissors', 'quantidade' => 'package'])
<div class="space-y-5">
    <template x-for="group in product.optionGroups" :key="group.type">
        <div>
            <div class="mb-2 flex items-center gap-2">
                <span class="text-muted">
                    @foreach ($typeIcons as $t => $icon)
                        <span x-show="group.type === '{{ $t }}'"><x-icon name="{{ $icon }}" :size="15" /></span>
                    @endforeach
                </span>
                <span class="text-sm font-medium text-heading" x-text="$t('optionTypes.' + group.labelKey)"></span>
            </div>
            <div class="flex flex-wrap gap-2">
                <template x-for="opt in group.options" :key="opt.value">
                    <button type="button" @click="pick(group.type, opt.value)"
                        class="focus-ring rounded-lg border px-3.5 py-2 text-sm font-medium transition"
                        :class="(selected[group.type] ?? group.defaultValue) === opt.value
                            ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'
                            : 'border-themed text-body hover:border-brand-300'"
                        x-text="opt.label"></button>
                </template>
            </div>
        </div>
    </template>
</div>
