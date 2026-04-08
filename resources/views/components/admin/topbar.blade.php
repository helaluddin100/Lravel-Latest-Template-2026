@props([
    'title' => '',
    'subtitle' => null,
])

<header class="sticky top-0 z-30 flex h-16 w-full shrink-0 items-center justify-between gap-4 border-b border-slate-200/80 bg-white/95 px-4 backdrop-blur-md dark:border-slate-800 dark:bg-[#0f172a]/95 sm:px-5 lg:px-6">
    <div class="flex min-w-0 items-center gap-3">
        <button
            type="button"
            class="inline-flex rounded-lg border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800 lg:hidden"
            @click="$store.adminLayout.toggleMobileSidebar()"
            aria-label="{{ __('Open menu') }}"
        >
            <x-icons.bars-3 class="h-5 w-5" />
        </button>
        <div class="min-w-0">
            <h1 class="truncate text-lg font-semibold text-slate-900 dark:text-white">{{ $title ?: __('Dashboard') }}</h1>
            @if ($subtitle)
                <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $subtitle }}</p>
            @endif
        </div>
    </div>

    <div class="flex items-center gap-2 sm:gap-3">
        <x-theme-toggle class="!border-slate-200 !bg-white dark:!border-slate-700 dark:!bg-slate-800" />

        <button
            type="button"
            class="relative rounded-lg border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
            aria-label="{{ __('Notifications') }}"
        >
            <x-icons.bell class="h-5 w-5" />
            <span class="absolute end-1.5 top-1.5 h-2 w-2 rounded-full bg-red-500 ring-2 ring-white dark:ring-[#0f172a]"></span>
        </button>

        <x-dropdown align="right" width="48">
            <x-slot name="trigger">
                @php
                    $initial = mb_strtoupper(mb_substr(Auth::user()->name, 0, 1));
                @endphp
                <button
                    type="button"
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-accent-500 to-violet-600 text-sm font-semibold text-white shadow-sm ring-2 ring-white dark:ring-[#0f172a]"
                    aria-label="{{ __('Account menu') }}"
                >
                    {{ $initial }}
                </button>
            </x-slot>

            <x-slot name="content">
                <div class="border-b border-slate-100 px-4 py-3 dark:border-slate-800">
                    <p class="truncate text-sm font-medium text-slate-900 dark:text-white">{{ Auth::user()->name }}</p>
                    <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ Auth::user()->email }}</p>
                </div>
                <x-dropdown-link :href="route('profile.edit')">
                    {{ __('Profile & settings') }}
                </x-dropdown-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-dropdown-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log out') }}
                    </x-dropdown-link>
                </form>
            </x-slot>
        </x-dropdown>
    </div>
</header>
