<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($info = [
        ['icon' => 'map-pin', 'key' => 'contact.address'],
        ['icon' => 'mail', 'text' => 'contato@graficaexpress.com'],
        ['icon' => 'phone', 'text' => '(11) 4000-1000'],
        ['icon' => 'clock', 'key' => 'contact.hours'],
    ])
    <div class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8" x-data="contactPage()">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-heading" x-text="$t('contact.title')"></h1>
            <p class="mt-2 text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-5">
            <div class="lg:col-span-3">
                <div class="surface-card rounded-2xl border p-6">
                    <form class="space-y-4" @submit.prevent="submit()">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-heading" x-text="$t('contact.name')"></label>
                                <input x-model="form.name" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.name ? 'border-error-500' : 'border-themed'" />
                                <p x-show="errors.name" x-cloak class="text-xs text-error-500" x-text="errors.name"></p>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-heading" x-text="$t('contact.email')"></label>
                                <input type="email" x-model="form.email" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.email ? 'border-error-500' : 'border-themed'" />
                                <p x-show="errors.email" x-cloak class="text-xs text-error-500" x-text="errors.email"></p>
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('contact.subject')"></label>
                            <input x-model="form.subject" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('contact.message')"></label>
                            <textarea x-model="form.message" rows="5" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.message ? 'border-error-500' : 'border-themed'"></textarea>
                            <p x-show="errors.message" x-cloak class="text-xs text-error-500" x-text="errors.message"></p>
                        </div>
                        <button type="submit" class="flex h-11 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="mail" :size="16" /> <span x-text="$t('contact.send')"></span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="surface-card rounded-2xl border p-6">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('contact.infoTitle')"></h2>
                    <ul class="mt-4 space-y-4">
                        @foreach ($info as $i)
                            <li class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                    <x-icon name="{{ $i['icon'] }}" :size="18" />
                                </span>
                                <span class="text-sm text-body" @if (isset($i['key'])) x-text="$t('{{ $i['key'] }}')" @endif>{{ $i['text'] ?? '' }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function contactPage() {
                return {
                    form: { name: '', email: '', subject: '', message: '' },
                    errors: {},
                    submit() {
                        const e = {};
                        if (!this.form.name.trim()) e.name = $t('contact.errors.name');
                        if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(this.form.email)) e.email = $t('contact.errors.email');
                        if (!this.form.message.trim()) e.message = $t('contact.errors.message');
                        this.errors = e;
                        if (Object.keys(e).length) return;
                        $store.ui.notifySuccess($t('contact.sent'));
                        this.form = { name: '', email: '', subject: '', message: '' };
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
