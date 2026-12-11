@props(['label', 'value'])

<article class="border border-slate-200 p-6">
    <p class="text-sm text-slate-600">{{ $label }}</p>
    <p class="mt-3 text-3xl font-semibold tabular-nums">{{ number_format($value) }}</p>
</article>
