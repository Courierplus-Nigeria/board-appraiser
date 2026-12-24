<div class="space-y-6">
    {{-- Policy 1: Blind Rating vs. Visible Previous Rating Switch --}}
    <div class="bg-white rounded-xl border border-slate-200/90 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-slate-100">
            <div class="border-l-2 border-[#10379B] pl-3">
                <h3 class="text-sm font-bold text-slate-900">1. Blind Rating vs. Visible Previous-Stage Rating</h3>
                <p class="text-xs text-slate-500 mt-0.5 max-w-3xl">
                    Toggle whether Committee Chairmen (Stage 2) and the Board Chairman (Stage 3) rate independently without seeing prior scores, or view prior-stage ratings live during evaluation.
                </p>
            </div>
            <span class="px-3 py-1.5 rounded-lg text-xs font-semibold self-start lg:self-center"
                  :class="blindMode ? 'bg-blue-50 text-[#10379B]' : 'bg-amber-50 text-amber-800'"
                  x-text="blindMode ? 'Active: Blind / Independent Mode' : 'Active: Visible Previous Ratings'"></span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5">
            <button type="button" @click="setBlindMode(true)"
                    :class="blindMode ? 'border-[#10379B] bg-blue-50/40 ring-1 ring-[#10379B]' : 'border-slate-200 hover:bg-slate-50'"
                    class="p-5 rounded-xl border text-left transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-900">Blind / Independent Scoring (Recommended)</span>
                    <span x-show="blindMode" class="px-2 py-0.5 rounded bg-[#10379B] text-white text-[10px] font-semibold">ACTIVE</span>
                </div>
                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                    Hides Stage 1 Self-Ratings during Stage 2 &amp; Stage 3 scoring to prevent anchoring bias. Full side-by-side comparison appears in the At-a-Glance Matrix after submission.
                </p>
            </button>

            <button type="button" @click="setBlindMode(false)"
                    :class="!blindMode ? 'border-amber-500 bg-amber-50/40 ring-1 ring-amber-500' : 'border-slate-200 hover:bg-slate-50'"
                    class="p-5 rounded-xl border text-left transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-900">Visible Previous-Stage Ratings</span>
                    <span x-show="!blindMode" class="px-2 py-0.5 rounded bg-amber-600 text-white text-[10px] font-semibold">ACTIVE</span>
                </div>
                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                    Shows the Director's Self-Rating badge on every question card in Stage 2, and displays both Self + Committee Chair scores &amp; notes to the Board Chairman in Stage 3.
                </p>
            </button>
        </div>
    </div>

    {{-- Policies 2, 3, 4 --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-slate-200/90 p-5">
            <div class="border-l-2 border-purple-600 pl-3 mb-4">
                <h4 class="text-sm font-bold text-slate-900">2. Multi-Committee Directors</h4>
                <p class="text-xs text-slate-500 mt-0.5">Parallel Stage 2 reviews per committee.</p>
            </div>
            <div class="space-y-2.5 text-xs">
                <label class="flex items-start gap-2.5 p-3 rounded-lg border cursor-pointer"
                       :class="multiCommitteeMode === 'both' ? 'bg-blue-50/40 border-[#10379B]' : 'border-slate-200'">
                    <input type="radio" name="mc" value="both" x-model="multiCommitteeMode"
                           @change="localStorage.setItem('ba_multi_comm_mode','both'); notify('Showing Individual Committee Scores + Average')" class="mt-0.5">
                    <span><strong class="block text-slate-900">Show Individual Scores + Average</strong><span class="text-slate-500">Audit: 4.50, Gov/HR: 4.30 &amp; Avg: 4.40.</span></span>
                </label>
                <label class="flex items-start gap-2.5 p-3 rounded-lg border cursor-pointer"
                       :class="multiCommitteeMode === 'average_only' ? 'bg-blue-50/40 border-[#10379B]' : 'border-slate-200'">
                    <input type="radio" name="mc" value="average_only" x-model="multiCommitteeMode"
                           @change="localStorage.setItem('ba_multi_comm_mode','average_only'); notify('Showing Consolidated Average only')" class="mt-0.5">
                    <span><strong class="block text-slate-900">Consolidated Average Only</strong><span class="text-slate-500">Single combined Stage 2 score on matrix.</span></span>
                </label>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/90 p-5">
            <div class="border-l-2 border-emerald-600 pl-3 mb-4">
                <h4 class="text-sm font-bold text-slate-900">3. Evaluating Chairmen</h4>
                <p class="text-xs text-slate-500 mt-0.5">Automatic self-review loop protection.</p>
            </div>
            <div class="space-y-2.5 text-xs">
                <div class="p-3 rounded-lg bg-emerald-50/60 border border-emerald-200/80">
                    <strong class="text-emerald-800 block">Committee Chairman Bypass Active</strong>
                    <span class="text-slate-600">Committee Chairmen skip Stage 2 self-review and route straight to Stage 3 (Board Chairman).</span>
                </div>
                <div class="p-3 rounded-lg bg-purple-50/60 border border-purple-200/80">
                    <strong class="text-purple-800 block">Anonymized Board Chairman Review</strong>
                    <span class="text-slate-600">Board Chairman is rated upward by all Peers, reviewed by Governance/HR Chair &amp; CoSec.</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/90 p-5">
            <div class="border-l-2 border-[#10379B] pl-3 mb-4">
                <h4 class="text-sm font-bold text-slate-900">4. Report Confidentiality</h4>
                <p class="text-xs text-slate-500 mt-0.5">Control Matrix visibility for Directors.</p>
            </div>
            <div class="space-y-2.5 text-xs">
                <label class="flex items-start gap-2.5 p-3 rounded-lg border cursor-pointer"
                       :class="directorReportScope === 'personal_only' ? 'bg-blue-50/40 border-[#10379B]' : 'border-slate-200'">
                    <input type="radio" name="scope" value="personal_only" x-model="directorReportScope"
                           @change="localStorage.setItem('ba_director_scope','personal_only'); notify('Directors restricted to Personal Scorecard only')" class="mt-0.5">
                    <span><strong class="block text-slate-900">Personal Scorecard Only (Recommended)</strong><span class="text-slate-500">Board-wide matrix restricted to Board Chair, Gov/HR Chair &amp; CoSec.</span></span>
                </label>
                <label class="flex items-start gap-2.5 p-3 rounded-lg border cursor-pointer"
                       :class="directorReportScope === 'full_board' ? 'bg-blue-50/40 border-[#10379B]' : 'border-slate-200'">
                    <input type="radio" name="scope" value="full_board" x-model="directorReportScope"
                           @change="localStorage.setItem('ba_director_scope','full_board'); notify('Open Board-Wide Matrix enabled')" class="mt-0.5">
                    <span><strong class="block text-slate-900">Open Board-Wide Matrix</strong><span class="text-slate-500">All Directors can view full peer comparison table.</span></span>
                </label>
            </div>
        </div>
    </div>
</div>
