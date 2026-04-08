@props(['class' => ''])

<button
    type="button"
    onclick="(function(){var r=document.documentElement.classList;r.toggle('dark');localStorage.setItem('theme',document.documentElement.classList.contains('dark')?'dark':'light');})()"
    class="inline-flex items-center justify-center rounded-xl border border-zinc-200 bg-white p-2 text-zinc-600 shadow-sm transition hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:border-zinc-600 dark:hover:bg-zinc-800 {{ $class }}"
    aria-label="{{ __('Toggle dark mode') }}"
>
    <span class="dark:hidden">
        <x-icons.sun class="h-5 w-5" />
    </span>
    <span class="hidden dark:inline">
        <x-icons.moon class="h-5 w-5" />
    </span>
</button>
