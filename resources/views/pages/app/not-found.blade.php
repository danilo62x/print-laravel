<x-layout.blank :pageTitle="$pageTitle ?? null">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 text-center" style="background-color: var(--tx-body-bg)" x-data>
        <span class="flex h-20 w-20 items-center justify-center rounded-3xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
            <x-icon name="printer" :size="40" />
        </span>
        <p class="mt-8 text-6xl font-bold text-heading">404</p>
        <h1 class="mt-3 text-xl font-semibold text-heading" x-text="$t('notFound.title')"></h1>
        <p class="mt-2 max-w-sm text-sm text-muted" x-text="$t('notFound.subtitle')"></p>
        <div class="mt-8 flex gap-3">
            <a href="{{ route('home') }}" class="flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                <x-icon name="arrow-left" :size="16" /> <span x-text="$t('notFound.home')"></span>
            </a>
            <template x-if="$store.auth.isAuthenticated">
                <a href="{{ route('dashboard') }}" class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('notFound.dashboard')"></a>
            </template>
        </div>
    </div>
</x-layout.blank>
