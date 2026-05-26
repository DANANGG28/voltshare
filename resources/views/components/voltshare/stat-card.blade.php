@props(['label', 'value', 'unit' => null, 'delta' => null, 'tone' => 'volt'])

@php
    $tones = [
        'volt'  => 'from-volt-400/30 to-volt-500/10 text-volt-700',
        'solar' => 'from-solar-400/30 to-solar-500/10 text-solar-700',
        'grid'  => 'from-grid-200/60 to-grid-100/30 text-grid-700',
    ];
@endphp

<div class="card-pad relative overflow-hidden">
    <div class="absolute -top-10 -right-10 h-32 w-32 rounded-full bg-gradient-to-br {{ $tones[$tone] }} blur-2xl opacity-60"></div>
    <p class="stat-label">{{ $label }}</p>
    <div class="mt-2 flex items-baseline gap-2">
        <span class="stat-value">{{ $value }}</span>
        @if ($unit)
            <span class="text-sm font-medium text-grid-500">{{ $unit }}</span>
        @endif
    </div>
    @if ($delta)
        <p class="mt-2 text-xs font-medium text-solar-600">{{ $delta }}</p>
    @endif
</div>
