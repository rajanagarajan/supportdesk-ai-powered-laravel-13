@props(['label', 'value', 'hint' => null, 'tone' => 'indigo'])

@php
    $tones = [
        'indigo' => 'bg-indigo-50 text-indigo-600',
        'sky' => 'bg-sky-50 text-sky-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'emerald' => 'bg-emerald-50 text-emerald-600',
    ];

    $iconTone = $tones[$tone] ?? $tones['indigo'];
@endphp

<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-slate-300 hover:shadow-md">
    <div class="flex items-center justify-between gap-3">
        <span class="grid h-10 w-10 place-items-center rounded-xl {{ $iconTone }}">
            {{ $slot }}
        </span>
        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">{{ $label }}</span>
    </div>

    <p class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">
        {{ is_numeric($value) ? number_format($value) : $value }}
    </p>

    @if ($hint)
        <p class="mt-1 text-xs font-medium text-slate-500">{{ $hint }}</p>
    @endif
</div>
