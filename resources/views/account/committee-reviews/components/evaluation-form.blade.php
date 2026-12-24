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
            <div>
                <div class="text-[10px] font-medium text-slate-400">Director Self-Avg</div>
                <template x-if="!blindMode">
                    <div class="text-xs font-bold text-[#10379B]">{{ number_format($evaluation['director']['self_avg'], 2) }} / 5.00</div>
                </template>
                <template x-if="blindMode">
                    <div class="text-xs font-medium text-slate-400">Hidden (Blind)</div>
                </template>
            </div>
            <div class="h-7 w-px bg-slate-200"></div>
            <div>
                <div class="text-[10px] font-medium text-slate-400">Your Committee Rating</div>
                <div class="text-sm font-bold text-emerald-700"><span x-text="averageScore()"></span> / 5.00 (<span x-text="answeredCount()"></span>/<span x-text="totalQuestions"></span>)</div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="notify('Committee review draft saved')"
                    class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700">
                Save Draft
            </button>
            <button type="button" @click="notify('Stage 2 Review submitted & routed to Board Chairman!')"
                    class="px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">
                Submit to Board Chairman &rarr;
            </button>
        </div>
    </div>

    <div class="space-y-3">
        @foreach($evaluation['questions'] as $idx => $q)
            @include('layouts.component.rating-question-card', [
                'index' => $idx + 1,
                'question' => $q['text'],
                'competency' => $q['competency'],
                'selfScore' => $q['self_score'],
                'showPreviousStageScores' => true,
            ])
        @endforeach
    </div>

    <div class="mt-6 bg-white rounded-xl border border-slate-200/90 p-6 space-y-4">
        <div class="border-l-2 border-[#10379B] pl-3">
            <h3 class="text-sm font-bold text-slate-900">Committee Chairman Qualitative Comments</h3>
            <p class="text-xs text-slate-500">Included in the Director's side-by-side feedback dossier.</p>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">1. Key strengths and contributions to the Committee</label>
            <textarea rows="3" class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-xs focus:outline-none focus:border-[#10379B]">{{ $evaluation['comments']['strengths'] }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">2. Areas requiring improvement</label>
            <textarea rows="3" class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-xs focus:outline-none focus:border-[#10379B]">{{ $evaluation['comments']['improvements'] }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">3. Recommended training or development</label>
            <textarea rows="2" class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-xs focus:outline-none focus:border-[#10379B]">{{ $evaluation['comments']['training'] }}</textarea>
        </div>
    </div>
</div>
