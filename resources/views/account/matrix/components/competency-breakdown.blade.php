<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @include('layouts.component.stat-card', ['label' => 'Stage 1: Self-Rating', 'value' => number_format($profile['self_avg'], 2) . ' / 5.0', 'delta' => 'Director self-assessment', 'tone' => 'blue'])
    @include('layouts.component.stat-card', ['label' => 'Stage 2: Committee Chair', 'value' => number_format($profile['committee_avg'], 2) . ' / 5.0', 'delta' => implode(' • ', $profile['committee_summary']), 'tone' => 'purple'])
    @include('layouts.component.stat-card', ['label' => 'Stage 3: Board Chair', 'value' => number_format($profile['board_chair_avg'], 2) . ' / 5.0', 'delta' => 'Final Board Chair sign-off', 'tone' => 'emerald'])
    @include('layouts.component.stat-card', ['label' => 'Variance (Chair vs Self)', 'value' => $profile['variance_formatted'], 'delta' => $profile['alignment_note'], 'deltaTone' => str_starts_with($profile['variance_formatted'], '-') ? 'rose' : 'emerald', 'tone' => str_starts_with($profile['variance_formatted'], '-') ? 'rose' : 'emerald'])
</div>

<div class="bg-white rounded-xl border border-slate-200/90 p-6 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
        <div class="border-l-2 border-[#10379B] pl-3">
            <h3 class="text-sm font-bold text-slate-900">10-Competency Side-by-Side Comparison</h3>
            <p class="text-xs text-slate-500">Aligned topic-by-topic across Stage 1, Stage 2, and Stage 3 questionnaires.</p>
        </div>
        <div class="flex flex-wrap items-center gap-4 text-xs font-semibold">
            <span class="inline-flex items-center gap-1.5 text-[#10379B]"><span class="w-2.5 h-2.5 rounded-sm bg-[#10379B]"></span> Self</span>
            <span class="inline-flex items-center gap-1.5 text-purple-700"><span class="w-2.5 h-2.5 rounded-sm bg-purple-500"></span> Committee Chair</span>
            <span class="inline-flex items-center gap-1.5 text-emerald-700"><span class="w-2.5 h-2.5 rounded-sm bg-emerald-500"></span> Board Chair</span>
        </div>
    </div>

    <div class="divide-y divide-slate-100 mt-2">
        @foreach($profile['competencies'] as $idx => $comp)
            @php $gap = round($comp['board_chair'] - $comp['self'], 1); @endphp
            <div class="py-4 grid grid-cols-1 lg:grid-cols-12 gap-4 items-center">
                <div class="lg:col-span-5">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-md bg-blue-50 text-[#10379B] text-xs font-bold inline-flex items-center justify-center">{{ $idx + 1 }}</span>
                        <span class="text-xs font-bold text-slate-900">{{ $comp['label'] }}</span>
                        @if(abs($gap) >= 1.0)
                            <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 text-[10px] font-semibold">Gap {{ $gap }}</span>
                        @endif
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1 pl-8">{{ $comp['prompt'] }}</p>
                </div>
                <div class="lg:col-span-7 space-y-2">
                    <div class="flex items-center gap-3">
                        <span class="w-24 text-[11px] text-slate-500">Self</span>
                        <div class="flex-1 h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-2 rounded-full bg-[#10379B]" style="width: {{ ($comp['self']/5)*100 }}%"></div></div>
                        <span class="w-8 text-right text-xs font-bold text-[#10379B]">{{ number_format($comp['self'], 1) }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-24 text-[11px] text-slate-500">Comm. Chair</span>
                        <div class="flex-1 h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-2 rounded-full bg-purple-500" style="width: {{ ($comp['committee']/5)*100 }}%"></div></div>
                        <span class="w-8 text-right text-xs font-bold text-purple-700">{{ number_format($comp['committee'], 1) }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-24 text-[11px] text-slate-500">Board Chair</span>
                        <div class="flex-1 h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-2 rounded-full bg-emerald-500" style="width: {{ ($comp['board_chair']/5)*100 }}%"></div></div>
                        <span class="w-8 text-right text-xs font-bold text-emerald-700">{{ number_format($comp['board_chair'], 1) }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="bg-white rounded-xl border border-slate-200/90 p-5 space-y-3">
        <div class="border-l-2 border-purple-600 pl-3">
            <h4 class="text-sm font-bold text-slate-900">Committee Chairman Observations</h4>
        </div>
        <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-slate-100 text-xs text-slate-600">
            <strong class="text-slate-800 block mb-1">Key Strengths</strong>
            {{ $profile['feedback']['committee_strengths'] }}
        </div>
        <div class="p-3.5 rounded-lg bg-purple-50/50 border border-purple-100 text-xs text-slate-600">
            <strong class="text-purple-900 block mb-1">Recommended Training</strong>
            {{ $profile['feedback']['committee_training'] }}
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200/90 p-5 space-y-3">
        <div class="border-l-2 border-emerald-600 pl-3">
            <h4 class="text-sm font-bold text-slate-900">Chairman of the Board Remarks</h4>
        </div>
        <div class="p-4 rounded-lg bg-emerald-50/50 border border-emerald-100 text-xs text-slate-700 leading-relaxed">
            “{{ $profile['feedback']['board_chair_comment'] }}”
        </div>
    </div>
</div>
