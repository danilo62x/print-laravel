<x-layout.blank :pageTitle="$pageTitle ?? null">
    <div class="relative flex min-h-screen items-center justify-center bg-gradient-to-br from-brand-50 via-white to-brand-100 px-4 py-10 dark:from-gray-900 dark:via-gray-dark dark:to-gray-900"
        x-data="{ showPassword: false }">
        <div class="absolute inset-0 -z-10 overflow-hidden">
            <div class="absolute -top-32 -right-32 h-96 w-96 rounded-full bg-brand-200/40 blur-3xl dark:bg-brand-500/10"></div>
            <div class="absolute -bottom-32 -left-32 h-96 w-96 rounded-full bg-warning-100/60 blur-3xl dark:bg-brand-700/10"></div>
        </div>

        <div class="w-full max-w-md">
            <div class="mb-6 flex flex-col items-center">
                <a href="{{ route('home') }}" class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-500 text-white shadow-theme-md">
                    <x-icon name="printer" :size="26" />
                </a>
                <h1 class="mt-5 text-title-sm font-bold text-heading" x-text="$t('auth.registerTitle')"></h1>
                <p class="mt-2 text-center text-sm text-muted" x-text="$t('auth.registerSubtitle')"></p>
            </div>

            <div class="surface-card rounded-2xl border p-6 shadow-theme-md md:p-8">
                <form method="POST" action="{{ route('register.submit') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" for="name" x-text="$t('auth.name')"></label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="user" :size="18" /></span>
                            <input id="name" type="text" name="name" required value="{{ old('name') }}"
                                class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                        </div>
                        @error('name')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" for="email" x-text="$t('auth.email')"></label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="mail" :size="18" /></span>
                            <input id="email" type="email" name="email" required value="{{ old('email') }}"
                                class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                        </div>
                        @error('email')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" for="password" x-text="$t('auth.password')"></label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="lock" :size="18" /></span>
                            <input id="password" name="password" :type="showPassword ? 'text' : 'password'" required placeholder="••••••••"
                                class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-10 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" @click="showPassword = !showPassword">
                                <template x-if="showPassword"><x-icon name="eye-off" :size="18" /></template>
                                <template x-if="!showPassword"><x-icon name="eye" :size="18" /></template>
                            </button>
                        </div>
                        @error('password')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit"
                        class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-ring"
                        x-text="$t('auth.registerCta')"></button>
                </form>
            </div>

            <p class="mt-6 text-center text-sm text-muted">
                <span x-text="$t('auth.hasAccount')"></span>
                <a href="{{ route('login') }}" class="font-medium text-brand-500 hover:text-brand-600" x-text="$t('auth.loginCta')"></a>
            </p>
            <p class="mt-6 text-center text-xs text-muted">
                <a href="{{ route('home') }}" class="hover:text-brand-500">← <span x-text="$t('brand')"></span></a>
            </p>
        </div>
    </div>
</x-layout.blank>
