@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-s-4 border-accent-500 bg-accent-50 py-2 pe-4 ps-3 text-start text-base font-medium text-accent-800 transition dark:bg-accent-950/40 dark:text-accent-200'
            : 'block w-full border-s-4 border-transparent py-2 pe-4 ps-3 text-start text-base font-medium text-zinc-600 transition hover:border-zinc-300 hover:bg-zinc-50 hover:text-zinc-900 dark:text-zinc-400 dark:hover:border-zinc-600 dark:hover:bg-zinc-800 dark:hover:text-zinc-100';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
