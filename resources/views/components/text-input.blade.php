@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full rounded-xl border-zinc-300 bg-white text-zinc-900 shadow-sm transition placeholder:text-zinc-400 focus:border-accent-500 focus:ring-accent-500 dark:border-zinc-600 dark:bg-zinc-950 dark:text-zinc-100 dark:placeholder:text-zinc-500']) }}>
