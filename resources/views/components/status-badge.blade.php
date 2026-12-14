@props(['status'])

@php
    $key = strtolower((string) $status);

    $badges = [
        'open' => [
            'label' => 'Open',
            'classes' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'dot' => 'bg-amber-500',
        ],
        'in_progress' => [
            'label' => 'In progress',
            'classes' => 'bg-sky-50 text-sky-700 ring-sky-200',
            'dot' => 'bg-sky-500',
        ],
        'resolved' => [
            'label' => 'Resolved',
            'classes' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'dot' => 'bg-emerald-500',
        ],
    ];

    $badge = $badges[$key] ?? [
        'label' => ucfirst(str_replace('_', ' ', (string) $status)),
        'classes' => 'bg-slate-100 text-slate-600 ring-slate-200',
        'dot' => 'bg-slate-400',
    ];
@endphp

<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $badge['classes'] }}">
    <span class="h-1.5 w-1.5 rounded-full {{ $badge['dot'] }}"></span>
    {{ $badge['label'] }}
</span>
