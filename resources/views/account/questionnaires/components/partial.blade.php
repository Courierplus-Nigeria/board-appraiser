<div x-data="{
        templates: @js($initialTemplates),
        availableCycles: @js($availableCycles),
        selectedKey: 'director_360',
        questionModalOpen: false,
        templateModalOpen: false,
        editingIdx: null,
        qForm: {
            text: '',
            competency: 'Strategic Knowledge',
            type: 'rating_1_5',
            required: true,
            active: true,
            custom_stage_wording: false,
            stage2_text: '',
            stage3_text: '',
        },
        tForm: {
            title: '',
            scope_type: 'Collective Survey (Anonymized)',
            confidentiality: 'Strictly Anonymized Aggregate',
            assigned_cycles: ['Q1 2027 Board Pulse Review'],
        },
        current() {
            return this.templates.find(t => t.key === this.selectedKey) || this.templates[0];
        },
        toggleCycleAssignment(cycleTitle) {
            const tpl = this.current();
            if (tpl.assigned_cycles.includes(cycleTitle)) {
                tpl.assigned_cycles = tpl.assigned_cycles.filter(c => c !== cycleTitle);
                this.notify('Unlinked ' + tpl.short_title + ' from ' + cycleTitle);
            } else {
                tpl.assigned_cycles.push(cycleTitle);
                this.notify('Connected ' + tpl.short_title + ' to ' + cycleTitle);
            }
        },
        toggleNewTemplateCycle(cycleTitle) {
            if (this.tForm.assigned_cycles.includes(cycleTitle)) {
                this.tForm.assigned_cycles = this.tForm.assigned_cycles.filter(c => c !== cycleTitle);
            } else {
                this.tForm.assigned_cycles.push(cycleTitle);
            }
        },
        openAdd() {
            this.editingIdx = null;
            this.qForm = {
                text: '',
                competency: 'Strategic Knowledge',
                type: 'rating_1_5',
                required: true,
                active: true,
                custom_stage_wording: false,
                stage2_text: '',
                stage3_text: '',
            };
            this.questionModalOpen = true;
        },
        openEdit(idx) {
            this.editingIdx = idx;
            const item = JSON.parse(JSON.stringify(this.current().questions[idx]));
            this.qForm = {
                custom_stage_wording: !!(item.stage2_text || item.stage3_text),
                stage2_text: '',
                stage3_text: '',
                ...item,
            };
            this.questionModalOpen = true;
        },
        saveQuestion() {
            if (!this.qForm.text.trim()) return this.notify('Enter question wording');
            const payload = {
                text: this.qForm.text.trim(),
                competency: this.qForm.competency.trim() || 'General Governance',
                type: this.qForm.type,
                required: this.qForm.required,
                active: this.qForm.active,
                stage2_text: this.qForm.custom_stage_wording ? this.qForm.stage2_text.trim() : '',
                stage3_text: this.qForm.custom_stage_wording ? this.qForm.stage3_text.trim() : '',
            };
            const list = this.current().questions;
            if (this.editingIdx !== null) {
                list[this.editingIdx] = payload;
                this.notify('Updated question #' + (this.editingIdx + 1));
            } else {
                list.push(payload);
                this.notify('Added question to ' + this.current().short_title);
            }
            this.questionModalOpen = false;
        },
        createTemplate() {
            if (!this.tForm.title.trim()) return this.notify('Enter a questionnaire title');
            const key = 'custom_' + Date.now();
            this.templates.push({
                key,
                short_title: this.tForm.title.trim(),
                full_title: this.tForm.title.trim(),
                stage_target: this.tForm.scope_type,
                confidentiality: this.tForm.confidentiality,
                is_unified_3tier: false,
                assigned_cycles: [...this.tForm.assigned_cycles],
                questions: [
                    { text: 'Demonstrates effective oversight and strategic preparedness during the evaluation period.', competency: 'Strategic Oversight', type: 'rating_1_5', required: true, active: true, stage2_text: '', stage3_text: '' }
                ]
            });
            this.selectedKey = key;
            this.templateModalOpen = false;
            this.tForm.title = '';
            this.notify('Created new questionnaire template & linked to selected cycle(s)!');
        },
        move(idx, dir) {
            const list = this.current().questions;
            const target = idx + dir;
            if (target < 0 || target >= list.length) return;
            [list[idx], list[target]] = [list[target], list[idx]];
        },
        remove(idx) {
            this.current().questions.splice(idx, 1);
            this.notify('Removed question from template');
        }
    }">

    @component('layouts.component.page-header', [
        'title' => 'Questionnaires & Rating Question Builder',
        'subtitle' => 'Manage reusable Master Questionnaire Templates, connect them to specific Appraisal Cycles, and maintain unified 3-tier competencies (Stage 1 → Stage 2 → Stage 3).',
    ])
        @slot('actions')
            <a href="{{ route('account.cycles.index') }}"
               class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">
                Appraisal Cycles
            </a>
            <button type="button" @click="templateModalOpen = true"
                    class="px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">
                + New Questionnaire
            </button>
        @endslot
    @endcomponent

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Left Sidebar: Master Templates --}}
        <div class="lg:col-span-4 space-y-2.5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 px-1">
                Master Templates (<span x-text="templates.length"></span>)
            </div>
            <template x-for="tpl in templates" :key="tpl.key">
                <button type="button" @click="selectedKey = tpl.key"
                        :class="selectedKey === tpl.key ? 'bg-blue-50 border-[#10379B] text-[#10379B]' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50'"
                        class="w-full p-4 rounded-xl border text-left transition space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="text-[10px] font-semibold uppercase tracking-wider opacity-75" x-text="tpl.stage_target"></div>
                            <div class="text-xs font-bold mt-0.5" x-text="tpl.short_title"></div>
                        </div>
                        <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-[11px] font-semibold text-slate-700 shrink-0" x-text="tpl.questions.length + ' Qs'"></span>
                    </div>
                    <div class="flex flex-wrap gap-1">
                        <template x-if="tpl.assigned_cycles.length === 0">
                            <span class="text-[10px] text-slate-400 italic">Not assigned to any cycle yet</span>
                        </template>
                        <template x-for="cyc in tpl.assigned_cycles" :key="cyc">
                            <span class="px-2 py-0.5 rounded bg-white/80 border border-slate-200/80 text-[10px] font-medium text-slate-600" x-text="cyc"></span>
                        </template>
                    </div>
                </button>
            </template>
        </div>

        {{-- Right Panel: Active Questionnaire Builder & Cycle Assignment --}}
        <div class="lg:col-span-8 space-y-4">
            <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                {{-- Header with Single + Add Question Button --}}
                <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-sm font-bold text-slate-900" x-text="current().full_title"></h3>
                            <span x-show="current().is_unified_3tier" class="px-2 py-0.5 rounded-full bg-blue-50 text-[#10379B] text-[10px] font-bold">
                                Unified 1-to-1 Across Stages 1, 2 &amp; 3
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5" x-text="current().confidentiality"></p>
                    </div>
                    <button type="button" @click="openAdd()"
                            class="px-3.5 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold shrink-0">
                        + Add Question
                    </button>
                </div>

                {{-- Direct Cycle Connection Bar --}}
                <div class="px-5 py-3.5 bg-[#F8FAFC] border-b border-slate-100">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                        <span class="text-[11px] font-bold text-slate-700">Connected Appraisal Cycle(s):</span>
                        <span class="text-[11px] text-slate-400">Launched cycles lock a snapshot; edits apply to Draft &amp; future cycles.</span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="cyc in availableCycles" :key="cyc.title">
                            <button type="button" @click="toggleCycleAssignment(cyc.title)"
                                    :class="current().assigned_cycles.includes(cyc.title)
                                        ? 'bg-[#10379B] text-white border-[#10379B]'
                                        : 'bg-white text-slate-600 border-slate-200 hover:border-blue-300'"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border text-[11px] font-semibold transition">
                                <span x-text="current().assigned_cycles.includes(cyc.title) ? '✓' : '+'"></span>
                                <span x-text="cyc.title"></span>
                                <span class="text-[10px] opacity-75" x-text="'(' + cyc.status + ')'"></span>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Unified 3-Tier Explainer Banner --}}
                <div x-show="current().is_unified_3tier" class="px-5 py-3 bg-blue-50/50 border-b border-blue-100 text-[11px] text-slate-600">
                    <strong class="text-[#10379B]">How Unified 3-Tier Questions Work:</strong>
                    Every rating question added here is automatically evaluated across <strong>Stage 1 (Director Self)</strong>, <strong>Stage 2 (Committee Chairman)</strong>, and <strong>Stage 3 (Board Chairman)</strong> for exact 1-to-1 comparison in the Board Matrix. You can optionally customize wording per stage when editing any question.
                </div>

                {{-- Questions List --}}
                <div class="divide-y divide-slate-100">
                    <template x-for="(q, idx) in current().questions" :key="idx">
                        <div class="p-4 flex flex-col sm:flex-row sm:items-start justify-between gap-4 hover:bg-slate-50/70">
                            <div class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-md bg-blue-50 text-[#10379B] font-bold text-xs flex items-center justify-center shrink-0 mt-0.5" x-text="idx + 1"></span>
                                <div>
                                    <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold"
                                              :class="q.type === 'rating_1_5' ? 'bg-emerald-50 text-emerald-700' : 'bg-purple-50 text-purple-700'"
                                              x-text="q.type === 'rating_1_5' ? '1–5 / N/A Rating' : 'Open-Ended'"></span>
                                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-medium" x-text="q.competency"></span>
                                        <span x-show="current().is_unified_3tier && (q.stage2_text || q.stage3_text)"
                                              class="px-2 py-0.5 rounded bg-blue-50 text-[#10379B] text-[10px] font-semibold">
                                            Tailored Stage Wording
                                        </span>
                                    </div>
                                    <p class="text-xs font-semibold text-slate-900 leading-relaxed" x-text="q.text"></p>
                                    <div x-show="current().is_unified_3tier && (q.stage2_text || q.stage3_text)" class="mt-2 space-y-1 text-[11px] text-slate-500 pl-2.5 border-l-2 border-slate-200">
                                        <div x-show="q.stage2_text"><strong class="text-purple-700">Stage 2 (Committee Chair):</strong> <span x-text="q.stage2_text"></span></div>
                                        <div x-show="q.stage3_text"><strong class="text-emerald-700">Stage 3 (Board Chair):</strong> <span x-text="q.stage3_text"></span></div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-1 shrink-0 self-end sm:self-center">
                                <button type="button" @click="move(idx, -1)" class="px-2 py-1 rounded border border-slate-200 text-xs text-slate-500 hover:bg-white" title="Move Up">&uarr;</button>
                                <button type="button" @click="move(idx, 1)" class="px-2 py-1 rounded border border-slate-200 text-xs text-slate-500 hover:bg-white" title="Move Down">&darr;</button>
                                <button type="button" @click="openEdit(idx)" class="px-2.5 py-1 rounded border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-white">Edit</button>
                                <button type="button" @click="remove(idx)" class="px-2 py-1 rounded text-rose-500 hover:bg-rose-50 text-xs font-bold" title="Delete">&times;</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    @include('account.questionnaires.components.question-modal')
</div>
