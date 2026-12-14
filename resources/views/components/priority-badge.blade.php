@props(['priority'])

@php
    $key = strtolower((string) $priority);

    $badges = [
        'low' => [
            'label' => 'Low',
            'classes' => 'bg-slate-100 text-slate-600 ring-slate-200',
            'dot' => 'bg-slate-400',
        ],
        'medium' => [
            'label' => 'Medium',
            'classes' => 'bg-orange-50 text-orange-700 ring-orange-200',
            'dot' => 'bg-orange-500',
        ],
        'high' => [
            'label' => 'High',
            'classes' => 'bg-rose-50 text-rose-700 ring-rose-200',
            'dot' => 'bg-rose-500',
        ],
    ];

    $badge = $badges[$key] ?? [
        'label' => ucfirst((string) $priority),
        'classes' => 'bg-slate-100 text-slate-600 ring-slate-200',
        'dot' => 'bg-slate-400',
    ];
@endphp

<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $badge['classes'] }}">
    <span class="h-1.5 w-1.5 rounded-full {{ $badge['dot'] }}"></span>
    {{ $badge['label'] }}
</span>
