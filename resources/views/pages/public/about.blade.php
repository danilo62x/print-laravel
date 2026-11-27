<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($values = [
        ['icon' => 'shield-check', 'titleKey' => 'about.value1Title', 'descKey' => 'about.value1Desc'],
        ['icon' => 'zap', 'titleKey' => 'about.value2Title', 'descKey' => 'about.value2Desc'],
        ['icon' => 'message-circle', 'titleKey' => 'about.value3Title', 'descKey' => 'about.value3Desc'],
    ])
    @php($stats = [
        ['value' => '12', 'key' => 'about.statYears'],
        ['value' => '8.500+', 'key' => 'about.statClients'],
        ['value' => '120k', 'key' => 'about.statPrints'],
    ])
    <div class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-500 text-white shadow-theme-md">
                <x-icon name="printer" :size="26" />
            </span>
            <h1 class="mt-5 text-3xl font-bold text-heading" x-text="$t('about.title')"></h1>
            <p class="mt-2 text-muted" x-text="$t('about.subtitle')"></p>
            <p class="mx-auto mt-6 max-w-2xl text-sm text-body" x-text="$t('about.intro')"></p>
        </div>

        <div class="mt-12 grid gap-5 sm:grid-cols-3">
            @foreach ($stats as $s)
                <div class="surface-card rounded-2xl border p-6 text-center">
                    <p class="text-3xl font-bold text-brand-600 dark:text-brand-400">{{ $s['value'] }}</p>
                    <p class="mt-1 text-sm text-muted" x-text="$t('{{ $s['key'] }}')"></p>
                </div>
            @endforeach
        </div>

        <div class="mt-12 rounded-3xl bg-brand-50 p-8 text-center dark:bg-brand-500/10">
            <h2 class="text-xl font-bold text-heading" x-text="$t('about.missionTitle')"></h2>
            <p class="mx-auto mt-3 max-w-2xl text-sm text-body" x-text="$t('about.missionText')"></p>
        </div>

        <div class="mt-12">
            <h2 class="text-center text-2xl font-bold text-heading" x-text="$t('about.valuesTitle')"></h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-3">
                @foreach ($values as $v)
                    <div class="surface-card rounded-2xl border p-6 text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $v['icon'] }}" :size="22" />
                        </span>
                        <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('{{ $v['titleKey'] }}')"></h3>
                        <p class="mt-2 text-sm text-muted" x-text="$t('{{ $v['descKey'] }}')"></p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layout.public>
