{{-- Modal 1: Add / Edit Committee --}}
<div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-[1px]">
    <div @click.outside="modalOpen = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900" x-text="editingIdx !== null ? 'Edit Board Committee' : 'Add New Board Committee'"></h3>
            <button type="button" @click="modalOpen = false" class="text-slate-400 hover:text-slate-700 text-lg">&times;</button>
        </div>

        <div class="p-6 space-y-4 text-xs">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Full Committee Name</label>
                    <input type="text" x-model="form.name" placeholder="e.g., ESG & Sustainability Committee"
                           class="w-full rounded-lg border border-slate-200 px-3 py-2 focus:outline-none focus:border-[#10379B]">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Short Label</label>
                    <input type="text" x-model="form.short_name" placeholder="e.g., ESG & Sust."
                           class="w-full rounded-lg border border-slate-200 px-3 py-2 focus:outline-none focus:border-[#10379B]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Committee Type</label>
                    <select x-model="form.type" class="w-full rounded-lg border border-slate-200 px-3 py-2 bg-white">
                        <option value="Standing Committee">Standing Committee</option>
                        <option value="Ad-Hoc Committee">Ad-Hoc Committee</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Designated Committee Chairman</label>
                    <select x-model="form.chair_name" class="w-full rounded-lg border border-slate-200 px-3 py-2 bg-white">
                        <option value="">Unassigned</option>
                        <template x-for="dir in directors" :key="dir">
                            <option :value="dir" x-text="dir"></option>
                        </template>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Mandate / Terms of Reference Summary</label>
                <textarea rows="3" x-model="form.mandate" placeholder="Briefly describe this committee's oversight responsibilities..."
                          class="w-full rounded-lg border border-slate-200 px-3 py-2 focus:outline-none focus:border-[#10379B]"></textarea>
            </div>
        </div>

        <div class="px-6 py-3.5 bg-[#F8FAFC] border-t border-slate-100 flex justify-end gap-2">
            <button type="button" @click="modalOpen = false" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700">Cancel</button>
            <button type="button" @click="saveCommittee()" class="px-5 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">Save Committee</button>
        </div>
    </div>
</div>

{{-- Modal 2: Delete Confirmation --}}
<div x-show="deleteModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-[1px]">
    <div @click.outside="deleteModalOpen = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden">
        <div class="p-6">
            <div class="w-10 h-10 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-sm mb-3">!</div>
            <h3 class="text-sm font-bold text-slate-900">Delete Board Committee?</h3>
            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                Are you sure you want to remove <strong class="text-slate-800" x-text="deletingIdx !== null ? committees[deletingIdx]?.name : ''"></strong>?
                Historical evaluation records from closed cycles will remain archived; future cycles will no longer include this committee.
            </p>
        </div>
        <div class="px-6 py-3.5 bg-[#F8FAFC] border-t border-slate-100 flex justify-end gap-2">
            <button type="button" @click="deleteModalOpen = false" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700">Cancel</button>
            <button type="button" @click="deleteCommittee()" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">Confirm Delete</button>
        </div>
    </div>
</div>
