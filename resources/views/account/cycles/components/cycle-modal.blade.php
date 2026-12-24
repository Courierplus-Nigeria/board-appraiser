<div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-[1px] overflow-y-auto">
    <div @click.outside="modalOpen = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-2xl overflow-hidden my-8">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900" x-text="editingIdx !== null ? 'Edit Appraisal Cycle & Deadlines' : 'Create New Appraisal Cycle'"></h3>
            <button type="button" @click="modalOpen = false" class="text-slate-400 hover:text-slate-700">&times;</button>
        </div>
        <div class="p-6 space-y-4 text-xs max-h-[75vh] overflow-y-auto">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Cycle Title</label>
                    <input type="text" x-model="form.title" class="w-full rounded-lg border border-slate-200 px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Cadence</label>
                    <select x-model="form.cadence" class="w-full rounded-lg border border-slate-200 px-3 py-2 bg-white">
                        <option value="Annual">Annual</option>
                        <option value="Quarterly">Quarterly</option>
                        <option value="Bi-Annual">Bi-Annual</option>
                        <option value="Ad-Hoc">Ad-Hoc / Anytime</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div><label class="block font-semibold text-slate-600 mb-1">Open Date</label><input type="date" x-model="form.start_date" class="w-full rounded-lg border border-slate-200 px-2.5 py-2"></div>
                <div><label class="block font-semibold text-[#10379B] mb-1">Stage 1 Due</label><input type="date" x-model="form.stage1_deadline" class="w-full rounded-lg border border-slate-200 px-2.5 py-2"></div>
                <div><label class="block font-semibold text-purple-700 mb-1">Stage 2 Due</label><input type="date" x-model="form.stage2_deadline" class="w-full rounded-lg border border-slate-200 px-2.5 py-2"></div>
                <div><label class="block font-semibold text-emerald-700 mb-1">Stage 3 Final</label><input type="date" x-model="form.stage3_deadline" class="w-full rounded-lg border border-slate-200 px-2.5 py-2"></div>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-2">Included Questionnaires</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach(['Individual Self-Assessment', 'Committee Chair Review', 'Board Chair Final Rating', 'Board Effectiveness (18 Qs)', 'Committee Effectiveness (10 Qs)', 'Anonymized Chairman Assessment'] as $inst)
                        <label class="flex items-center gap-2 p-2.5 rounded-lg border border-slate-200 cursor-pointer">
                            <input type="checkbox" :checked="form.forms_enabled.includes('{{ $inst }}')" @change="toggleForm('{{ $inst }}')">
                            <span>{{ $inst }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Visibility Mode</label>
                    <select x-model="form.scoring_mode" class="w-full rounded-lg border border-slate-200 px-3 py-2 bg-white">
                        <option value="Blind / Independent">Blind / Independent Scoring</option>
                        <option value="Visible Prior Scores">Visible Prior-Stage Scores</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Auto-Reminders</label>
                    <select x-model="form.reminder_rule" class="w-full rounded-lg border border-slate-200 px-3 py-2 bg-white">
                        <option>7d, 3d &amp; 24h before deadline</option>
                        <option>Every Monday &amp; Thursday</option>
                        <option>Manual Secretariat Nudge Only</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="px-6 py-3.5 bg-[#F8FAFC] border-t border-slate-100 flex justify-end gap-2">
            <button type="button" @click="modalOpen = false" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700">Cancel</button>
            <button type="button" @click="saveCycle()" class="px-5 py-2 rounded-lg bg-[#10379B] text-white text-xs font-semibold">Save Appraisal Cycle</button>
        </div>
    </div>
</div>
