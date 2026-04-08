{{--
    Enhanced select markup (class js-select2 + data-* for Select2).
    Init Select2 on the page that needs it (e.g. table demo uses CDN jQuery + Select2).
    <x-ui.select-enhanced name="x" :placeholder="__('Choose...')" allow-clear />
--}}
@props([
    'placeholder' => null,
    'allowClear' => false,
    'hideSearch' => false,
])

<select
    {{ $attributes->class(['js-select2 block w-full min-w-0 text-sm']) }}
    @if ($placeholder !== null && $placeholder !== '') data-select2-placeholder="{{ $placeholder }}" @endif
    @if ($allowClear) data-select2-allow-clear="true" @endif
    @if ($hideSearch) data-select2-minimum-results-for-search="-1" @endif
>{{ $slot }}</select>
