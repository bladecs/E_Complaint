@props(['status'])

@php
    $tone = match ($status) {
        'submitted' => 'bg-amber-100 text-amber-800',
        'routed' => 'bg-sky-100 text-sky-800',
        'in_progress' => 'bg-blue-100 text-blue-800',
        'waiting_response' => 'bg-purple-100 text-purple-800',
        'resolved' => 'bg-emerald-100 text-emerald-800',
        'closed' => 'bg-slate-200 text-slate-700',
        'rejected' => 'bg-rose-100 text-rose-800',
        'escalated' => 'bg-orange-100 text-orange-800',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex rounded-md px-2.5 py-1 text-xs font-bold uppercase tracking-wide '.$tone]) }}>
    {{ str_replace('_', ' ', $status) }}
</span>
