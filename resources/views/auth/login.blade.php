<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-50">{{ __('Sign in') }}</h1>
        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">{{ __('Welcome back. Enter your credentials to continue.') }}</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1.5 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-4">
            <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2">
                <input id="remember_me" type="checkbox" class="rounded-md border-zinc-300 text-accent-600 shadow-sm focus:ring-accent-500 dark:border-zinc-600 dark:bg-zinc-900" name="remember">
                <span class="text-sm text-zinc-600 dark:text-zinc-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            @if (Route::has('password.request'))
                <a class="link-muted order-2 sm:order-1" href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @endif

            <x-primary-button class="order-1 w-full sm:order-2 sm:w-auto">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        @if (Route::has('register'))
            <p class="border-t border-zinc-100 pt-5 text-center text-sm text-zinc-600 dark:border-zinc-800 dark:text-zinc-400">
                {{ __('No account?') }}
                <a class="link-muted font-medium text-accent-600 dark:text-accent-400" href="{{ route('register') }}">{{ __('Register') }}</a>
            </p>
        @endif
    </form>
</x-guest-layout>
