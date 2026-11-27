<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($tabs = [
        ['id' => 'profile', 'labelKey' => 'settings.tabProfile', 'icon' => 'user'],
        ['id' => 'shop', 'labelKey' => 'settings.tabShop', 'icon' => 'printer'],
        ['id' => 'pricing', 'labelKey' => 'settings.tabPricing', 'icon' => 'dollar'],
        ['id' => 'notifications', 'labelKey' => 'settings.tabNotifications', 'icon' => 'bell'],
    ])
    <div x-data="settingsPage()">
        <x-app.page-header title="settings.title" subtitle="settings.subtitle" />

        <div class="surface-card rounded-2xl border p-5">
            {{-- Tab nav --}}
            <div class="flex flex-wrap gap-1 border-b border-themed">
                @foreach ($tabs as $t)
                    <button type="button" @click="tab = '{{ $t['id'] }}'"
                        class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                        :class="tab === '{{ $t['id'] }}' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-heading'">
                        <x-icon name="{{ $t['icon'] }}" :size="16" /> <span x-text="$t('{{ $t['labelKey'] }}')"></span>
                    </button>
                @endforeach
            </div>

            <div class="pt-6">
                {{-- Profile --}}
                <div x-show="tab === 'profile'">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('settings.profileName')"></label>
                            <input :value="$store.auth.user?.name" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('settings.profileEmail')"></label>
                            <input type="email" :value="$store.auth.user?.email" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('settings.profileRole')"></label>
                            <input :value="$store.auth.user?.role" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button type="button" @click="$store.ui.notifySuccess($t('settings.saved'))" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                    </div>
                </div>

                {{-- Shop --}}
                <div x-show="tab === 'shop'" x-cloak>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('settings.shopName')"></label>
                            <input value="Gráfica Express" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('settings.shopPhone')"></label>
                            <input value="(11) 4000-1000" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5 sm:col-span-2">
                            <label class="block text-sm font-medium text-heading" x-text="$t('settings.shopAddress')"></label>
                            <input value="Av. da Impressão, 1000 — São Paulo, SP" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button type="button" @click="$store.ui.notifySuccess($t('settings.saved'))" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                    </div>
                </div>

                {{-- Pricing --}}
                <div x-show="tab === 'pricing'" x-cloak>
                    <p class="mb-4 text-sm text-muted" x-text="$t('settings.pricingIntro')"></p>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('settings.pricingMargin')"></label>
                            <input type="number" value="35" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('settings.pricingUrgent')"></label>
                            <input type="number" value="20" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('settings.pricingMinOrder')"></label>
                            <input type="number" value="50" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button type="button" @click="$store.ui.notifySuccess($t('settings.saved'))" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                    </div>
                </div>

                {{-- Notifications --}}
                <div x-show="tab === 'notifications'" x-cloak>
                    <ul class="divide-y divide-themed">
                        <template x-for="row in notifRows" :key="row.key">
                            <li class="flex items-center justify-between py-4">
                                <span class="text-sm text-body" x-text="$t(row.labelKey)"></span>
                                <button type="button" @click="notifs[row.key] = !notifs[row.key]"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition"
                                    :class="notifs[row.key] ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white transition" :class="notifs[row.key] ? 'translate-x-6' : 'translate-x-1'"></span>
                                </button>
                            </li>
                        </template>
                    </ul>
                    <div class="mt-6 flex justify-end">
                        <button type="button" @click="$store.ui.notifySuccess($t('settings.saved'))" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function settingsPage() {
                return {
                    tab: 'profile',
                    notifs: { newOrder: true, newQuote: true, stageChange: true, marketing: false },
                    notifRows: [
                        { key: 'newOrder', labelKey: 'settings.notifNewOrder' },
                        { key: 'newQuote', labelKey: 'settings.notifNewQuote' },
                        { key: 'stageChange', labelKey: 'settings.notifStageChange' },
                        { key: 'marketing', labelKey: 'settings.notifMarketing' },
                    ],
                };
            }
        </script>
    @endpush
</x-layout.app>
