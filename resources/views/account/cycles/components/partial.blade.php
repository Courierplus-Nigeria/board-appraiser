<div x-data="{
        cycles: @js($initialCycles),
        filterCadence: 'all',
        modalOpen: false,
        editingIdx: null,
        form: {
            title: '', cadence: 'Quarterly', period_label: '',
            start_date: '2027-04-01', stage1_deadline: '2027-04-14', stage2_deadline: '2027-04-22', stage3_deadline: '2027-04-30',
            scoring_mode: 'Blind / Independent', reminder_rule: '7d, 3d & 24h before deadline', status: 'Draft',
            forms_enabled: ['Individual Self-Assessment', 'Committee Chair Review', 'Board Chair Final Rating'],
        },
        openCreate() {
            this.editingIdx = null;
            this.form = {
                title: 'Q2 2027 Board & Committee Appraisal', cadence: 'Quarterly', period_label: 'Q2 2027 (Apr – Jun)',
                start_date: '2027-04-01', stage1_deadline: '2027-04-14', stage2_deadline: '2027-04-22', stage3_deadline: '2027-04-30',
                scoring_mode: 'Blind / Independent', reminder_rule: '7d, 3d & 24h before deadline', status: 'Draft',
                forms_enabled: ['Individual Self-Assessment', 'Committee Chair Review', 'Board Chair Final Rating', 'Board Effectiveness (18 Qs)'],
            };
            this.modalOpen = true;
        },
        openEdit(idx) {
            this.editingIdx = idx;
            this.form = JSON.parse(JSON.stringify(this.cycles[idx]));
            this.modalOpen = true;
        },
        toggleForm(name) {
            this.form.forms_enabled = this.form.forms_enabled.includes(name)
                ? this.form.forms_enabled.filter(i => i !== name)
                : [...this.form.forms_enabled, name];
        },
        saveCycle() {
            if (!this.form.title.trim()) return this.notify('Enter a cycle title');
            const rec = { ...this.form, completion: this.editingIdx !== null ? this.cycles[this.editingIdx].completion : 0, participants: '9 Directors • 4 Committees' };
            if (this.editingIdx !== null) {
                this.cycles[this.editingIdx] = rec;
                if (rec.status === 'Active') {
                    this.setBlindMode(rec.scoring_mode === 'Blind / Independent');
                }
                this.notify('Updated appraisal cycle: ' + rec.title + ' (' + rec.scoring_mode + ')');
            } else {
                this.cycles.unshift(rec);
                this.setBlindMode(rec.scoring_mode === 'Blind / Independent');
                this.notify('Created new ' + rec.cadence + ' appraisal period: ' + rec.title);
            }
            this.modalOpen = false;
        },
        launch(idx) {
            this.cycles[idx].status = 'Active';
            this.setCycle(this.cycles[idx].title);
            this.setBlindMode(this.cycles[idx].scoring_mode === 'Blind / Independent');
            this.notify('Launched ' + this.cycles[idx].title + ' (' + this.cycles[idx].scoring_mode + ')');
        },
        close(idx) {
            this.cycles[idx].status = 'Closed';
            this.cycles[idx].completion = 100;
            this.notify('Closed & archived ' + this.cycles[idx].title);
        }
    }">

    @component('layouts.component.page-header', [
        'title' => 'Appraisal Cycles & Periods',
        'subtitle' => 'Create and manage Annual, Quarterly, Bi-Annual, or Ad-Hoc Board appraisal flows with stage-by-stage submission deadlines.',
    ])
        @slot('actions')
            <a href="{{ route('account.questionnaires.index') }}"
               class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">
                Question Builder
            </a>
            <button type="button" @click="openCreate()"
                    class="px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">
                + New Appraisal Cycle
            </button>
        @endslot
    @endcomponent

    <div class="flex flex-wrap items-center gap-2 mb-5">
        @foreach(['all' => 'All Periods', 'Annual' => 'Annual', 'Quarterly' => 'Quarterly', 'Ad-Hoc' => 'Ad-Hoc / Special'] as $k => $l)
            <button type="button" @click="filterCadence = '{{ $k }}'"
                    :class="filterCadence === '{{ $k }}' ? 'bg-[#10379B] text-white border-[#10379B]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                    class="px-3.5 py-1.5 rounded-lg border text-xs font-semibold transition">{{ $l }}</button>
        @endforeach
    </div>

    <div class="space-y-4">
        <template x-for="(cycle, idx) in cycles" :key="idx">
            <div x-show="filterCadence === 'all' || cycle.cadence === filterCadence"
                 class="bg-white rounded-xl border border-slate-200/90 p-5">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold"
                                  :class="cycle.status === 'Active' ? 'bg-emerald-50 text-emerald-700' : (cycle.status === 'Draft' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600')"
                                  x-text="cycle.status"></span>
                            <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-[#10379B] text-[11px] font-semibold" x-text="cycle.cadence"></span>
                            <span class="text-xs text-slate-400" x-text="cycle.period_label"></span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900" x-text="cycle.title"></h3>
                        <p class="text-xs text-slate-500 mt-0.5" x-text="cycle.participants + ' • ' + cycle.scoring_mode + ' • ' + cycle.reminder_rule"></p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <button type="button" @click="setCycle(cycle.title); setBlindMode(cycle.scoring_mode === 'Blind / Independent')" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">Switch Here</button>
                        <button type="button" @click="openEdit(idx)" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">Edit Deadlines</button>
                        <button type="button" x-show="cycle.status === 'Draft'" @click="launch(idx)" class="px-3.5 py-1.5 rounded-lg bg-[#10379B] text-white text-xs font-semibold">Launch Flow</button>
                        <button type="button" x-show="cycle.status === 'Active'" @click="close(idx)" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-600 text-xs font-semibold">Close</button>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-4 text-xs">
                    <div class="p-3 rounded-lg bg-[#F8FAFC] border border-slate-100"><div class="text-[10px] text-slate-400">Open Date</div><div class="font-bold text-slate-800 mt-0.5" x-text="cycle.start_date"></div></div>
                    <div class="p-3 rounded-lg bg-[#F8FAFC] border border-slate-100"><div class="text-[10px] text-[#10379B]">Stage 1 Self Due</div><div class="font-bold text-slate-800 mt-0.5" x-text="cycle.stage1_deadline"></div></div>
                    <div class="p-3 rounded-lg bg-[#F8FAFC] border border-slate-100"><div class="text-[10px] text-purple-700">Stage 2 Comm. Chair Due</div><div class="font-bold text-slate-800 mt-0.5" x-text="cycle.stage2_deadline"></div></div>
                    <div class="p-3 rounded-lg bg-[#F8FAFC] border border-slate-100"><div class="text-[10px] text-emerald-700">Stage 3 Final Sign-Off</div><div class="font-bold text-slate-800 mt-0.5" x-text="cycle.stage3_deadline"></div></div>
                </div>
            </div>
        </template>
    </div>

    @include('account.cycles.components.cycle-modal')
</div>
