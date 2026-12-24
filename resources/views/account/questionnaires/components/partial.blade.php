<div x-data="{
        templates: @js($initialTemplates),
        selectedKey: 'self_assessment',
        questionModalOpen: false,
        editingIdx: null,
        qForm: { text: '', competency: 'Strategic Knowledge', type: 'rating_1_5', required: true, active: true },
        current() { return this.templates.find(t => t.key === this.selectedKey) || this.templates[0]; },
        openAdd() {
            this.editingIdx = null;
            this.qForm = { text: '', competency: 'Strategic Knowledge', type: 'rating_1_5', required: true, active: true };
            this.questionModalOpen = true;
        },
        openEdit(idx) {
            this.editingIdx = idx;
            this.qForm = JSON.parse(JSON.stringify(this.current().questions[idx]));
            this.questionModalOpen = true;
        },
        saveQuestion() {
            if (!this.qForm.text.trim()) return this.notify('Enter question wording');
            const list = this.current().questions;
            if (this.editingIdx !== null) {
                list[this.editingIdx] = { ...this.qForm };
                this.notify('Updated question #' + (this.editingIdx + 1));
            } else {
                list.push({ ...this.qForm });
                this.notify('Added new rating question to ' + this.current().short_title);
            }
            this.questionModalOpen = false;
        },
        move(idx, dir) {
            const list = this.current().questions;
            const target = idx + dir;
            if (target < 0 || target >= list.length) return;
            [list[idx], list[target]] = [list[target], list[idx]];
        },
        remove(idx) {
            this.current().questions.splice(idx, 1);
            this.notify('Removed question from instrument');
        }
    }">

    @component('layouts.component.page-header', [
        'title' => 'Questionnaires & Rating Question Builder',
        'subtitle' => 'Add, edit, reorder, or disable 1–5 rating questions and open-ended prompts across all 6 NCCG instruments.',
    ])
        @slot('actions')
            <button type="button" @click="openAdd()"
                    class="px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">
                + Add Rating Question
            </button>
        @endslot
    @endcomponent

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 space-y-2">
            <template x-for="tpl in templates" :key="tpl.key">
                <button type="button" @click="selectedKey = tpl.key"
                        :class="selectedKey === tpl.key ? 'bg-blue-50 border-[#10379B] text-[#10379B]' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50'"
                        class="w-full p-4 rounded-xl border text-left transition flex items-start justify-between gap-3">
                    <div>
                        <div class="text-[10px] font-semibold uppercase tracking-wider opacity-75" x-text="tpl.stage_target"></div>
                        <div class="text-xs font-bold mt-0.5" x-text="tpl.short_title"></div>
                    </div>
                    <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-[11px] font-semibold text-slate-700 shrink-0" x-text="tpl.questions.length + ' Qs'"></span>
                </button>
            </template>
        </div>

        <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200/90 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-slate-900" x-text="current().full_title"></h3>
                    <p class="text-xs text-slate-500" x-text="current().confidentiality"></p>
                </div>
                <button type="button" @click="openAdd()" class="px-3 py-1.5 rounded-lg bg-[#10379B] text-white text-xs font-semibold shrink-0">+ Add Question</button>
            </div>

            <div class="divide-y divide-slate-100">
                <template x-for="(q, idx) in current().questions" :key="idx">
                    <div class="p-4 flex flex-col sm:flex-row sm:items-start justify-between gap-4 hover:bg-slate-50/70">
                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-md bg-blue-50 text-[#10379B] font-bold text-xs flex items-center justify-center shrink-0" x-text="idx + 1"></span>
                            <div>
                                <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold"
                                          :class="q.type === 'rating_1_5' ? 'bg-emerald-50 text-emerald-700' : 'bg-purple-50 text-purple-700'"
                                          x-text="q.type === 'rating_1_5' ? '1–5 / N/A Rating' : 'Open-Ended'"></span>
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-medium" x-text="q.competency"></span>
                                </div>
                                <p class="text-xs font-semibold text-slate-900 leading-relaxed" x-text="q.text"></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1 shrink-0 self-end sm:self-center">
                            <button type="button" @click="move(idx, -1)" class="px-2 py-1 rounded border border-slate-200 text-xs text-slate-500 hover:bg-white">&uarr;</button>
                            <button type="button" @click="move(idx, 1)" class="px-2 py-1 rounded border border-slate-200 text-xs text-slate-500 hover:bg-white">&darr;</button>
                            <button type="button" @click="openEdit(idx)" class="px-2.5 py-1 rounded border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-white">Edit</button>
                            <button type="button" @click="remove(idx)" class="px-2 py-1 rounded text-rose-500 hover:bg-rose-50 text-xs font-bold">&times;</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @include('account.questionnaires.components.question-modal')
</div>
