<x-admin-layout :page-title="__('Table')" :page-subtitle="__('Filters, pagination & row actions (demo data)')">
    {{-- Select2: CDN (এই ডেমো পেজে নিশ্চিত কাজ) — jQuery + Select2 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" crossorigin="anonymous">
    <style>
        /* ডার্ক মোড — অ্যাডমिन ব্যাকগ্রাউন্ডের সাথে মিল */
        html.dark .select2-container--default .select2-selection--single {
            background-color: #1e293b;
            border-color: #475569;
            min-height: 2.5rem;
        }
        html.dark .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #f1f5f9;
            line-height: 2.5rem;
            padding-left: 0.75rem;
        }
        html.dark .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: #94a3b8;
        }
        html.dark .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #94a3b8 transparent transparent transparent;
        }
        html.dark .select2-dropdown {
            background-color: #0f172a;
            border-color: #8b5cf6;
        }
        html.dark .select2-container--default .select2-search--dropdown .select2-search__field {
            background-color: #0b1120 !important;
            border: 1px solid #334155 !important;
            color: #e2e8f0 !important;
        }
        html.dark .select2-container--default .select2-results__option {
            background-color: #0f172a;
            color: #f1f5f9;
        }
        html.dark .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: #7c3aed;
            color: #fff;
        }
        html.dark .select2-container--default.select2-container--focus .select2-selection--single,
        html.dark .select2-container--default.select2-container--open .select2-selection--single {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 2px rgb(139 92 246 / 0.3);
        }
        .select2-container {
            display: block;
            width: 100% !important;
        }
        /* Select2 ডিফল্ট max-height ~200px — এখানে অল্প অপশন, পুরো লিস্ট দেখাও, স্ক্রলবার ছাড়া */
        .select2-container--default .select2-results__options {
            max-height: none !important;
            overflow-y: visible !important;
        }
    </style>

    <div class="w-full max-w-none">
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-700/80 dark:bg-slate-800/50">
            <div class="flex flex-col gap-4 border-b border-slate-200 px-4 py-4 dark:border-slate-700 sm:px-6 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Products') }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('Sample inventory — server-side filter & pagination') }}</p>
                </div>
            </div>

            {{-- Filters --}}
            <form id="table-filters-form" method="get" action="{{ route('ui.table') }}" class="border-b border-slate-200 bg-slate-50/90 px-4 py-4 dark:border-slate-700 dark:bg-slate-900/40 sm:px-6">
                <input type="hidden" name="page" value="1">
                <div class="flex flex-col gap-3 lg:flex-row lg:flex-wrap lg:items-end">
                    <div class="min-w-0 flex-1 lg:max-w-xs">
                        <label for="filter_q" class="mb-1 block text-xs font-medium text-slate-600 dark:text-slate-400">{{ __('Search') }}</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute start-3 top-1/2 -translate-y-1/2 text-slate-400">
                                <x-icons.magnifying-glass class="h-4 w-4" />
                            </span>
                            <input
                                id="filter_q"
                                type="search"
                                name="q"
                                value="{{ $filters['q'] }}"
                                placeholder="{{ __('Name or SKU…') }}"
                                class="block w-full rounded-lg border-slate-300 bg-white py-2 pe-3 ps-9 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-accent-500 focus:ring-accent-500 dark:border-slate-600 dark:bg-slate-950 dark:text-slate-100"
                            />
                        </div>
                    </div>
                    <div class="w-full sm:w-44">
                        <label for="filter_category" class="mb-1 block text-xs font-medium text-slate-600 dark:text-slate-400">{{ __('Category') }}</label>
                        <x-ui.select-enhanced
                            id="filter_category"
                            name="category"
                            :placeholder="__('All categories')"
                            allow-clear
                            class="focus:border-accent-500 focus:ring-accent-500"
                        >
                            <option value="" @selected($filters['category'] === '')></option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected($filters['category'] === $cat)>{{ $cat }}</option>
                            @endforeach
                        </x-ui.select-enhanced>
                    </div>
                    <div class="w-full sm:w-40">
                        <label for="filter_status" class="mb-1 block text-xs font-medium text-slate-600 dark:text-slate-400">{{ __('Status') }}</label>
                        <x-ui.select-enhanced
                            id="filter_status"
                            name="status"
                            class="focus:border-accent-500 focus:ring-accent-500"
                        >
                            <option value="all" @selected($filters['status'] === 'all')>{{ __('All statuses') }}</option>
                            <option value="active" @selected($filters['status'] === 'active')>{{ __('Active') }}</option>
                            <option value="out" @selected($filters['status'] === 'out')>{{ __('Out of stock') }}</option>
                            <option value="draft" @selected($filters['status'] === 'draft')>{{ __('Draft') }}</option>
                        </x-ui.select-enhanced>
                    </div>
                    <div class="w-full sm:w-36">
                        <label for="filter_per_page" class="mb-1 block text-xs font-medium text-slate-600 dark:text-slate-400">{{ __('Per page') }}</label>
                        <x-ui.select-enhanced
                            id="filter_per_page"
                            name="per_page"
                            :placeholder="__('Per page')"
                            class="focus:border-accent-500 focus:ring-accent-500"
                        >
                            @foreach ([5, 10, 15, 25] as $n)
                                <option value="{{ $n }}" @selected((int) $filters['per_page'] === $n)>{{ $n }}</option>
                            @endforeach
                        </x-ui.select-enhanced>
                    </div>
                    <div class="flex flex-wrap gap-2 pt-1 lg:pt-0">
                        <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-accent-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent-500">
                            {{ __('Apply') }}
                        </button>
                        <a href="{{ route('ui.table') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                            {{ __('Reset') }}
                        </a>
                    </div>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/80 dark:border-slate-700 dark:bg-slate-900/40">
                            <th class="px-4 py-3 font-medium text-slate-600 dark:text-slate-400 sm:px-6">{{ __('SKU') }}</th>
                            <th class="px-4 py-3 font-medium text-slate-600 dark:text-slate-400 sm:px-6">{{ __('Name') }}</th>
                            <th class="px-4 py-3 font-medium text-slate-600 dark:text-slate-400 sm:px-6">{{ __('Category') }}</th>
                            <th class="px-4 py-3 text-end font-medium text-slate-600 dark:text-slate-400 sm:px-6">{{ __('Price') }}</th>
                            <th class="px-4 py-3 text-end font-medium text-slate-600 dark:text-slate-400 sm:px-6">{{ __('Stock') }}</th>
                            <th class="px-4 py-3 text-center font-medium text-slate-600 dark:text-slate-400 sm:px-6">{{ __('Status') }}</th>
                            <th class="px-4 py-3 text-end font-medium text-slate-600 dark:text-slate-400 sm:px-6"><span class="sr-only">{{ __('Actions') }}</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/80">
                        @forelse ($products as $row)
                            <tr class="transition hover:bg-slate-50/80 dark:hover:bg-slate-900/30">
                                <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-slate-500 dark:text-slate-400 sm:px-6">{{ $row['sku'] }}</td>
                                <td class="px-4 py-3 font-medium text-slate-900 dark:text-white sm:px-6">{{ $row['name'] }}</td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-400 sm:px-6">{{ $row['cat'] }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-end tabular-nums text-slate-900 dark:text-white sm:px-6">{{ $row['price_fmt'] }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-end tabular-nums text-slate-600 dark:text-slate-400 sm:px-6">{{ $row['stock'] }}</td>
                                <td class="px-4 py-3 text-center sm:px-6">
                                    @if ($row['status'] === 'active')
                                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400">{{ __('Active') }}</span>
                                    @elseif ($row['status'] === 'out')
                                        <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-950/40 dark:text-amber-300">{{ __('Out of stock') }}</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-400">{{ __('Draft') }}</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-2 text-end sm:px-6">
                                    <div class="inline-flex items-center justify-end gap-0.5">
                                        <button
                                            type="button"
                                            class="rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-accent-600 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-accent-400"
                                            title="{{ __('Edit') }}"
                                            aria-label="{{ __('Edit') }}"
                                            onclick="window.alert(@js(__('Demo: edit product #:id', ['id' => $row['id']])))"
                                        >
                                            <x-icons.pencil-square class="h-5 w-5" />
                                        </button>
                                        <button
                                            type="button"
                                            class="rounded-lg p-2 text-slate-500 transition hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-950/40 dark:hover:text-red-400"
                                            title="{{ __('Delete') }}"
                                            aria-label="{{ __('Delete') }}"
                                            onclick="(function(){ if(confirm(@js(__('Remove this row? (demo only)')))) { window.alert(@js(__('Demo: deleted #:id', ['id' => $row['id']]))); } })()"
                                        >
                                            <x-icons.trash class="h-5 w-5" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400">
                                    {{ __('No products match your filters.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-4 border-t border-slate-200 px-4 py-4 dark:border-slate-700 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p class="text-sm text-slate-600 dark:text-slate-400">
                    @if ($products->total() > 0)
                        {{ __('Showing') }}
                        <span class="font-medium text-slate-900 dark:text-white">{{ $products->firstItem() }}</span>
                        –
                        <span class="font-medium text-slate-900 dark:text-white">{{ $products->lastItem() }}</span>
                        {{ __('of') }}
                        <span class="font-medium text-slate-900 dark:text-white">{{ $products->total() }}</span>
                    @else
                        {{ __('No results.') }}
                    @endif
                </p>
                @if ($products->hasPages())
                    <div class="overflow-x-auto">
                        {{ $products->links('vendor.pagination.tailwind') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js" crossorigin="anonymous"></script>
    <script>
        (function () {
            function initTableSelect2() {
                if (!window.jQuery || !jQuery.fn.select2) {
                    return;
                }
                var $ = window.jQuery;
                $('#table-filters-form select.js-select2').each(function () {
                    var $el = $(this);
                    if ($el.data('select2')) {
                        return;
                    }
                    var placeholder = $el.data('select2Placeholder');
                    var allowClear = $el.data('select2AllowClear') === true || $el.data('select2AllowClear') === 'true';
                    var minSearch = $el.data('select2MinimumResultsForSearch');
                    $el.select2({
                        width: '100%',
                        dropdownParent: $('body'),
                        minimumResultsForSearch: minSearch !== undefined && minSearch !== '' ? parseInt(minSearch, 10) : 0,
                        allowClear: allowClear,
                        placeholder: placeholder || undefined
                    });
                });
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initTableSelect2);
            } else {
                initTableSelect2();
            }
        })();
    </script>
</x-admin-layout>
