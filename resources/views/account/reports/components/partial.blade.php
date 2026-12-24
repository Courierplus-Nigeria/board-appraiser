<div x-data="{
        tab: 'board',
        actionItems: @js($reportsData['action_plan']),
        trainings: @js($reportsData['trainings']),
        directorSearch: '',

        // Modals
        actionModalOpen: false,
        editingActionIdx: null,
        actionForm: { finding: '', action: '', owner: 'Company Secretary', timeline: 'Q1 2027', status_label: 'Scheduled' },

        trainingModalOpen: false,
        editingTrainingIdx: null,
        trainingForm: { quarter: 'Q2 2027', program: '', rationale: '', audience: 'Full Board & ExCo', status: 'Recommended' },

        exportModalOpen: false,
        exportSelected: ['Board Effectiveness', 'Committee Reports', 'Chairman Review', 'Director Dossiers', 'Action Plan', 'Training Matrix'],
        includeWatermark: true,

        // Action Plan CRUD
        openAddAction() {
            this.editingActionIdx = null;
            this.actionForm = { finding: '', action: '', owner: 'Governance & HR Chair', timeline: 'Q2 2027', status_label: 'Scheduled' };
            this.actionModalOpen = true;
        },
        openEditAction(idx) {
            this.editingActionIdx = idx;
            this.actionForm = JSON.parse(JSON.stringify(this.actionItems[idx]));
            this.actionModalOpen = true;
        },
        saveAction() {
            if (!this.actionForm.finding.trim() || !this.actionForm.action.trim()) {
                return this.notify('Enter both Priority Finding and Remediation Action');
            }
            if (this.editingActionIdx !== null) {
                this.actionItems[this.editingActionIdx] = { ...this.actionForm };
                this.notify('Updated Action Plan item');
            } else {
                this.actionItems.unshift({ ...this.actionForm });
                this.notify('Added new item to 2027 Board Improvement Action Plan');
            }
            this.actionModalOpen = false;
        },
        deleteAction(idx) {
            this.actionItems.splice(idx, 1);
            this.notify('Removed Action Plan item');
        },

        // Training Recommendations CRUD
        openAddTraining() {
            this.editingTrainingIdx = null;
            this.trainingForm = { quarter: 'Q3 2027', program: '', rationale: '', audience: 'All Non-Executive Directors', status: 'Recommended' };
            this.trainingModalOpen = true;
        },
        openEditTraining(idx) {
            this.editingTrainingIdx = idx;
            this.trainingForm = JSON.parse(JSON.stringify(this.trainings[idx]));
            this.trainingModalOpen = true;
        },
        saveTraining() {
            if (!this.trainingForm.program.trim()) return this.notify('Enter training program title');
            if (this.editingTrainingIdx !== null) {
                this.trainings[this.editingTrainingIdx] = { ...this.trainingForm };
                this.notify('Updated training recommendation');
            } else {
                this.trainings.push({ ...this.trainingForm });
                this.notify('Added new Board training recommendation');
            }
            this.trainingModalOpen = false;
        },
        deleteTraining(idx) {
            this.trainings.splice(idx, 1);
            this.notify('Removed training recommendation');
        },

        // Board Pack Export Toggle
        toggleExportItem(name) {
            this.exportSelected = this.exportSelected.includes(name)
                ? this.exportSelected.filter(i => i !== name)
                : [...this.exportSelected, name];
        },
        runBoardPackExport() {
            if (!this.exportSelected.length) return this.notify('Select at least one deliverable to export');
            this.exportModalOpen = false;
            this.notify('Generated Board Pack PDF with ' + this.exportSelected.length + ' deliverables!');
        }
    }">

    @component('layouts.component.page-header', [
        'title' => '6 Governance Deliverables',
        'subtitle' => 'Official NCCG 2018 Board Evaluation outputs: Board Effectiveness, Committee Reports, Anonymized Chairman Review, Individual Dossiers, Action Plan & Training.',
    ])
        @slot('actions')
            <button type="button" @click="exportModalOpen = true"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Export Complete Board Pack</span>
            </button>
        @endslot
    @endcomponent

    {{-- 6 Deliverable Tabs --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-2.5 mb-6">
        @foreach([
            ['id' => 'board', 'num' => '01', 'title' => 'Board Effectiveness'],
            ['id' => 'committees', 'num' => '02', 'title' => 'Committee Reports'],
            ['id' => 'chairman', 'num' => '03', 'title' => 'Chairman Review'],
            ['id' => 'directors', 'num' => '04', 'title' => 'Director Dossiers'],
            ['id' => 'action_plan', 'num' => '05', 'title' => 'Action Plan'],
            ['id' => 'training', 'num' => '06', 'title' => 'Training Matrix'],
        ] as $t)
            <button type="button" @click="tab = '{{ $t['id'] }}'"
                    :class="tab === '{{ $t['id'] }}' ? 'bg-[#10379B] text-white border-[#10379B]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
                    class="p-3 rounded-xl border text-left transition">
                <div class="text-[10px] font-semibold opacity-75">Deliverable {{ $t['num'] }}</div>
                <div class="text-xs font-bold mt-0.5">{{ $t['title'] }}</div>
            </button>
        @endforeach
    </div>

    {{-- TAB 1: Board Effectiveness Report + Open-Ended Qualitative Themes --}}
    <div x-show="tab === 'board'" class="space-y-5">
        <div class="bg-white rounded-xl border border-slate-200/90 p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">1. Comprehensive Board Effectiveness Report</h3>
                    <p class="text-xs text-slate-500">Aggregated across all 9 Directors (18 Rating Questions + 4 Open-Ended Reflections).</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-bold">Overall: 4.38 / 5.00</span>
                    <button type="button" @click="notify('Exporting Board Effectiveness Report PDF...')"
                            class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">
                        Download PDF
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($reportsData['board_pillars'] as $p)
                    <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200/80">
                        <div class="flex justify-between text-xs font-bold text-slate-900">
                            <span>{{ $p['name'] }}</span>
                            <span class="text-[#10379B]">{{ number_format($p['score'], 2) }}</span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-slate-200 mt-2 overflow-hidden">
                            <div class="h-1.5 rounded-full bg-[#10379B]" style="width: {{ ($p['score']/5)*100 }}%"></div>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-2 leading-relaxed">{{ $p['summary'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Synthesized Qualitative Themes (4 Open-Ended Questions) --}}
            <div class="pt-4 border-t border-slate-100">
                <div class="border-l-2 border-[#10379B] pl-3 mb-3">
                    <h4 class="text-xs font-bold text-slate-900">Anonymized Qualitative Themes (4 Open-Ended Reflections)</h4>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                    <div class="p-3.5 rounded-lg bg-emerald-50/50 border border-emerald-100">
                        <strong class="text-emerald-800 block mb-1">Top Board Strengths</strong>
                        <span class="text-slate-600">Respectful debate, disciplined capital allocation, and clear separation between oversight and management.</span>
                    </div>
                    <div class="p-3.5 rounded-lg bg-blue-50/50 border border-blue-100">
                        <strong class="text-[#10379B] block mb-1">Single Highest-Impact Improvement</strong>
                        <span class="text-slate-600">Deliver Board packs 7 clear days ahead of meetings with 1-page executive decision summaries.</span>
                    </div>
                    <div class="p-3.5 rounded-lg bg-amber-50/50 border border-amber-100">
                        <strong class="text-amber-800 block mb-1">Risks Requiring Deeper Attention</strong>
                        <span class="text-slate-600">CEO/ExCo emergency succession depth, cybersecurity resilience, and FX macroeconomic stress-testing.</span>
                    </div>
                    <div class="p-3.5 rounded-lg bg-purple-50/50 border border-purple-100">
                        <strong class="text-purple-800 block mb-1">Requested Skills &amp; Briefings</strong>
                        <span class="text-slate-600">AI &amp; digital logistics governance, cybersecurity oversight, and ESG/sustainability disclosure readiness.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 2: Committee Reports --}}
    <div x-show="tab === 'committees'" x-cloak class="bg-white rounded-xl border border-slate-200/90 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100 mb-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">2. Standing Committee Effectiveness Reports</h3>
                <p class="text-xs text-slate-500">10-question mandate, papers, and risk scrutiny scores per Standing Committee.</p>
            </div>
            <button type="button" @click="notify('Exporting all Standing Committee Reports PDF...')"
                    class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">
                Download All PDF
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($reportsData['committees'] as $c)
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200/80 flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex justify-between items-start gap-2">
                            <div>
                                <div class="text-xs font-bold text-slate-900">{{ $c['name'] }}</div>
                                <div class="text-[11px] text-slate-500">Chair: {{ $c['chair'] }} &bull; {{ $c['meetings'] }} Meetings</div>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-[#10379B] text-xs font-bold">{{ number_format($c['score'], 2) }}/5</span>
                        </div>
                        <p class="text-xs text-slate-600 mt-2.5">{{ $c['finding'] }}</p>
                    </div>
                    <div class="flex items-center justify-between pt-2.5 border-t border-slate-200/70">
                        <a href="{{ route('account.committee-reviews.index') }}" class="text-xs font-semibold text-[#10379B] hover:underline">View Committee Queue &rarr;</a>
                        <button type="button" @click="notify('Downloading {{ $c['name'] }} Report PDF...')"
                                class="px-2.5 py-1 rounded-md bg-white border border-slate-200 text-slate-700 text-[11px] font-semibold hover:bg-slate-50">
                            PDF
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- TAB 3: Anonymized Chairman Assessment --}}
    <div x-show="tab === 'chairman'" x-cloak class="bg-white rounded-xl border border-slate-200/90 p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="text-sm font-bold text-slate-900">3. Chairman Effectiveness Assessment</h3>
                    @include('layouts.component.status-badge', ['status' => 'anonymized', 'label' => 'Strictly Anonymized (8 Peers)'])
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Peer identities stripped; reviewed by Governance &amp; HR Chair and Company Secretary.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 rounded-lg bg-purple-50 text-purple-700 text-xs font-bold">Mean: 4.62 / 5.00</span>
                <button type="button" @click="notify('Downloading Anonymized Chairman Effectiveness Report PDF...')"
                        class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">
                    Download PDF
                </button>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($reportsData['chairman_items'] as $item)
                <div class="p-3 rounded-lg border border-slate-200/80 flex items-center justify-between gap-3 text-xs">
                    <span class="font-medium text-slate-700">{{ $item['prompt'] }}</span>
                    <span class="px-2 py-0.5 rounded bg-blue-50 text-[#10379B] font-bold shrink-0">{{ number_format($item['avg'], 2) }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- TAB 4: Individual Director Feedback Dossiers --}}
    <div x-show="tab === 'directors'" x-cloak class="bg-white rounded-xl border border-slate-200/90 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100 mb-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">4. Confidential Individual Director Feedback Dossiers</h3>
                <p class="text-xs text-slate-500">Open side-by-side scorecards, export private PDFs, or dispatch individual feedback links.</p>
            </div>
            <input type="text" x-model="directorSearch" placeholder="Filter director..."
                   class="w-full sm:w-56 rounded-lg border border-slate-200 px-3 py-1.5 text-xs focus:outline-none focus:border-[#10379B]">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($reportsData['director_dossiers'] as $doc)
                <div x-show="!directorSearch || '{{ strtolower($doc['name']) }}'.includes(directorSearch.toLowerCase())"
                     class="p-4 rounded-xl border border-slate-200/80 flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex justify-between text-xs font-bold text-slate-900">
                            <span>{{ $doc['name'] }}</span>
                            <span class="text-emerald-700">{{ number_format($doc['mean'], 2) }}/5</span>
                        </div>
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $doc['role'] }}</div>
                    </div>
                    <div class="flex justify-between items-center pt-2.5 border-t border-slate-100 gap-2">
                        <a href="{{ route('account.matrix.director', ['director' => $doc['slug']]) }}" class="text-xs font-semibold text-[#10379B] hover:underline">Open Scorecard &rarr;</a>
                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="notify('Confidential scorecard link dispatched to {{ $doc['name'] }}')"
                                    class="px-2.5 py-1 rounded-md bg-blue-50 text-[#10379B] text-[11px] font-semibold hover:bg-blue-100">Send</button>
                            <button type="button" @click="notify('Downloading PDF for {{ $doc['name'] }}')"
                                    class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-[11px] font-semibold hover:bg-slate-200">PDF</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- TAB 5: Interactive Board Improvement Action Plan --}}
    <div x-show="tab === 'action_plan'" x-cloak class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-slate-900">5. 2027 Board Improvement Action Plan</h3>
                <p class="text-xs text-slate-500">Add, edit, update status, or remove agreed Board remediation items tracked quarterly.</p>
            </div>
            <button type="button" @click="openAddAction()"
                    class="px-3.5 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold shrink-0">
                + Add Action Item
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                <thead class="bg-[#F8FAFC] text-[11px] font-semibold text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Priority Finding</th>
                        <th class="px-4 py-3">Remediation Action</th>
                        <th class="px-4 py-3">Responsible Owner</th>
                        <th class="px-4 py-3">Target Timeline</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="(act, idx) in actionItems" :key="idx">
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-semibold text-slate-900" x-text="act.finding"></td>
                            <td class="px-4 py-3.5 text-slate-600 max-w-sm" x-text="act.action"></td>
                            <td class="px-4 py-3.5 text-slate-700 font-medium" x-text="act.owner"></td>
                            <td class="px-4 py-3.5 text-slate-500" x-text="act.timeline"></td>
                            <td class="px-4 py-3.5">
                                <select x-model="act.status_label" @change="notify('Action status updated to ' + act.status_label)"
                                        class="rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] font-semibold text-slate-700 focus:outline-none focus:border-[#10379B]">
                                    <option value="Scheduled">Scheduled</option>
                                    <option value="In Progress">In Progress</option>
                                    <option value="Adopted">Adopted</option>
                                    <option value="Completed">Completed</option>
                                </select>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <button type="button" @click="openEditAction(idx)"
                                        class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[11px] font-semibold">Edit</button>
                                <button type="button" @click="deleteAction(idx)"
                                        class="px-2 py-1 rounded-lg text-rose-600 hover:bg-rose-50 text-[11px] font-semibold ml-1">Delete</button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    {{-- TAB 6: Interactive Training & Development Recommendations --}}
    <div x-show="tab === 'training'" x-cloak class="bg-white rounded-xl border border-slate-200/90 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100 mb-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">6. Board Training &amp; Development Recommendations</h3>
                <p class="text-xs text-slate-500">Manage upcoming Board retreats, executive masterclasses, and director development programs.</p>
            </div>
            <button type="button" @click="openAddTraining()"
                    class="px-3.5 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold shrink-0">
                + Add Training Program
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <template x-for="(tr, idx) in trainings" :key="idx">
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200/80 flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2 py-0.5 rounded bg-blue-50 text-[#10379B] text-[11px] font-semibold" x-text="tr.quarter"></span>
                            <span class="text-[10px] font-semibold text-emerald-700" x-text="tr.status || 'Recommended'"></span>
                        </div>
                        <div class="text-xs font-bold text-slate-900 mt-2" x-text="tr.program"></div>
                        <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed" x-text="tr.rationale"></p>
                    </div>
                    <div class="pt-2.5 border-t border-slate-200/70 flex items-center justify-between gap-2">
                        <span class="text-[11px] font-medium text-slate-600 truncate" x-text="tr.audience"></span>
                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button" @click="openEditTraining(idx)" class="px-2 py-1 rounded bg-white border border-slate-200 text-[11px] font-semibold text-slate-700">Edit</button>
                            <button type="button" @click="deleteTraining(idx)" class="px-2 py-1 rounded text-rose-600 hover:bg-rose-50 text-[11px] font-semibold">&times;</button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Reusable Modals for Action Plan, Training, and Board Pack Export --}}
    @include('account.reports.components.report-modals')
</div>
