@props(['label', 'value', 'hint' => null])

<article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
    <p class="text-sm font-semibold text-slate-500">{{ $label }}</p>
    <p class="mt-3 text-3xl font-bold text-blue-800">{{ $value }}</p>
    @if ($hint)
        <p class="mt-2 text-sm leading-6 text-slate-500">{{ $hint }}</p>
    @endif
</article>
