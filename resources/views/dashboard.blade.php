<x-admin-layout :page-title="__('Dashboard')" :page-subtitle="__('Overview & analytics')">
    <div class="w-full max-w-none space-y-6">
        {{-- KPI row --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="flex gap-4 overflow-hidden rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700/80 dark:bg-slate-800/50">
                <div class="w-1 shrink-0 rounded-full bg-blue-500"></div>
                <div class="flex min-w-0 flex-1 items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Total Revenue') }}</p>
                        <p class="mt-1 text-2xl font-semibold tabular-nums text-slate-900 dark:text-white">$666,311.65</p>
                        <p class="mt-1 text-xs font-semibold text-emerald-500">+100%</p>
                    </div>
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-blue-500/15 text-blue-600 dark:text-blue-400">
                        <x-icons.dollar class="h-6 w-6" />
                    </div>
                </div>
            </div>
            <div class="flex gap-4 overflow-hidden rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700/80 dark:bg-slate-800/50">
                <div class="w-1 shrink-0 rounded-full bg-emerald-500"></div>
                <div class="flex min-w-0 flex-1 items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Total Orders') }}</p>
                        <p class="mt-1 text-2xl font-semibold tabular-nums text-slate-900 dark:text-white">17</p>
                        <p class="mt-1 text-xs font-semibold text-emerald-500">+100%</p>
                    </div>
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-400">
                        <x-icons.shopping-bag class="h-6 w-6" />
                    </div>
                </div>
            </div>
            <div class="flex gap-4 overflow-hidden rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700/80 dark:bg-slate-800/50">
                <div class="w-1 shrink-0 rounded-full bg-violet-500"></div>
                <div class="flex min-w-0 flex-1 items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Total Customers') }}</p>
                        <p class="mt-1 text-2xl font-semibold tabular-nums text-slate-900 dark:text-white">5</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('Active B2B clients') }}</p>
                    </div>
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-violet-500/15 text-violet-600 dark:text-violet-400">
                        <x-icons.user-group class="h-6 w-6" />
                    </div>
                </div>
            </div>
            <div class="flex gap-4 overflow-hidden rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700/80 dark:bg-slate-800/50">
                <div class="w-1 shrink-0 rounded-full bg-amber-500"></div>
                <div class="flex min-w-0 flex-1 items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Total Products') }}</p>
                        <p class="mt-1 text-2xl font-semibold tabular-nums text-slate-900 dark:text-white">12</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('In catalog') }}</p>
                    </div>
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-amber-500/15 text-amber-600 dark:text-amber-400">
                        <x-icons.cube class="h-6 w-6" />
                    </div>
                </div>
            </div>
        </div>

        {{-- Secondary stats --}}
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white px-5 py-4 shadow-sm dark:border-slate-700/80 dark:bg-slate-800/50">
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ __('Average Order Value') }}</p>
                <p class="mt-1 text-xl font-semibold tabular-nums text-slate-900 dark:text-white">$39,194.80</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white px-5 py-4 shadow-sm dark:border-slate-700/80 dark:bg-slate-800/50">
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ __('Conversion Rate') }}</p>
                <p class="mt-1 text-xl font-semibold tabular-nums text-slate-900 dark:text-white">34.0%</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white px-5 py-4 shadow-sm dark:border-slate-700/80 dark:bg-slate-800/50">
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ __('Revenue Growth') }}</p>
                <p class="mt-1 text-xl font-semibold tabular-nums text-emerald-500">+100.0%</p>
            </div>
        </div>

        {{-- Charts --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700/80 dark:bg-slate-800/50">
                <h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Revenue Overview') }}</h3>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ __('Static chart — connect API later') }}</p>
                <div class="mt-4 h-72 w-full">
                    <canvas id="admin-chart-revenue"></canvas>
                </div>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700/80 dark:bg-slate-800/50">
                <h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Orders Overview') }}</h3>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ __('Monthly volume (mock)') }}</p>
                <div class="mt-4 h-72 w-full">
                    <canvas id="admin-chart-orders"></canvas>
                </div>
            </div>
        </div>

        {{-- Tables --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-700/80 dark:bg-slate-800/50">
                <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Top Customers') }}</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/80 dark:border-slate-700 dark:bg-slate-900/40">
                                <th class="whitespace-nowrap px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Customer') }}</th>
                                <th class="whitespace-nowrap px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Orders') }}</th>
                                <th class="whitespace-nowrap px-5 py-3 text-end text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Revenue') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/80">
                            @foreach ([
                                ['Acme Jewels', '4', '$128,400'],
                                ['Nova Retail', '3', '$96,200'],
                                ['City Gold', '2', '$45,890'],
                                ['Pearl & Co.', '2', '$38,120'],
                            ] as $cells)
                                <tr class="dark:hover:bg-slate-900/30">
                                    <td class="px-5 py-3 font-medium text-slate-900 dark:text-white">{{ $cells[0] }}</td>
                                    <td class="px-5 py-3 tabular-nums text-slate-600 dark:text-slate-300">{{ $cells[1] }}</td>
                                    <td class="px-5 py-3 text-end tabular-nums text-slate-900 dark:text-white">{{ $cells[2] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-700/80 dark:bg-slate-800/50">
                <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Top Products') }}</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/80 dark:border-slate-700 dark:bg-slate-900/40">
                                <th class="whitespace-nowrap px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Product') }}</th>
                                <th class="whitespace-nowrap px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Sales') }}</th>
                                <th class="whitespace-nowrap px-5 py-3 text-end text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Revenue') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/80">
                            @foreach ([
                                ['Gold ring 22k', '24', '$42,800'],
                                ['Silver chain 18"', '18', '$31,200'],
                                ['Pearl studs', '31', '$18,450'],
                                ['Bracelet cuff', '12', '$14,200'],
                            ] as $row)
                                @php($cells = $row)
                                <tr class="dark:hover:bg-slate-900/30">
                                    <td class="px-5 py-3 font-medium text-slate-900 dark:text-white">{{ $cells[0] }}</td>
                                    <td class="px-5 py-3 tabular-nums text-slate-600 dark:text-slate-300">{{ $cells[1] }}</td>
                                    <td class="px-5 py-3 text-end tabular-nums text-slate-900 dark:text-white">{{ $cells[2] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
