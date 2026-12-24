@php
    $inAppraisals = request()->routeIs('account.assessments.*', 'account.committee-reviews.*', 'account.board-chairman.*');
    $inInsights = request()->routeIs('account.matrix.*', 'account.scorecard.*', 'account.reports.*');
    $inAdmin = request()->routeIs('account.cycles.*', 'account.questionnaires.*', 'account.committees.*', 'account.members.*', 'account.audit.*');
@endphp

<aside :class="[sidebarOpen ? 'translate-x-0' : '-translate-x-full', isMini ? 'lg:w-[72px]' : 'lg:w-64']"
       x-data="{
           openAppraisals: {{ $inAppraisals || (!$inInsights && !$inAdmin) ? 'true' : 'false' }},
           openInsights: {{ $inInsights ? 'true' : 'false' }},
           openAdmin: {{ $inAdmin ? 'true' : 'false' }},
       }"
       class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200/90 flex flex-col transition-all duration-200 ease-in-out lg:translate-x-0">

    {{-- Top Brand Row + Working Desktop/Mobile Collapse Button --}}
    <div class="h-16 px-4 flex items-center justify-between border-b border-slate-100">
        <a href="{{ route('account.dashboard') }}" class="flex items-center gap-2.5 overflow-hidden" x-show="!isMini">
            <div class="relative w-8 h-8 flex items-center justify-center shrink-0">
                <span class="w-5 h-5 rounded-full bg-[#10379B] absolute left-0 top-0.5"></span>
                <span class="w-5 h-5 rounded-full bg-blue-400/90 absolute right-0 bottom-0.5"></span>
            </div>
            <span class="text-lg font-extrabold text-slate-900 tracking-tight whitespace-nowrap">BoardEval</span>
        </a>

        <button type="button"
                @click="isDesktop ? toggleSidebarCollapse() : (sidebarOpen = false)"
                :class="isMini ? 'mx-auto' : ''"
                class="p-1.5 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition"
                :title="isDesktop ? (isMini ? 'Expand Sidebar' : 'Collapse Sidebar') : 'Close Menu'">
            <svg x-show="isDesktop" class="w-4 h-4 transition-transform" :class="isMini ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h10M4 18h16"/>
            </svg>
            <svg x-show="!isDesktop" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Main Navigation (Role-Aware!) --}}
    <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-5">
        <div>
            <div x-show="!isMini" class="px-2.5 mb-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                MAIN MENU
            </div>

            <div class="space-y-1">
                {{-- Dashboard (All Roles) --}}
                <a href="{{ route('account.dashboard') }}" title="Dashboard"
                   :class="isMini ? 'justify-center px-2' : 'px-3'"
                   class="flex items-center gap-3 py-2.5 rounded-lg text-[13px] transition {{ request()->routeIs('account.dashboard') ? 'bg-blue-50 text-[#10379B] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/></svg>
                    <span x-show="!isMini" class="truncate">Dashboard</span>
                </a>

                {{-- Accordion Group 1: Appraisals --}}
                <div>
                    <button type="button"
                            @click="isMini ? (sidebarCollapsed = false, openAppraisals = true) : (openAppraisals = !openAppraisals)"
                            title="Appraisals"
                            :class="isMini ? 'justify-center px-2' : 'justify-between px-3'"
                            class="w-full flex items-center py-2.5 rounded-lg text-[13px] transition {{ $inAppraisals ? 'bg-blue-50 text-[#10379B] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            <span x-show="!isMini" class="truncate">Appraisals</span>
                        </span>
                        <svg x-show="!isMini" class="w-3.5 h-3.5 transition-transform" :class="openAppraisals ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openAppraisals && !isMini" class="mt-1 pl-9 pr-2 space-y-0.5">
                        <a href="{{ route('account.assessments.index') }}"
                           class="block py-2 text-[13px] transition {{ request()->routeIs('account.assessments.*') ? 'text-[#10379B] font-semibold' : 'text-slate-500 hover:text-slate-900' }}">
                            My Evaluations (Stage 1)
                        </a>
                        <a x-show="['cosec', 'committee_chair', 'board_chair'].includes(activeRole)"
                           href="{{ route('account.committee-reviews.index') }}"
                           class="block py-2 text-[13px] transition {{ request()->routeIs('account.committee-reviews.*') ? 'text-[#10379B] font-semibold' : 'text-slate-500 hover:text-slate-900' }}">
                            Committee Queue (Stage 2)
                        </a>
                        <a x-show="['cosec', 'board_chair'].includes(activeRole)"
                           href="{{ route('account.board-chairman.index') }}"
                           class="block py-2 text-[13px] transition {{ request()->routeIs('account.board-chairman.*') ? 'text-[#10379B] font-semibold' : 'text-slate-500 hover:text-slate-900' }}">
                            Board Chair Review (Stage 3)
                        </a>
                    </div>
                </div>

                {{-- Accordion Group 2: Insights & Reports --}}
                <div>
                    <button type="button"
                            @click="isMini ? (sidebarCollapsed = false, openInsights = true) : (openInsights = !openInsights)"
                            title="Insights & Reports"
                            :class="isMini ? 'justify-center px-2' : 'justify-between px-3'"
                            class="w-full flex items-center py-2.5 rounded-lg text-[13px] transition {{ $inInsights ? 'bg-blue-50 text-[#10379B] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            <span x-show="!isMini" class="truncate">Insights &amp; Reports</span>
                        </span>
                        <svg x-show="!isMini" class="w-3.5 h-3.5 transition-transform" :class="openInsights ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openInsights && !isMini" class="mt-1 pl-9 pr-2 space-y-0.5">
                        <a x-show="['cosec', 'board_chair', 'committee_chair'].includes(activeRole)"
                           href="{{ route('account.matrix.index') }}"
                           class="block py-2 text-[13px] transition {{ request()->routeIs('account.matrix.*') ? 'text-[#10379B] font-semibold' : 'text-slate-500 hover:text-slate-900' }}">
                            At-a-Glance Board Matrix
                        </a>
                        <a href="{{ route('account.scorecard.index') }}"
                           class="block py-2 text-[13px] transition {{ request()->routeIs('account.scorecard.*') ? 'text-[#10379B] font-semibold' : 'text-slate-500 hover:text-slate-900' }}">
                            My Personal Scorecard
                        </a>
                        <a x-show="['cosec', 'board_chair', 'committee_chair'].includes(activeRole)"
                           href="{{ route('account.reports.index') }}"
                           class="block py-2 text-[13px] transition {{ request()->routeIs('account.reports.*') ? 'text-[#10379B] font-semibold' : 'text-slate-500 hover:text-slate-900' }}">
                            6 Governance Deliverables
                        </a>
                    </div>
                </div>

                {{-- Accordion Group 3: Secretariat Admin (Company Secretary & Board Chairman) --}}
                <div x-show="['cosec', 'board_chair'].includes(activeRole)">
                    <button type="button"
                            @click="isMini ? (sidebarCollapsed = false, openAdmin = true) : (openAdmin = !openAdmin)"
                            title="Secretariat Admin"
                            :class="isMini ? 'justify-center px-2' : 'justify-between px-3'"
                            class="w-full flex items-center py-2.5 rounded-lg text-[13px] transition {{ $inAdmin ? 'bg-blue-50 text-[#10379B] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <span x-show="!isMini" class="truncate">Secretariat Admin</span>
                        </span>
                        <svg x-show="!isMini" class="w-3.5 h-3.5 transition-transform" :class="openAdmin ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openAdmin && !isMini" class="mt-1 pl-9 pr-2 space-y-0.5">
                        <a href="{{ route('account.cycles.index') }}"
                           class="block py-2 text-[13px] transition {{ request()->routeIs('account.cycles.*') ? 'text-[#10379B] font-semibold' : 'text-slate-500 hover:text-slate-900' }}">
                            Appraisal Cycles &amp; Periods
                        </a>
                        <a href="{{ route('account.questionnaires.index') }}"
                           class="block py-2 text-[13px] transition {{ request()->routeIs('account.questionnaires.*') ? 'text-[#10379B] font-semibold' : 'text-slate-500 hover:text-slate-900' }}">
                            Questionnaires &amp; Builder
                        </a>
                        <a href="{{ route('account.committees.index') }}"
                           class="block py-2 text-[13px] transition {{ request()->routeIs('account.committees.*') ? 'text-[#10379B] font-semibold' : 'text-slate-500 hover:text-slate-900' }}">
                            Standing Committees
                        </a>
                        <a href="{{ route('account.members.index') }}"
                           class="block py-2 text-[13px] transition {{ request()->routeIs('account.members.*') ? 'text-[#10379B] font-semibold' : 'text-slate-500 hover:text-slate-900' }}">
                            Board Members &amp; Roles
                        </a>
                        <a href="{{ route('account.audit.index') }}"
                           class="block py-2 text-[13px] transition {{ request()->routeIs('account.audit.*') ? 'text-[#10379B] font-semibold' : 'text-slate-500 hover:text-slate-900' }}">
                            Security &amp; Audit Log
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- OTHERS Section --}}
        <div class="pt-4 border-t border-slate-100">
            <div x-show="!isMini" class="px-2.5 mb-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                OTHERS
            </div>
            <div class="space-y-1">
                <a x-show="['cosec', 'board_chair'].includes(activeRole)"
                   href="{{ route('account.settings.index') }}" title="General Settings"
                   :class="isMini ? 'justify-center px-2' : 'px-3'"
                   class="flex items-center gap-3 py-2.5 rounded-lg text-[13px] transition {{ request()->routeIs('account.settings.*') ? 'bg-blue-50 text-[#10379B] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span x-show="!isMini" class="truncate">General Settings</span>
                </a>
                <a href="{{ route('account.profile.index') }}" title="My Profile"
                   :class="isMini ? 'justify-center px-2' : 'px-3'"
                   class="flex items-center gap-3 py-2.5 rounded-lg text-[13px] transition {{ request()->routeIs('account.profile.*') ? 'bg-blue-50 text-[#10379B] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span x-show="!isMini" class="truncate">My Profile</span>
                </a>
                <a href="{{ route('guest.login') }}" title="Logout"
                   :class="isMini ? 'justify-center px-2' : 'px-3'"
                   class="flex items-center gap-3 py-2.5 rounded-lg text-[13px] font-medium text-slate-600 hover:bg-rose-50 hover:text-rose-700 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span x-show="!isMini" class="truncate">Logout</span>
                </a>
            </div>
        </div>
    </nav>

    {{-- Bottom Active Cycle Selector Card (Hidden when collapsed to icon rail) --}}
    <div x-show="!isMini" class="p-3.5 border-t border-slate-100 space-y-2.5">
        <div class="px-1.5 flex items-center justify-between text-[10px] font-semibold uppercase tracking-wider text-slate-400">
            <span>ACTIVE CYCLE</span>
            <a x-show="['cosec', 'board_chair'].includes(activeRole)" href="{{ route('account.cycles.index') }}" class="text-[#10379B] hover:underline">Manage</a>
        </div>
        <div class="flex items-center gap-2 px-1.5 text-xs font-medium text-slate-700">
            <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0"></span>
            <select x-model="activeCycle" @change="setCycle($event.target.value)"
                    class="w-full bg-transparent text-xs font-semibold text-slate-800 focus:outline-none cursor-pointer truncate">
                <option value="2026 Annual Board Evaluation">2026 Annual Evaluation</option>
                <option value="Q1 2027 Quarterly Pulse">Q1 2027 Quarterly Pulse</option>
                <option value="Mid-Year 2026 Ad-Hoc Review">Mid-Year 2026 Ad-Hoc</option>
                <option value="2025 Annual Evaluation (Closed)">2025 Annual (Closed)</option>
            </select>
        </div>
        <div class="p-2.5 rounded-xl bg-[#F8FAFC] border border-slate-200/80 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-purple-100 text-purple-700 font-bold text-xs flex items-center justify-center">CP</div>
                <div>
                    <div class="text-xs font-bold text-slate-900 leading-tight">CourierPlus Board</div>
                    <div class="text-[10px] text-slate-500">9 Active Directors</div>
                </div>
            </div>
            <span class="text-[10px] font-bold text-emerald-600">68%</span>
        </div>
    </div>
</aside>
