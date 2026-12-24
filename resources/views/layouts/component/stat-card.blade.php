@php
    $delta = $delta ?? null;
    $deltaTone = $deltaTone ?? 'emerald';
    $tone = $tone ?? 'blue';
    $icon = $icon ?? 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z';

    $iconBg = [
        'purple' => 'bg-purple-100 text-purple-600',
        'blue' => 'bg-blue-100 text-blue-600',
        'emerald' => 'bg-emerald-100 text-emerald-600',
        'rose' => 'bg-rose-100 text-rose-500',
    ][$tone] ?? 'bg-blue-100 text-blue-600';
@endphp

<div class="bg-white rounded-xl border border-slate-200/90 p-5 shadow-[0_1px_2px_rgba(16,24,40,0.03)] hover:border-slate-300 transition">
    <div class="flex items-start justify-between gap-3">
        <div>
            <div class="text-xs font-medium text-slate-500">{{ $label }}</div>
            <div class="mt-2 text-2xl font-bold text-slate-900 tracking-tight">{{ $value }}</div>
            @if($delta)
                <div class="mt-1.5 text-[11px] font-medium {{ $deltaTone === 'rose' ? 'text-rose-500' : 'text-emerald-600' }}">
                    {{ $delta }}
                </div>
            @endif
        </div>
        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 {{ $iconBg }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="{{ $icon }}"/>
            </svg>
        </div>
    </div>
</div>
