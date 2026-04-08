<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @include('partials.theme-init')

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-zinc-900 antialiased dark:text-zinc-100">
        <div class="relative min-h-screen overflow-hidden bg-gradient-to-b from-zinc-100 via-zinc-50 to-white dark:from-zinc-950 dark:via-zinc-950 dark:to-zinc-900">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_80%_50%_at_50%_-20%,rgba(124,58,237,0.12),transparent)] dark:bg-[radial-gradient(ellipse_80%_50%_at_50%_-20%,rgba(139,92,246,0.15),transparent)]"></div>

            <div class="absolute end-4 top-4 z-10 sm:end-6 sm:top-6">
                <x-theme-toggle />
            </div>

            <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6">
                <a href="/" class="mb-8 flex flex-col items-center gap-2 transition-opacity hover:opacity-80">
                    <x-application-logo class="h-10 w-10 text-accent-600 dark:text-accent-400" />
                    <span class="text-sm font-semibold tracking-tight text-zinc-800 dark:text-zinc-200">{{ config('app.name') }}</span>
                </a>

                <div class="card-surface w-full max-w-md px-8 py-8 sm:px-10 sm:py-10">
                    {{ $slot }}
                </div>

                <p class="mt-8 text-center text-xs text-zinc-500 dark:text-zinc-500">
                    &copy; {{ date('Y') }} {{ config('app.name') }}
                </p>
            </div>
        </div>
    </body>
</html>
