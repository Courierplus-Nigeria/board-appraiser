@php
    $status = $status ?? 'pending';
    $label = $label ?? null;

    $styles = [
        'completed' => 'bg-emerald-50 text-emerald-700',
        'aligned' => 'bg-emerald-50 text-emerald-700',
        'active' => 'bg-emerald-50 text-emerald-700',
        'stage_2' => 'bg-amber-50 text-amber-700',
        'stage_3' => 'bg-blue-50 text-[#10379B]',
        'gap' => 'bg-rose-50 text-rose-600',
        'anonymized' => 'bg-purple-50 text-purple-700',
        'bypassed' => 'bg-slate-100 text-slate-600',
        'pending' => 'bg-slate-100 text-slate-600',
    ];
    $defaults = [
        'completed' => 'Completed',
        'aligned' => 'Aligned',
        'active' => 'Active',
        'stage_2' => 'Stage 2 Review',
        'stage_3' => 'Stage 3 Ready',
        'gap' => 'Gap Flagged',
        'anonymized' => 'Anonymized',
        'bypassed' => 'Self-Review Bypassed',
        'pending' => 'Pending',
    ];
    $cls = $styles[$status] ?? $styles['pending'];
    $text = $label ?? ($defaults[$status] ?? ucfirst($status));
@endphp

<span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $cls }}">
    {{ $text }}
</span>
