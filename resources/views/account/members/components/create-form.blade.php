{{-- 2x2 Card Form Layout Matching Uploaded Circooles "Add Employee" Screen --}}
<div x-data="{
        selectedCommittees: ['Audit & Risk', 'Governance & HR'],
        toggleComm(name) {
            if (this.selectedCommittees.includes(name)) {
                this.selectedCommittees = this.selectedCommittees.filter(i => i !== name);
            } else {
                this.selectedCommittees.push(name);
            }
        }
    }" class="space-y-6">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Card 1: Personal Information --}}
        <div class="bg-white rounded-xl border border-slate-200/90 p-6">
            <div class="border-l-2 border-[#10379B] pl-3 mb-5">
                <h3 class="text-sm font-bold text-slate-900">Personal Information</h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-medium text-slate-700 mb-1.5">First Name</label>
                    <input type="text" placeholder="e.g., Folake" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 focus:outline-none focus:border-[#10379B]">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1.5">Last Name</label>
                    <input type="text" placeholder="e.g., Adeola" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 focus:outline-none focus:border-[#10379B]">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1.5">Official Board Email</label>
                    <input type="email" placeholder="f.adeola@courierplus-board.com" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 focus:outline-none focus:border-[#10379B]">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1.5">Mobile Phone (OTP)</label>
                    <input type="text" placeholder="+234 803 000 0000" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 focus:outline-none focus:border-[#10379B]">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1.5">Appointment Date</label>
                    <input type="date" value="2027-01-10" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 focus:outline-none focus:border-[#10379B]">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1.5">Honorific / Title</label>
                    <select class="w-full rounded-lg border border-slate-200 px-3 py-2.5 bg-white focus:outline-none focus:border-[#10379B]">
                        <option>Dr. (Mrs.)</option>
                        <option>Chief</option>
                        <option>Alhaji</option>
                        <option>Justice (Rtd.)</option>
                        <option>Engr.</option>
                        <option>Mr. / Mrs.</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Card 2: Governance & Role Details --}}
        <div class="bg-white rounded-xl border border-slate-200/90 p-6">
            <div class="border-l-2 border-[#10379B] pl-3 mb-5">
                <h3 class="text-sm font-bold text-slate-900">Governance &amp; Role Details</h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-medium text-slate-700 mb-1.5">System Appraisal Role</label>
                    <select class="w-full rounded-lg border border-slate-200 px-3 py-2.5 bg-white focus:outline-none focus:border-[#10379B]">
                        <option>Director (Board Member)</option>
                        <option>Committee Chairman</option>
                        <option>Board Chairman</option>
                        <option>Company Secretary (Coordinator)</option>
                    </select>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1.5">NCCG Classification</label>
                    <select class="w-full rounded-lg border border-slate-200 px-3 py-2.5 bg-white focus:outline-none focus:border-[#10379B]">
                        <option>Independent Non-Executive Director (INED)</option>
                        <option>Non-Executive Director (NED)</option>
                        <option>Senior Independent Director (SID)</option>
                        <option>Executive Director / MD</option>
                        <option>Company Secretary &amp; Legal Adviser</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-medium text-slate-700 mb-1.5">Standing Committee Memberships (Multi-Select)</label>
                    <div class="flex flex-wrap gap-2 p-2.5 rounded-lg border border-slate-200 bg-[#F8FAFC]">
                        @foreach(['Audit & Risk', 'Governance & HR', 'Finance & Strategy', 'Tech & Ops'] as $comm)
                            <button type="button" @click="toggleComm('{{ $comm }}')"
                                    :class="selectedCommittees.includes('{{ $comm }}') ? 'bg-[#10379B] text-white' : 'bg-white text-slate-600 border border-slate-200'"
                                    class="px-2.5 py-1 rounded-md text-[11px] font-semibold transition">
                                {{ $comm }}
                            </button>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1.5">Chairing Committee (Optional)</label>
                    <select class="w-full rounded-lg border border-slate-200 px-3 py-2.5 bg-white">
                        <option>None (Committee Member Only)</option>
                        <option>Audit &amp; Risk Committee</option>
                        <option>Governance &amp; HR Committee</option>
                        <option>Finance &amp; Strategy Committee</option>
                        <option>Tech &amp; Ops Committee</option>
                    </select>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1.5">Tenure Status</label>
                    <select class="w-full rounded-lg border border-slate-200 px-3 py-2.5 bg-white">
                        <option>Active on Board</option>
                        <option>Onboarding / Draft</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Card 3: Governance Credentials --}}
        <div class="bg-white rounded-xl border border-slate-200/90 p-6">
            <div class="border-l-2 border-[#10379B] pl-3 mb-5">
                <h3 class="text-sm font-bold text-slate-900">Secretariat &amp; Access Details</h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-medium text-slate-700 mb-1.5">Director Registry ID</label>
                    <input type="text" value="BRD-2027-010" class="w-full rounded-lg border border-slate-200 px-3 py-2.5">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1.5">Preferred Sign-In Method</label>
                    <select class="w-full rounded-lg border border-slate-200 px-3 py-2.5 bg-white">
                        <option>Passwordless Magic-Link + OTP</option>
                        <option>Email &amp; Password</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-medium text-slate-700 mb-1.5">Primary Board Expertise / Skills Matrix Tag</label>
                    <input type="text" placeholder="e.g., Audit, Corporate Finance, Logistics, Legal, Cybersecurity" class="w-full rounded-lg border border-slate-200 px-3 py-2.5">
                </div>
            </div>
        </div>

        {{-- Card 4: Governance Document Upload (Matching Circooles Dashed Upload Boxes) --}}
        <div class="bg-white rounded-xl border border-slate-200/90 p-6">
            <div class="border-l-2 border-[#10379B] pl-3 mb-5">
                <h3 class="text-sm font-bold text-slate-900">Governance Document Upload</h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                @foreach(['Board Appointment Letter', 'Director Profile / CV', 'Conflict of Interest Form', 'Confidentiality NDA'] as $docLabel)
                    <div>
                        <label class="block font-medium text-slate-700 mb-1.5">{{ $docLabel }}</label>
                        <button type="button" @click="notify('File picker opened for {{ $docLabel }} (UI Demo)')"
                                class="w-full py-3 px-4 rounded-lg border border-dashed border-slate-300 bg-[#F8FAFC] hover:border-[#10379B] hover:bg-blue-50/40 text-slate-500 font-medium transition">
                            Upload File
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Bottom Action Bar (Matching Circooles "Create a Trackplus Account | Cancel | Create") --}}
    <div class="bg-white rounded-xl border border-slate-200/90 px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <label class="inline-flex items-center gap-2.5 text-xs font-medium text-slate-700 cursor-pointer">
            <input type="checkbox" checked class="rounded text-[#10379B]">
            <span>Send passwordless Magic-Link evaluation invitation immediately</span>
        </label>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('account.members.index') }}"
               class="px-5 py-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">
                Cancel
            </a>
            <button type="button" @click="notify('New Board Member onboarded and assigned to selected committees!')"
                    class="px-6 py-2.5 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">
                Create Member
            </button>
        </div>
    </div>
</div>
