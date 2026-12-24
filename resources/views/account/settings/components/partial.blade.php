<div class="space-y-6">
    {{-- Multi-Committee Director Score Display --}}
    <div class="bg-white rounded-xl border border-slate-200/90 p-6">
        <div class="border-l-2 border-[#10379B] pl-3 mb-5">
            <h3 class="text-sm font-bold text-slate-900">Multi-Committee Director Score Display</h3>
            <p class="text-xs text-slate-500 mt-0.5">
                When a Director serves on 2 or more standing committees, all relevant Committee Chairmen complete Stage 2 in parallel. Choose how their Stage 2 scores are displayed on the At-a-Glance Board Matrix:
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <label class="flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition"
                   :class="multiCommitteeMode === 'both' ? 'bg-blue-50/40 border-[#10379B] ring-1 ring-[#10379B]' : 'border-slate-200 hover:bg-slate-50'">
                <input type="radio" name="mc" value="both" x-model="multiCommitteeMode"
                       @change="localStorage.setItem('ba_multi_comm_mode','both'); notify('Matrix set to show Individual Committee Scores + Average')" class="mt-0.5">
                <span>
                    <strong class="block text-slate-900">Show Individual Committee Scores + Average (Recommended)</strong>
                    <span class="text-slate-500 mt-1 block">Displays each committee rating individually (e.g., Audit: 4.10, Risk: 4.30) alongside the consolidated Stage 2 average (4.20).</span>
                </span>
            </label>

            <label class="flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition"
                   :class="multiCommitteeMode === 'average_only' ? 'bg-blue-50/40 border-[#10379B] ring-1 ring-[#10379B]' : 'border-slate-200 hover:bg-slate-50'">
                <input type="radio" name="mc" value="average_only" x-model="multiCommitteeMode"
                       @change="localStorage.setItem('ba_multi_comm_mode','average_only'); notify('Matrix set to show Consolidated Average only')" class="mt-0.5">
                <span>
                    <strong class="block text-slate-900">Show Consolidated Committee Average Only</strong>
                    <span class="text-slate-500 mt-1 block">Rolls parallel Stage 2 reviews into a single Stage 2 average score on the summary matrix.</span>
                </span>
            </label>
        </div>
    </div>

    {{-- Helpful Pointer: Per-Cycle Visibility Mode --}}
    <div class="bg-blue-50/60 border border-blue-200/80 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="text-xs text-slate-600">
            <strong class="text-[#10379B]">Note on Blind vs. Visible Scoring Mode:</strong>
            Visibility Mode is configured individually per evaluation period when creating or editing a cycle under <strong>Appraisal Cycles &amp; Periods</strong>.
        </div>
        <a href="{{ route('account.cycles.index') }}"
           class="px-3.5 py-1.5 rounded-lg bg-white border border-blue-200 text-[#10379B] text-xs font-semibold hover:bg-blue-50 shrink-0 self-start sm:self-center">
            Manage Cycles &rarr;
        </a>
    </div>
</div>
