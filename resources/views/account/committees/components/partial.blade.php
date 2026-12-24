<div x-data="{
        committees: @js($initialCommittees),
        directors: @js($availableDirectors),
        search: '',
        typeFilter: 'all',
        modalOpen: false,
        deleteModalOpen: false,
        editingIdx: null,
        deletingIdx: null,
        form: {
            code: '',
            name: '',
            short_name: '',
            type: 'Standing Committee',
            chair_name: '',
            mandate: '',
            members_count: 3,
            status: 'Active',
        },
        openCreate() {
            this.editingIdx = null;
            this.form = {
                code: 'COM-00' + (this.committees.length + 1),
                name: '',
                short_name: '',
                type: 'Standing Committee',
                chair_name: this.directors[0] || '',
                mandate: '',
                members_count: 0,
                status: 'Active',
            };
            this.modalOpen = true;
        },
        openEdit(idx) {
            this.editingIdx = idx;
            this.form = JSON.parse(JSON.stringify(this.committees[idx]));
            this.modalOpen = true;
        },
        saveCommittee() {
            if (!this.form.name.trim() || !this.form.short_name.trim()) {
                return this.notify('Please enter both Committee Name and Short Label');
            }
            if (this.editingIdx !== null) {
                this.committees[this.editingIdx] = { ...this.form };
                this.notify('Updated committee: ' + this.form.name);
            } else {
                this.committees.push({ ...this.form });
                this.notify('Added new committee: ' + this.form.name);
            }
            this.modalOpen = false;
        },
        confirmDelete(idx) {
            this.deletingIdx = idx;
            this.deleteModalOpen = true;
        },
        deleteCommittee() {
            if (this.deletingIdx === null) return;
            const removed = this.committees[this.deletingIdx].name;
            this.committees.splice(this.deletingIdx, 1);
            this.deleteModalOpen = false;
            this.deletingIdx = null;
            this.notify('Deleted committee: ' + removed);
        },
        toggleStatus(idx) {
            const cur = this.committees[idx].status;
            this.committees[idx].status = cur === 'Active' ? 'Archived' : 'Active';
            this.notify(this.committees[idx].name + ' marked as ' + this.committees[idx].status);
        }
    }">

    @component('layouts.component.page-header', [
        'title' => 'Standing Committees & Chairmanship',
        'subtitle' => 'Create, edit, or delete Board standing and ad-hoc committees and designate Committee Chairmen for Stage 2 evaluations.',
    ])
        @slot('actions')
            <a href="{{ route('account.members.index') }}"
               class="inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">
                Manage Member Roster
            </a>
            <button type="button" @click="openCreate()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold transition">
                + Add Committee
            </button>
        @endslot
    @endcomponent

    {{-- Top 4 Pastel KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200/90 p-5">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-xs font-medium text-slate-500">Total Committees</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900" x-text="committees.length"></div>
                    <div class="mt-1.5 text-[11px] font-medium text-emerald-600">Configured for Stage 2 routing</div>
                </div>
                <div class="w-9 h-9 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200/90 p-5">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-xs font-medium text-slate-500">Active Committees</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900" x-text="committees.filter(c => c.status === 'Active').length"></div>
                    <div class="mt-1.5 text-[11px] font-medium text-emerald-600">Included in current cycle</div>
                </div>
                <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200/90 p-5">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-xs font-medium text-slate-500">Assigned Chairmen</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900" x-text="committees.filter(c => c.chair_name).length"></div>
                    <div class="mt-1.5 text-[11px] font-medium text-[#10379B]">Self-review loop bypass active</div>
                </div>
                <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200/90 p-5">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-xs font-medium text-slate-500">Archived Committees</div>
                    <div class="mt-2 text-2xl font-bold text-slate-900" x-text="committees.filter(c => c.status !== 'Active').length"></div>
                    <div class="mt-1.5 text-[11px] font-medium text-slate-500">Retained for past cycles</div>
                </div>
                <div class="w-9 h-9 rounded-lg bg-rose-100 text-rose-500 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Search & Filter Row --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <div class="relative w-full sm:w-72">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" x-model="search" placeholder="Search committee or chairman..."
                   class="w-full bg-white rounded-lg border border-slate-200 pl-9 pr-3 py-2 text-xs focus:outline-none focus:border-[#10379B]">
        </div>
        <div class="flex items-center gap-2">
            <select x-model="typeFilter" class="bg-white rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 focus:outline-none">
                <option value="all">Type: All</option>
                <option value="Standing Committee">Standing Committee</option>
                <option value="Ad-Hoc Committee">Ad-Hoc Committee</option>
            </select>
        </div>
    </div>

    {{-- Committees Table Card --}}
    <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-2">
            <h3 class="text-sm font-bold text-slate-900">All Board Committees</h3>
            <span class="px-2 py-0.5 rounded-md bg-blue-50 text-[#10379B] text-xs font-semibold" x-text="committees.length"></span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                <thead class="bg-[#F8FAFC] text-[11px] font-semibold text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Code</th>
                        <th class="px-4 py-3">Committee Name &amp; Mandate</th>
                        <th class="px-4 py-3">Short Label</th>
                        <th class="px-4 py-3">Committee Chairman</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Members</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="(c, idx) in committees" :key="idx">
                        <tr x-show="(typeFilter === 'all' || c.type === typeFilter) && (!search || c.name.toLowerCase().includes(search.toLowerCase()) || c.chair_name.toLowerCase().includes(search.toLowerCase()))"
                            class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-4 font-mono text-[11px] text-slate-500" x-text="c.code"></td>
                            <td class="px-4 py-4 max-w-md">
                                <div class="font-semibold text-slate-900" x-text="c.name"></div>
                                <div class="text-[11px] text-slate-500 mt-0.5 line-clamp-2" x-text="c.mandate"></div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="px-2 py-0.5 rounded bg-blue-50 text-[#10379B] text-[11px] font-semibold" x-text="c.short_name"></span>
                            </td>
                            <td class="px-4 py-4 font-semibold text-slate-800" x-text="c.chair_name || 'Unassigned'"></td>
                            <td class="px-4 py-4 text-slate-600" x-text="c.type"></td>
                            <td class="px-4 py-4 font-semibold text-slate-700" x-text="c.members_count + ' Directors'"></td>
                            <td class="px-4 py-4">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold"
                                      :class="c.status === 'Active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500'"
                                      x-text="c.status"></span>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" @click="openEdit(idx)"
                                            class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">
                                        Edit
                                    </button>
                                    <button type="button" @click="toggleStatus(idx)"
                                            class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-medium"
                                            x-text="c.status === 'Active' ? 'Archive' : 'Activate'"></button>
                                    <button type="button" @click="confirmDelete(idx)"
                                            class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Reusable Add/Edit & Delete Modals --}}
    @include('account.committees.components.committee-modal')
</div>
