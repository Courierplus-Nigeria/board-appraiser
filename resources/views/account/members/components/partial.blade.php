<div x-data="{
        members: @js($initialMembers),
        committees: @js($initialCommittees),
        search: '',
        roleFilter: 'all',
        openMenuIdx: null,
        editModalOpen: false,
        editingIdx: null,
        mForm: { name: '', email: '', phone: '', portal_role: 'Director', board_classification: '', status: 'Active', committees: [], chaired_committees: [] },
        openEdit(idx) {
            this.openMenuIdx = null;
            this.editingIdx = idx;
            this.mForm = JSON.parse(JSON.stringify(this.members[idx]));
            this.editModalOpen = true;
        },
        toggleCommittee(shortName) {
            if (this.mForm.committees.includes(shortName)) {
                this.mForm.committees = this.mForm.committees.filter(c => c !== shortName);
                this.mForm.chaired_committees = this.mForm.chaired_committees.filter(c => c !== shortName);
            } else {
                this.mForm.committees.push(shortName);
            }
        },
        toggleChair(shortName) {
            if (!this.mForm.committees.includes(shortName)) this.mForm.committees.push(shortName);
            if (this.mForm.chaired_committees.includes(shortName)) {
                this.mForm.chaired_committees = this.mForm.chaired_committees.filter(c => c !== shortName);
            } else {
                this.mForm.chaired_committees.push(shortName);
                if (this.mForm.portal_role === 'Director') this.mForm.portal_role = 'Committee Chairman';
            }
        },
        saveEdit() {
            this.members[this.editingIdx] = { ...this.mForm };
            this.editModalOpen = false;
            this.notify('Updated role & committees for ' + this.mForm.name);
        },
        quickRole(idx, role) {
            this.members[idx].portal_role = role;
            this.notify(this.members[idx].name + ' role updated to ' + role);
        },
        toggleStatus(idx) {
            this.openMenuIdx = null;
            this.members[idx].status = this.members[idx].status === 'Active' ? 'Retired' : 'Active';
            this.notify(this.members[idx].name + ' status set to ' + this.members[idx].status);
        }
    }">

    {{-- Top 4 Pastel KPI Cards (Matching Circooles Employee Management) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        @include('layouts.component.stat-card', ['label' => 'Total Members', 'value' => count($initialMembers), 'delta' => '↑ 100% Roster verified', 'tone' => 'purple'])
        @include('layouts.component.stat-card', ['label' => 'Active Directors', 'value' => '8', 'delta' => '↑ 100% Participation', 'tone' => 'emerald'])
        @include('layouts.component.stat-card', ['label' => 'Committee Chairmen', 'value' => '3', 'delta' => 'Across 4 standing committees', 'tone' => 'blue'])
        @include('layouts.component.stat-card', ['label' => 'Retired / Inactive', 'value' => '0', 'delta' => 'Historical records preserved', 'deltaTone' => 'rose', 'tone' => 'rose'])
    </div>

    {{-- Search & Filter Row --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <div class="relative w-full sm:w-72">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" x-model="search" placeholder="Search member or email..."
                   class="w-full bg-white rounded-lg border border-slate-200 pl-9 pr-3 py-2 text-xs focus:outline-none focus:border-[#10379B]">
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <select x-model="roleFilter" class="bg-white rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 focus:outline-none">
                <option value="all">Role: All</option>
                <option value="Board Chairman">Board Chairman</option>
                <option value="Committee Chairman">Committee Chairman</option>
                <option value="Director">Director</option>
                <option value="Company Secretary">Company Secretary</option>
            </select>
            <span class="px-3 py-2 rounded-lg border border-slate-200 bg-white text-xs text-slate-500">Cycle: FY 2026</span>
        </div>
    </div>

    {{-- Main Members Table Card --}}
    <div class="bg-white rounded-xl border border-slate-200/90 overflow-visible">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-2">
            <h3 class="text-sm font-bold text-slate-900">All Board Members</h3>
            <span class="px-2 py-0.5 rounded-md bg-blue-50 text-[#10379B] text-xs font-semibold" x-text="members.length"></span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                <thead class="bg-[#F8FAFC] text-[11px] font-semibold text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Member ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Classification</th>
                        <th class="px-4 py-3">Appraisal Role</th>
                        <th class="px-4 py-3">Committees</th>
                        <th class="px-4 py-3">Appointed</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="(m, idx) in members" :key="idx">
                        <tr x-show="(roleFilter === 'all' || m.portal_role === roleFilter) && (!search || m.name.toLowerCase().includes(search.toLowerCase()) || m.email.toLowerCase().includes(search.toLowerCase()))"
                            class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5 font-mono text-[11px] text-slate-500" x-text="m.member_id"></td>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-slate-900" x-text="m.name"></div>
                                <div class="text-[11px] text-slate-400" x-text="m.email"></div>
                            </td>
                            <td class="px-4 py-3.5 text-slate-600" x-text="m.board_classification"></td>
                            <td class="px-4 py-3.5">
                                <select :value="m.portal_role" @change="quickRole(idx, $event.target.value)"
                                        class="rounded-lg border border-slate-200 bg-white px-2 py-1 text-xs font-semibold text-slate-700 focus:outline-none focus:border-[#10379B]">
                                    <option value="Board Chairman">Board Chairman</option>
                                    <option value="Committee Chairman">Committee Chairman</option>
                                    <option value="Director">Director</option>
                                    <option value="Company Secretary">Company Secretary</option>
                                </select>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex flex-wrap gap-1">
                                    <template x-if="m.committees.length === 0"><span class="text-slate-400">—</span></template>
                                    <template x-for="c in m.committees" :key="c">
                                        <span class="px-2 py-0.5 rounded text-[11px] font-medium"
                                              :class="m.chaired_committees.includes(c) ? 'bg-blue-50 text-[#10379B] font-semibold' : 'bg-slate-100 text-slate-600'"
                                              x-text="m.chaired_committees.includes(c) ? c + ' (Chair)' : c"></span>
                                    </template>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-slate-500" x-text="m.appointed"></td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold"
                                      :class="m.status === 'Active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500'"
                                      x-text="m.status"></span>
                            </td>
                            <td class="px-5 py-3.5 text-right relative">
                                <button type="button" @click="openMenuIdx = (openMenuIdx === idx ? null : idx)"
                                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 font-bold">
                                    &#8942;
                                </button>
                                <div x-show="openMenuIdx === idx" x-cloak @click.outside="openMenuIdx = null"
                                     class="absolute right-5 mt-1 w-44 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 z-30 text-left">
                                    <a href="{{ route('account.matrix.director', ['director' => 'adebayo-adeyemi']) }}"
                                       class="block px-3.5 py-2 text-xs text-slate-700 hover:bg-slate-50">View 360° Scorecard</a>
                                    <button type="button" @click="openEdit(idx)"
                                            class="w-full text-left px-3.5 py-2 text-xs text-slate-700 hover:bg-slate-50">Edit Role &amp; Committees</button>
                                    <button type="button" @click="toggleStatus(idx)"
                                            class="w-full text-left px-3.5 py-2 text-xs text-rose-600 hover:bg-rose-50"
                                            x-text="m.status === 'Active' ? 'Retire / Deactivate' : 'Reactivate Member'"></button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        {{-- Pagination Footer (Matching Circooles Table) --}}
        <div class="px-5 py-3.5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>Showing 1 to <span x-text="members.length"></span> of <span x-text="members.length"></span> entries</span>
            <div class="flex items-center gap-1">
                <span class="w-7 h-7 rounded-md bg-[#10379B] text-white font-semibold inline-flex items-center justify-center">1</span>
            </div>
        </div>
    </div>

    {{-- Edit Role & Committees Modal --}}
    <div x-show="editModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-[1px]">
        <div @click.outside="editModalOpen = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Edit Role &amp; Committee Assignments</h3>
                <button type="button" @click="editModalOpen = false" class="text-slate-400 hover:text-slate-700">&times;</button>
            </div>
            <div class="p-6 space-y-4 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Full Name</label>
                        <input type="text" x-model="mForm.name" class="w-full rounded-lg border border-slate-200 px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Appraisal Role</label>
                        <select x-model="mForm.portal_role" class="w-full rounded-lg border border-slate-200 px-3 py-2 bg-white">
                            <option value="Board Chairman">Board Chairman</option>
                            <option value="Committee Chairman">Committee Chairman</option>
                            <option value="Director">Director</option>
                            <option value="Company Secretary">Company Secretary</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-2">Standing Committees &amp; Chairmanship</label>
                    <div class="space-y-2">
                        <template x-for="comm in committees" :key="comm.short_name">
                            <div class="flex items-center justify-between p-2.5 rounded-lg border border-slate-200">
                                <label class="inline-flex items-center gap-2 font-medium text-slate-800 cursor-pointer">
                                    <input type="checkbox" :checked="mForm.committees.includes(comm.short_name)" @change="toggleCommittee(comm.short_name)">
                                    <span x-text="comm.name"></span>
                                </label>
                                <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#10379B] cursor-pointer">
                                    <input type="checkbox" :checked="mForm.chaired_committees.includes(comm.short_name)" @change="toggleChair(comm.short_name)">
                                    <span>Committee Chair</span>
                                </label>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
            <div class="px-6 py-3.5 bg-[#F8FAFC] border-t border-slate-100 flex justify-end gap-2">
                <button type="button" @click="editModalOpen = false" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700">Cancel</button>
                <button type="button" @click="saveEdit()" class="px-4 py-2 rounded-lg bg-[#10379B] text-white text-xs font-semibold">Save Changes</button>
            </div>
        </div>
    </div>
</div>
