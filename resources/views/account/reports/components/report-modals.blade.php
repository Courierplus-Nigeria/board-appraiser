{{-- Modal 1: Add / Edit Board Improvement Action Plan Item --}}
<div x-show="actionModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-[1px]">
    <div @click.outside="actionModalOpen = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900" x-text="editingActionIdx !== null ? 'Edit Action Plan Item' : 'Add Board Improvement Action'"></h3>
            <button type="button" @click="actionModalOpen = false" class="text-slate-400 hover:text-slate-700 text-lg">&times;</button>
        </div>
        <div class="p-6 space-y-4 text-xs">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Priority Evaluation Finding</label>
                <input type="text" x-model="actionForm.finding" placeholder="e.g., Executive Succession Bench Depth"
                       class="w-full rounded-lg border border-slate-200 px-3 py-2 focus:outline-none focus:border-[#10379B]">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Agreed Remediation Action</label>
                <textarea rows="3" x-model="actionForm.action" placeholder="Specify the concrete governance action and deliverable..."
                          class="w-full rounded-lg border border-slate-200 px-3 py-2 focus:outline-none focus:border-[#10379B]"></textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Responsible Owner</label>
                    <input type="text" x-model="actionForm.owner" class="w-full rounded-lg border border-slate-200 px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Target Timeline</label>
                    <input type="text" x-model="actionForm.timeline" placeholder="e.g., Q2 2027" class="w-full rounded-lg border border-slate-200 px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Status</label>
                    <select x-model="actionForm.status_label" class="w-full rounded-lg border border-slate-200 px-2.5 py-2 bg-white">
                        <option value="Scheduled">Scheduled</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Adopted">Adopted</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="px-6 py-3.5 bg-[#F8FAFC] border-t border-slate-100 flex justify-end gap-2">
            <button type="button" @click="actionModalOpen = false" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700">Cancel</button>
            <button type="button" @click="saveAction()" class="px-5 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">Save Action</button>
        </div>
    </div>
</div>

{{-- Modal 2: Add / Edit Training Recommendation --}}
<div x-show="trainingModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-[1px]">
    <div @click.outside="trainingModalOpen = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900" x-text="editingTrainingIdx !== null ? 'Edit Training Recommendation' : 'Add Board Training Program'"></h3>
            <button type="button" @click="trainingModalOpen = false" class="text-slate-400 hover:text-slate-700 text-lg">&times;</button>
        </div>
        <div class="p-6 space-y-4 text-xs">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Program / Workshop Title</label>
                    <input type="text" x-model="trainingForm.program" placeholder="e.g., IFRS & Capital Allocation Workshop"
                           class="w-full rounded-lg border border-slate-200 px-3 py-2 focus:outline-none focus:border-[#10379B]">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Target Quarter</label>
                    <input type="text" x-model="trainingForm.quarter" placeholder="e.g., Q3 2027"
                           class="w-full rounded-lg border border-slate-200 px-3 py-2">
                </div>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Evaluation Rationale / Skill Gap Addressed</label>
                <textarea rows="3" x-model="trainingForm.rationale" placeholder="Why this training was recommended from the evaluation..."
                          class="w-full rounded-lg border border-slate-200 px-3 py-2 focus:outline-none focus:border-[#10379B]"></textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Target Audience</label>
                    <input type="text" x-model="trainingForm.audience" class="w-full rounded-lg border border-slate-200 px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Status</label>
                    <select x-model="trainingForm.status" class="w-full rounded-lg border border-slate-200 px-3 py-2 bg-white">
                        <option value="Recommended">Recommended</option>
                        <option value="Approved">Approved</option>
                        <option value="Scheduled">Scheduled</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="px-6 py-3.5 bg-[#F8FAFC] border-t border-slate-100 flex justify-end gap-2">
            <button type="button" @click="trainingModalOpen = false" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700">Cancel</button>
            <button type="button" @click="saveTraining()" class="px-5 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">Save Program</button>
        </div>
    </div>
</div>

{{-- Modal 3: Export Complete Board Pack Selector --}}
<div x-show="exportModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-[1px]">
    <div @click.outside="exportModalOpen = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Export Complete Board Pack</h3>
            <button type="button" @click="exportModalOpen = false" class="text-slate-400 hover:text-slate-700 text-lg">&times;</button>
        </div>
        <div class="p-6 space-y-4 text-xs">
            <p class="text-slate-500">Select the deliverables to compile into the official NCCG 2018 Board Evaluation Pack:</p>
            <div class="space-y-2">
                @foreach(['Board Effectiveness', 'Committee Reports', 'Chairman Review', 'Director Dossiers', 'Action Plan', 'Training Matrix'] as $del)
                    <label class="flex items-center gap-2.5 p-2.5 rounded-lg border border-slate-200 cursor-pointer hover:bg-slate-50">
                        <input type="checkbox" :checked="exportSelected.includes('{{ $del }}')" @change="toggleExportItem('{{ $del }}')" class="rounded text-[#10379B]">
                        <span class="font-semibold text-slate-800">{{ $del }}</span>
                    </label>
                @endforeach
            </div>
            <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer pt-1">
                <input type="checkbox" x-model="includeWatermark" class="rounded text-[#10379B]">
                <span>Stamp “STRICTLY CONFIDENTIAL — BOARD USE ONLY” watermark</span>
            </label>
        </div>
        <div class="px-6 py-3.5 bg-[#F8FAFC] border-t border-slate-100 flex justify-end gap-2">
            <button type="button" @click="exportModalOpen = false" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700">Cancel</button>
            <button type="button" @click="runBoardPackExport()" class="px-5 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">Generate PDF Pack</button>
        </div>
    </div>
</div>
