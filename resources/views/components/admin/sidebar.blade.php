@php
    $navItem = fn (bool $active) => $active
        ? 'flex items-center gap-3 rounded-lg bg-accent-600 px-3 py-2.5 text-sm font-medium text-white shadow-sm dark:bg-slate-700/90'
        : 'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800/70 dark:hover:text-white';

    $subItem = 'block rounded-md py-2 pl-11 pr-3 text-sm text-slate-500 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800/50 dark:hover:text-slate-200';
@endphp

<aside
    class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full transform border-r border-slate-200 bg-white shadow-xl transition-transform duration-200 ease-out dark:border-slate-800 dark:bg-[#0f172a] lg:translate-x-0"
    :class="{ 'translate-x-0': $store.adminLayout.mobileSidebar }"
    aria-label="{{ __('Main navigation') }}"
>
    <div class="flex h-16 shrink-0 items-center gap-2 border-b border-slate-200 px-5 dark:border-slate-800/80">
        <x-application-logo class="h-9 w-9 shrink-0 text-accent-600 dark:text-accent-400" />
        <div class="min-w-0">
            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ config('app.name') }}</p>
            <p class="truncate text-xs text-slate-500 dark:text-slate-500">{{ __('Admin') }}</p>
        </div>
    </div>

    <nav class="scrollbar-thin h-[calc(100vh-4rem)] overflow-y-auto px-3 py-4 pb-8">
        <ul class="space-y-0.5">
            <li>
                <a href="{{ route('dashboard') }}" @class([$navItem(request()->routeIs('dashboard'))])>
                    <x-icons.chart-bar class="h-5 w-5 shrink-0 opacity-80" />
                    {{ __('Dashboard') }}
                </a>
            </li>

            <li x-data="{ open: false }">
                <button type="button" @click="open = !open" class="{{ $navItem(false) }} w-full justify-between text-left">
                    <span class="flex items-center gap-3">
                        <x-icons.shopping-bag class="h-5 w-5 shrink-0 opacity-80" />
                        {{ __('Orders') }}
                    </span>
                    <x-icons.chevron-down class="h-4 w-4 shrink-0 opacity-60 transition-transform" x-bind:class="{ 'rotate-180': open }" />
                </button>
                <ul x-show="open" x-transition class="mt-1 space-y-0.5 border-l border-slate-200 ml-3 pl-2 dark:border-slate-700/60">
                    <li><a href="#" class="{{ $subItem }}">{{ __('All orders') }}</a></li>
                    <li><a href="#" class="{{ $subItem }}">{{ __('Pending') }}</a></li>
                </ul>
            </li>

            <li x-data="{ open: false }">
                <button type="button" @click="open = !open" class="{{ $navItem(false) }} w-full justify-between text-left">
                    <span class="flex items-center gap-3">
                        <x-icons.cube class="h-5 w-5 shrink-0 opacity-80" />
                        {{ __('Product Setup') }}
                    </span>
                    <x-icons.chevron-down class="h-4 w-4 shrink-0 opacity-60 transition-transform" x-bind:class="{ 'rotate-180': open }" />
                </button>
                <ul x-show="open" x-transition class="mt-1 space-y-0.5 border-l border-slate-200 ml-3 pl-2 dark:border-slate-700/60">
                    <li><a href="#" class="{{ $subItem }}">{{ __('Products') }}</a></li>
                    <li><a href="#" class="{{ $subItem }}">{{ __('Categories') }}</a></li>
                </ul>
            </li>

            <li><a href="#" @class([$navItem(false)])><x-icons.tag-simple class="h-5 w-5 shrink-0 opacity-80" />{{ __('Price Setup') }}</a></li>
            <li><a href="#" @class([$navItem(false)])><x-icons.archive-box class="h-5 w-5 shrink-0 opacity-80" />{{ __('Stock Setup') }}</a></li>
            <li><a href="#" @class([$navItem(false)])><x-icons.user-group class="h-5 w-5 shrink-0 opacity-80" />{{ __('Customers') }}</a></li>
            <li><a href="#" @class([$navItem(false)])><x-icons.chart-bar class="h-5 w-5 shrink-0 opacity-80" />{{ __('Analytics') }}</a></li>
            <li><a href="#" @class([$navItem(false)])><x-icons.photo class="h-5 w-5 shrink-0 opacity-80" />{{ __('Sliders') }}</a></li>
            <li><a href="#" @class([$navItem(false)])><x-icons.megaphone class="h-5 w-5 shrink-0 opacity-80" />{{ __('Announcements') }}</a></li>
            <li><a href="#" @class([$navItem(false)])><x-icons.sparkles class="h-5 w-5 shrink-0 opacity-80" />{{ __('Promotions') }}</a></li>
            <li><a href="#" @class([$navItem(false)])><x-icons.window class="h-5 w-5 shrink-0 opacity-80" />{{ __('Promotional Popup') }}</a></li>
            <li><a href="#" @class([$navItem(false)])><x-icons.clipboard class="h-5 w-5 shrink-0 opacity-80" />{{ __('Notices') }}</a></li>
            <li><a href="#" @class([$navItem(false)])><x-icons.chat-bubble class="h-5 w-5 shrink-0 opacity-80" />{{ __('Inquiries') }}</a></li>

            <li x-data="{ open: false }">
                <button type="button" @click="open = !open" class="{{ $navItem(false) }} w-full justify-between text-left">
                    <span class="flex items-center gap-3">
                        <x-icons.shield-check class="h-5 w-5 shrink-0 opacity-80" />
                        {{ __('Role & Permission') }}
                    </span>
                    <x-icons.chevron-down class="h-4 w-4 shrink-0 opacity-60 transition-transform" x-bind:class="{ 'rotate-180': open }" />
                </button>
                <ul x-show="open" x-transition class="mt-1 space-y-0.5 border-l border-slate-200 ml-3 pl-2 dark:border-slate-700/60">
                    <li><a href="#" class="{{ $subItem }}">{{ __('Roles') }}</a></li>
                    <li><a href="#" class="{{ $subItem }}">{{ __('Permissions') }}</a></li>
                </ul>
            </li>

            <li class="my-3 border-t border-slate-200 pt-3 dark:border-slate-800">
                <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">{{ __('UI template') }}</p>
            </li>
            <li>
                <a href="{{ route('ui.table') }}" @class([$navItem(request()->routeIs('ui.table'))])>
                    <x-icons.table-cells class="h-5 w-5 shrink-0 opacity-80" />
                    {{ __('Table') }}
                </a>
            </li>
            <li>
                <a href="{{ route('ui.form') }}" @class([$navItem(request()->routeIs('ui.form'))])>
                    <x-icons.document-text class="h-5 w-5 shrink-0 opacity-80" />
                    {{ __('Form') }}
                </a>
            </li>

            <li class="pt-2">
                <a href="{{ route('profile.edit') }}" @class([$navItem(request()->routeIs('profile.*'))])>
                    <x-icons.cog-6-tooth class="h-5 w-5 shrink-0 opacity-80" />
                    {{ __('Settings') }}
                </a>
            </li>
        </ul>
    </nav>
</aside>
