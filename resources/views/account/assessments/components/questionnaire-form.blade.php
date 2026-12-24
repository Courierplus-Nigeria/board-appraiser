<div x-data="{
        answers: @js($questionnaire['initial_answers']),
        totalQuestions: {{ count($questionnaire['questions']) }},
        setAnswer(idx, val) { this.answers[idx] = val; },
        answeredCount() { return Object.keys(this.answers).length; },
        averageScore() {
            const nums = Object.values(this.answers).filter(v => v !== 'NA').map(Number).filter(n => !isNaN(n));
            return nums.length ? (nums.reduce((a, b) => a + b, 0) / nums.length).toFixed(2) : '0.00';
        }
    }">

    <div class="sticky top-16 z-20 bg-white border border-slate-200 rounded-xl p-4 mb-5 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-5">
            <div>
                <div class="text-[11px] font-medium text-slate-400">Questions Answered</div>
                <div class="text-sm font-bold text-slate-900"><span x-text="answeredCount()"></span> / <span x-text="totalQuestions"></span></div>
            </div>
            <div class="h-7 w-px bg-slate-200"></div>
            <div>
                <div class="text-[11px] font-medium text-slate-400">Live Average Score</div>
                <div class="text-sm font-bold text-[#10379B]"><span x-text="averageScore()"></span> / 5.00</div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="notify('Draft saved automatically')"
                    class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700">
                Save Draft
            </button>
            <button type="button" @click="notify('Questionnaire submitted & routed to next stage!')"
                    class="px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">
                Submit Questionnaire &rarr;
            </button>
        </div>
    </div>

    <div class="space-y-3">
        @foreach($questionnaire['questions'] as $idx => $q)
            @include('layouts.component.rating-question-card', [
                'index' => $idx + 1,
                'question' => $q['text'],
                'competency' => $q['competency'] ?? null,
                'showPreviousStageScores' => false,
            ])
        @endforeach
    </div>

    @if(!empty($questionnaire['open_ended']))
        <div class="mt-6 bg-white rounded-xl border border-slate-200/90 p-6 space-y-4">
            <div class="border-l-2 border-[#10379B] pl-3">
                <h3 class="text-sm font-bold text-slate-900">Open-Ended Qualitative Reflections</h3>
                <p class="text-xs text-slate-500">Compiled confidentially to inform the Board Effectiveness Report.</p>
            </div>
            @foreach($questionnaire['open_ended'] as $prompt)
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">{{ $prompt }}</label>
                    <textarea rows="3" placeholder="Enter your confidential observations..."
                              class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-[#10379B]"></textarea>
                </div>
            @endforeach
        </div>
    @endif
</div>
