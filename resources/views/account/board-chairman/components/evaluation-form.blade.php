<div x-data="{
        answers: @js($evaluation['initial_answers']),
        totalQuestions: {{ count($evaluation['questions']) }},
        setAnswer(idx, val) { this.answers[idx] = val; },
        answeredCount() { return Object.keys(this.answers).length; },
        averageScore() {
            const nums = Object.values(this.answers).filter(v => v !== 'NA').map(Number).filter(n => !isNaN(n));
            return nums.length ? (nums.reduce((a, b) => a + b, 0) / nums.length).toFixed(2) : '0.00';
        }
    }">

    <div class="sticky top-16 z-20 bg-white border border-slate-200 rounded-xl p-4 mb-5 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-4">
            <div>
                <div class="text-xs font-bold text-slate-900">{{ $evaluation['director']['name'] }}</div>
                <div class="text-[11px] text-slate-500">{{ $evaluation['director']['attendance'] }}</div>
            </div>
            <div class="h-7 w-px bg-slate-200 hidden sm:block"></div>
            <template x-if="!blindMode">
                <div class="flex items-center gap-4">
                    <div>
                        <div class="text-[10px] text-slate-400">Self-Avg</div>
                        <div class="text-xs font-bold text-[#10379B]">{{ number_format($evaluation['director']['self_avg'], 2) }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400">Comm. Chair Avg</div>
                        <div class="text-xs font-bold text-purple-700">{{ number_format($evaluation['director']['committee_avg'], 2) }}</div>
                    </div>
                </div>
            </template>
            <template x-if="blindMode">
                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-500 text-xs font-medium">Prior scores hidden (Blind Mode)</span>
            </template>
            <div class="h-7 w-px bg-slate-200"></div>
            <div>
                <div class="text-[10px] text-slate-400">Board Chair Avg</div>
                <div class="text-sm font-bold text-emerald-700"><span x-text="averageScore()"></span> / 5.00 (<span x-text="answeredCount()"></span>/<span x-text="totalQuestions"></span>)</div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="notify('Board Chairman draft saved')"
                    class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700">
                Save Draft
            </button>
            <button type="button" @click="notify('Stage 3 Final Rating published to At-a-Glance Matrix!')"
                    class="px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">
                Finalize &amp; Publish &rarr;
            </button>
        </div>
    </div>

    <div x-show="!blindMode" x-transition class="bg-purple-50/60 border border-purple-200/80 rounded-xl p-4 mb-5">
        <div class="text-xs font-bold text-purple-800 mb-2">Stage 2 Committee Chairman Notes</div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($evaluation['committee_notes'] as $note)
                <div class="bg-white rounded-lg p-3 border border-purple-100 text-xs">
                    <div class="flex justify-between font-semibold text-slate-900">
                        <span>{{ $note['committee'] }} ({{ $note['chair'] }})</span>
                        <span class="text-purple-700">{{ number_format($note['score'], 2) }}/5</span>
                    </div>
                    <p class="text-slate-500 mt-1">“{{ $note['summary'] }}”</p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="space-y-3">
        @foreach($evaluation['questions'] as $idx => $q)
            @include('layouts.component.rating-question-card', [
                'index' => $idx + 1,
                'question' => $q['text'],
                'competency' => $q['competency'],
                'selfScore' => $q['self_score'],
                'committeeScore' => $q['committee_score'],
                'showPreviousStageScores' => true,
            ])
        @endforeach
    </div>

    <div class="mt-6 bg-white rounded-xl border border-slate-200/90 p-6 space-y-3">
        <div class="border-l-2 border-[#10379B] pl-3">
            <h3 class="text-sm font-bold text-slate-900">Chairman's General Comment</h3>
            <p class="text-xs text-slate-500">Included in the Director's confidential feedback dossier.</p>
        </div>
        <label class="block text-xs font-semibold text-slate-700">What are the director's key strengths and the areas requiring improvement?</label>
        <textarea rows="4" class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-xs focus:outline-none focus:border-[#10379B]">{{ $evaluation['general_comment'] }}</textarea>
    </div>
</div>
