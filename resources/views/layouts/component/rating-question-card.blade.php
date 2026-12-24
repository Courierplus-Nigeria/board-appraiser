@php
    $competency = $competency ?? null;
    $selfScore = $selfScore ?? null;
    $committeeScore = $committeeScore ?? null;
    $showPreviousStageScores = $showPreviousStageScores ?? false;
@endphp

<div class="bg-white rounded-xl border border-slate-200/90 p-5 hover:border-blue-200 transition">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-1.5 max-w-2xl">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-blue-50 text-[#10379B] text-xs font-bold">
                    {{ $index }}
                </span>
                @if($competency)
                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[11px] font-medium">
                        {{ $competency }}
                    </span>
                @endif

                @if($showPreviousStageScores)
                    <template x-if="!blindMode">
                        <div class="inline-flex flex-wrap items-center gap-1.5">
                            @if($selfScore !== null)
                                <span class="px-2 py-0.5 rounded-md bg-blue-50 text-[#10379B] text-[11px] font-semibold">
                                    Self: {{ $selfScore }}/5
                                </span>
                            @endif
                            @if($committeeScore !== null)
                                <span class="px-2 py-0.5 rounded-md bg-purple-50 text-purple-700 text-[11px] font-semibold">
                                    Committee Chair: {{ $committeeScore }}/5
                                </span>
                            @endif
                        </div>
                    </template>
                    <template x-if="blindMode">
                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-500 text-[11px] font-medium">
                            Prior rating hidden (Blind Mode)
                        </span>
                    </template>
                @endif
            </div>
            <p class="text-[13px] font-semibold text-slate-900 leading-relaxed pl-8 lg:pl-0">{{ $question }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-1.5 shrink-0 pl-8 lg:pl-0">
            @foreach([1 => 'Poor', 2 => 'Needs Imp.', 3 => 'Satisfactory', 4 => 'Good', 5 => 'Excellent', 'NA' => 'N/A'] as $val => $hint)
                <button type="button"
                        @click="setAnswer({{ $index }}, '{{ $val }}')"
                        :class="answers[{{ $index }}] == '{{ $val }}'
                            ? 'bg-[#10379B] text-white border-[#10379B] shadow-xs'
                            : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-blue-50 hover:border-blue-200'"
                        class="px-3 py-2 rounded-lg border text-xs font-bold transition flex flex-col items-center min-w-[54px]">
                    <span>{{ $val === 'NA' ? 'N/A' : $val }}</span>
                    <span class="text-[9px] font-normal opacity-80 hidden sm:block">{{ $hint }}</span>
                </button>
            @endforeach
        </div>
    </div>
</div>
