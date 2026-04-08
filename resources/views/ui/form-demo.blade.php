<x-admin-layout :page-title="__('Form')" :page-subtitle="__('Static fields — no submit handler.')">
    <div class="w-full max-w-none">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700/80 dark:bg-slate-800/50 sm:p-8">
            <div class="flex items-start gap-3 border-b border-slate-200 pb-6 dark:border-slate-700">
                <div class="rounded-md bg-accent-500/10 p-2.5 text-accent-600 dark:text-accent-400">
                    <x-icons.document-text class="h-6 w-6" />
                </div>
                <div>
                    <h3 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('New item') }}</h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ __('Example layout for create / edit screens.') }}</p>
                </div>
            </div>

            <form action="#" method="get" class="mt-6 space-y-6" onsubmit="return false;">
                <div class="grid gap-6 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="demo_title" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('Title') }}</label>
                        <input id="demo_title" name="title" type="text" value="Gold necklace display"
                            class="block w-full rounded-md border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-accent-500 focus:ring-accent-500 dark:border-slate-600 dark:bg-slate-950 dark:text-slate-100" />
                    </div>
                    <div>
                        <label for="demo_sku" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('SKU') }}</label>
                        <input id="demo_sku" name="sku" type="text" value="SKU-NEW-01"
                            class="block w-full rounded-md border-slate-300 bg-white px-3 py-2 font-mono text-sm text-slate-900 shadow-sm focus:border-accent-500 focus:ring-accent-500 dark:border-slate-600 dark:bg-slate-950 dark:text-slate-100" />
                    </div>
                    <div>
                        <label for="demo_price" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('Price') }}</label>
                        <input id="demo_price" name="price" type="text" inputmode="decimal" value="2450.00"
                            class="block w-full rounded-md border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm tabular-nums focus:border-accent-500 focus:ring-accent-500 dark:border-slate-600 dark:bg-slate-950 dark:text-slate-100" />
                    </div>
                    <div class="sm:col-span-2">
                        <label for="demo_category" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('Category') }}</label>
                        <select id="demo_category" name="category"
                            class="block w-full rounded-md border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-accent-500 focus:ring-accent-500 dark:border-slate-600 dark:bg-slate-950 dark:text-slate-100">
                            <option>{{ __('Necklace') }}</option>
                            <option>{{ __('Ring') }}</option>
                            <option>{{ __('Bracelet') }}</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="demo_notes" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('Notes') }}</label>
                        <textarea id="demo_notes" name="notes" rows="4"
                            class="block w-full rounded-md border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-accent-500 focus:ring-accent-500 dark:border-slate-600 dark:bg-slate-950 dark:text-slate-100"
                            placeholder="{{ __('Optional description…') }}">Display piece for counter #2.</textarea>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 dark:border-slate-700 sm:flex-row sm:justify-end">
                    <x-secondary-button type="button" class="!rounded-md">{{ __('Cancel') }}</x-secondary-button>
                    <x-primary-button type="button" class="!rounded-md">{{ __('Save (demo)') }}</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
