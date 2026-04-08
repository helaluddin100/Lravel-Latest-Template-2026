<x-admin-layout :page-title="__('Table')" :page-subtitle="__('Static rows for layout preview.')">
    <div class="w-full max-w-none">
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-700/80 dark:bg-slate-800/50">
                <div class="flex flex-col gap-4 border-b border-slate-200 px-6 py-4 dark:border-slate-700 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Products') }}</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('Sample inventory') }}</p>
                    </div>
                    <div class="flex gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <x-icons.table-cells class="h-3.5 w-3.5" />
                            {{ __('Read-only') }}
                        </span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/80 dark:border-slate-700 dark:bg-slate-900/40">
                                <th class="px-6 py-3 font-medium text-slate-600 dark:text-slate-400">{{ __('SKU') }}</th>
                                <th class="px-6 py-3 font-medium text-slate-600 dark:text-slate-400">{{ __('Name') }}</th>
                                <th class="px-6 py-3 font-medium text-slate-600 dark:text-slate-400">{{ __('Category') }}</th>
                                <th class="px-6 py-3 text-end font-medium text-slate-600 dark:text-slate-400">{{ __('Price') }}</th>
                                <th class="px-6 py-3 text-end font-medium text-slate-600 dark:text-slate-400">{{ __('Stock') }}</th>
                                <th class="px-6 py-3 text-center font-medium text-slate-600 dark:text-slate-400">{{ __('Status') }}</th>
                                <th class="px-6 py-3 text-end font-medium text-slate-600 dark:text-slate-400"><span class="sr-only">{{ __('Actions') }}</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/80">
                            @foreach ([
                                ['sku' => 'SKU-001', 'name' => 'Silver chain 18"', 'cat' => 'Necklace', 'price' => '৳2,400', 'stock' => 24, 'ok' => true],
                                ['sku' => 'SKU-014', 'name' => 'Gold ring 22k', 'cat' => 'Ring', 'price' => '৳8,900', 'stock' => 3, 'ok' => true],
                                ['sku' => 'SKU-022', 'name' => 'Pearl studs', 'cat' => 'Earrings', 'price' => '৳1,150', 'stock' => 0, 'ok' => false],
                                ['sku' => 'SKU-031', 'name' => 'Bracelet cuff', 'cat' => 'Bracelet', 'price' => '৳3,200', 'stock' => 11, 'ok' => true],
                                ['sku' => 'SKU-044', 'name' => 'Pendant lotus', 'cat' => 'Pendant', 'price' => '৳950', 'stock' => 48, 'ok' => true],
                            ] as $row)
                            <tr class="transition hover:bg-slate-50/80 dark:hover:bg-slate-900/30">
                                <td class="whitespace-nowrap px-6 py-3 font-mono text-xs text-slate-500 dark:text-slate-400">{{ $row['sku'] }}</td>
                                <td class="px-6 py-3 font-medium text-slate-900 dark:text-white">{{ $row['name'] }}</td>
                                <td class="px-6 py-3 text-slate-600 dark:text-slate-400">{{ $row['cat'] }}</td>
                                <td class="whitespace-nowrap px-6 py-3 text-end tabular-nums text-slate-900 dark:text-white">{{ $row['price'] }}</td>
                                <td class="whitespace-nowrap px-6 py-3 text-end tabular-nums text-slate-600 dark:text-slate-400">{{ $row['stock'] }}</td>
                                <td class="px-6 py-3 text-center">
                                    @if ($row['ok'] && $row['stock'] > 0)
                                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400">{{ __('Active') }}</span>
                                    @elseif ($row['stock'] === 0)
                                        <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-950/40 dark:text-amber-300">{{ __('Out of stock') }}</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-400">{{ __('Draft') }}</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-3 text-end">
                                    <button type="button" class="inline-flex rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-slate-200" aria-label="{{ __('Actions') }}">
                                        <x-icons.ellipsis-vertical class="h-5 w-5" />
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
        </div>
    </div>
</x-admin-layout>
