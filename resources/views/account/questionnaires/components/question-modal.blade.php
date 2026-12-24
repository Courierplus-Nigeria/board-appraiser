{{-- Modal 1: Add / Edit Question (with Optional Per-Stage Wording for Unified 3-Tier Appraisal) --}}
<div x-show="questionModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-[1px] overflow-y-auto">
    <div @click.outside="questionModalOpen = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-xl overflow-hidden my-8">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <div class="text-[11px] font-semibold text-[#10379B]" x-text="current().short_title"></div>
                <h3 class="text-sm font-bold text-slate-900" x-text="editingIdx !== null ? 'Edit Assessment Question' : 'Add Assessment Question'"></h3>
            </div>
            <button type="button" @click="questionModalOpen = false" class="text-slate-400 hover:text-slate-700 text-lg">&times;</button>
        </div>

        <div class="p-6 space-y-4 text-xs max-h-[75vh] overflow-y-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Question Type</label>
                    <select x-model="qForm.type" class="w-full rounded-lg border border-slate-200 px-3 py-2 bg-white">
                        <option value="rating_1_5">1–5 / N/A Rating Scale</option>
                        <option value="open_text">Open-Ended Qualitative Comment</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Competency Category (Matrix Key)</label>
                    <input type="text" x-model="qForm.competency" placeholder="e.g., Preparation, Risk Diligence"
                           class="w-full rounded-lg border border-slate-200 px-3 py-2 focus:outline-none focus:border-[#10379B]">
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1"
                       x-text="current().is_unified_3tier ? 'Primary / Stage 1 (Self-Assessment) Question Wording' : 'Question Wording'"></label>
                <textarea rows="3" x-model="qForm.text" placeholder="Enter clear evaluation criteria..."
                          class="w-full rounded-lg border border-slate-200 px-3 py-2 focus:outline-none focus:border-[#10379B]"></textarea>
            </div>

            {{-- Optional Per-Stage Tailoring for Unified 3-Tier Director Appraisal --}}
            <div x-show="current().is_unified_3tier" class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200/90 space-y-3">
                <label class="inline-flex items-center gap-2 font-semibold text-slate-800 cursor-pointer">
                    <input type="checkbox" x-model="qForm.custom_stage_wording" class="rounded text-[#10379B]">
                    <span>Customize wording for Stage 2 (Committee Chair) &amp; Stage 3 (Board Chair)</span>
                </label>
                <p x-show="!qForm.custom_stage_wording" class="text-[11px] text-slate-500">
                    Leave unchecked to reuse the same question across all 3 stages automatically.
                </p>

                <div x-show="qForm.custom_stage_wording" class="space-y-3 pt-1">
                    <div>
                        <label class="block font-semibold text-purple-700 mb-1">Stage 2 — Committee Chairman Wording</label>
                        <textarea rows="2" x-model="qForm.stage2_text" placeholder="e.g., Adequately prepares for meetings by reviewing Committee papers..."
                                  class="w-full rounded-lg border border-slate-200 px-3 py-2 bg-white"></textarea>
                    </div>
                    <div>
                        <label class="block font-semibold text-emerald-700 mb-1">Stage 3 — Board Chairman Wording</label>
                        <textarea rows="2" x-model="qForm.stage3_text" placeholder="e.g., Adequately prepares for meetings by reviewing Board papers..."
                                  class="w-full rounded-lg border border-slate-200 px-3 py-2 bg-white"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-3.5 bg-[#F8FAFC] border-t border-slate-100 flex justify-end gap-2">
            <button type="button" @click="questionModalOpen = false" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700">Cancel</button>
            <button type="button" @click="saveQuestion()" class="px-5 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">Save Question</button>
        </div>
    </div>
</div>

{{-- Modal 2: Create New Questionnaire Template & Assign Directly to Cycle(s) --}}
<div x-show="templateModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-[1px]">
    <div @click.outside="templateModalOpen = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Create New Questionnaire Template</h3>
            <button type="button" @click="templateModalOpen = false" class="text-slate-400 hover:text-slate-700 text-lg">&times;</button>
        </div>

        <div class="p-6 space-y-4 text-xs">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Questionnaire Title</label>
                <input type="text" x-model="tForm.title" placeholder="e.g., ESG & Sustainability Governance Pulse"
                       class="w-full rounded-lg border border-slate-200 px-3 py-2 focus:outline-none focus:border-[#10379B]">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Evaluation Scope</label>
                <select x-model="tForm.scope_type" class="w-full rounded-lg border border-slate-200 px-3 py-2 bg-white">
                    <option>Collective Survey (Anonymized)</option>
                    <option>Standing Committee Survey</option>
                    <option>Upward Peer Leadership Survey</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-2">Connect Immediately to Appraisal Cycle(s)</label>
                <div class="space-y-1.5">
                    <template x-for="cyc in availableCycles" :key="cyc.title">
                        <label class="flex items-center justify-between p-2.5 rounded-lg border border-slate-200 cursor-pointer hover:bg-slate-50">
                            <span class="inline-flex items-center gap-2 font-medium text-slate-800">
                                <input type="checkbox" :checked="tForm.assigned_cycles.includes(cyc.title)" @change="toggleNewTemplateCycle(cyc.title)">
                                <span x-text="cyc.title"></span>
                            </span>
                            <span class="text-[10px] font-semibold text-slate-400" x-text="cyc.status"></span>
                        </label>
                    </template>
                </div>
            </div>
        </div>

        <div class="px-6 py-3.5 bg-[#F8FAFC] border-t border-slate-100 flex justify-end gap-2">
            <button type="button" @click="templateModalOpen = false" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700">Cancel</button>
            <button type="button" @click="createTemplate()" class="px-5 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">Create &amp; Connect</button>
        </div>
    </div>
</div>
