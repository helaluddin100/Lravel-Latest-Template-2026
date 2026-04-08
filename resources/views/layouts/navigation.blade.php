<nav x-data="{ open: false }" class="border-b border-zinc-200/80 bg-white/90 backdrop-blur dark:border-zinc-800 dark:bg-zinc-900/90">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
            <div class="flex">
                <div class="flex shrink-0 items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 rounded-lg outline-none ring-accent-500 focus-visible:ring-2">
                        <x-application-logo class="h-8 w-8 text-accent-600 dark:text-accent-400" />
                        <span class="hidden font-semibold tracking-tight text-zinc-900 sm:inline dark:text-zinc-100">{{ config('app.name') }}</span>
                    </a>
                </div>

                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        <span class="inline-flex items-center gap-1.5">
                            <x-icons.chart-bar class="h-4 w-4 opacity-70" />
                            {{ __('Dashboard') }}
                        </span>
                    </x-nav-link>
                    <x-nav-link :href="route('ui.table')" :active="request()->routeIs('ui.table')">
                        <span class="inline-flex items-center gap-1.5">
                            <x-icons.table-cells class="h-4 w-4 opacity-70" />
                            {{ __('Table') }}
                        </span>
                    </x-nav-link>
                    <x-nav-link :href="route('ui.form')" :active="request()->routeIs('ui.form')">
                        <span class="inline-flex items-center gap-1.5">
                            <x-icons.document-text class="h-4 w-4 opacity-70" />
                            {{ __('Form') }}
                        </span>
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden items-center gap-2 sm:ms-6 sm:flex">
                <x-theme-toggle class="!p-2" />

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" class="inline-flex items-center gap-2 rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm font-medium text-zinc-700 shadow-sm transition hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200 dark:hover:border-zinc-600 dark:hover:bg-zinc-800">
                            <span class="max-w-[10rem] truncate">{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4 shrink-0 text-zinc-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center gap-1 sm:hidden">
                <x-theme-toggle class="!p-1.5" />
                <button type="button" @click="open = ! open" class="inline-flex items-center justify-center rounded-lg p-2 text-zinc-500 transition hover:bg-zinc-100 hover:text-zinc-800 dark:hover:bg-zinc-800 dark:hover:text-zinc-200">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-zinc-200 dark:border-zinc-800 sm:hidden">
        <div class="space-y-1 px-2 pb-3 pt-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('ui.table')" :active="request()->routeIs('ui.table')">
                {{ __('Table') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('ui.form')" :active="request()->routeIs('ui.form')">
                {{ __('Form') }}
            </x-responsive-nav-link>
        </div>

        <div class="border-t border-zinc-200 pb-3 dark:border-zinc-800">
            <div class="px-4 pt-4">
                <div class="truncate font-medium text-zinc-900 dark:text-zinc-100">{{ Auth::user()->name }}</div>
                <div class="truncate text-sm text-zinc-500 dark:text-zinc-400">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
