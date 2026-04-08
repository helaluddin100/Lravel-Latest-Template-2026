<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-50">{{ __('Forgot password') }}</h1>
        <p class="mt-2 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">
            {{ __('No problem. Tell us your email and we will send a reset link.') }}
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a class="link-muted flex items-center justify-center sm:me-auto" href="{{ route('login') }}">
                {{ __('Back to sign in') }}
            </a>
            <x-primary-button class="w-full sm:w-auto">
                {{ __('Email reset link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
