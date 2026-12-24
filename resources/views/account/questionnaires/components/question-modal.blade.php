<div x-show="questionModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-[1px]">
    <div @click.outside="questionModalOpen = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900" x-text="editingIdx !== null ? 'Edit Assessment Question' : 'Add Rating Question'"></h3>
            <button type="button" @click="questionModalOpen = false" class="text-slate-400 hover:text-slate-700">&times;</button>
        </div>
        <div class="p-6 space-y-4 text-xs">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Question Type</label>
                    <select x-model="qForm.type" class="w-full rounded-lg border border-slate-200 px-3 py-2 bg-white">
                        <option value="rating_1_5">1–5 / N/A Rating Scale</option>
                        <option value="open_text">Open-Ended Text</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Competency Category</label>
                    <input type="text" x-model="qForm.competency" class="w-full rounded-lg border border-slate-200 px-3 py-2">
                </div>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Question Text</label>
                <textarea rows="3" x-model="qForm.text" placeholder="Enter rating criteria..." class="w-full rounded-lg border border-slate-200 px-3 py-2"></textarea>
            </div>
        </div>
        <div class="px-6 py-3.5 bg-[#F8FAFC] border-t border-slate-100 flex justify-end gap-2">
            <button type="button" @click="questionModalOpen = false" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700">Cancel</button>
            <button type="button" @click="saveQuestion()" class="px-5 py-2 rounded-lg bg-[#10379B] text-white text-xs font-semibold">Save Question</button>
        </div>
    </div>
</div>
