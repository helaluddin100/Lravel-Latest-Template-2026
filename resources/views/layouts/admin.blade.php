<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $pageTitle ? $pageTitle.' — ' : '' }}{{ config('app.name', 'Laravel') }}</title>

        @include('partials.theme-init')

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite([
            'resources/css/app.css',
            'resources/js/app.js',
            'resources/js/admin-charts.js',
        ])
    </head>
    <body
        class="h-full font-sans text-slate-900 antialiased dark:text-slate-100"
        @keydown.escape.window="$store.adminLayout.closeMobileSidebar()"
    >
        <div
            x-show="$store.adminLayout.mobileSidebar"
            x-transition.opacity
            class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden"
            style="display: none;"
            @click="$store.adminLayout.closeMobileSidebar()"
            aria-hidden="true"
        ></div>

        <div class="min-h-full bg-slate-50 dark:bg-[#0b1120]">
            <x-admin.sidebar />

            <div class="w-full min-w-0 lg:pl-72">
                <x-admin.topbar :title="$pageTitle" :subtitle="$pageSubtitle" />

                <main class="min-h-[calc(100vh-4rem)] w-full max-w-none px-4 py-6 sm:px-5 lg:px-6 lg:py-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
