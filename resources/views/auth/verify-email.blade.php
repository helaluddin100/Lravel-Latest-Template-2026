<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-50">{{ __('Verify email') }}</h1>
        <p class="mt-2 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">
            {{ __('Thanks for signing up. Please verify your email using the link we sent. You can request another below.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm font-medium text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/50 dark:text-emerald-200">
            {{ __('A new verification link has been sent.') }}
        </div>
    @endif

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                {{ __('Resend email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="link-muted w-full text-center sm:w-auto">
                {{ __('Log out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
