<header class="sticky top-0 z-30 h-16 bg-white border-b border-slate-200/90 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
    {{-- Left Mobile Menu Button --}}
    <div class="flex items-center gap-3">
        <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100" title="Open Menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    {{-- Center Search Input (Matching Circooles Topbar) --}}
    <div class="flex-1 max-w-md hidden sm:block">
        <div class="relative">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" x-model="globalSearch" placeholder="Search here..."
                   class="w-full bg-slate-100/90 hover:bg-slate-100 focus:bg-white rounded-lg pl-10 pr-4 py-2 text-xs text-slate-700 placeholder:text-slate-400 border border-transparent focus:border-slate-300 focus:outline-none transition">
        </div>
    </div>

    {{-- Right Controls: Notification Bell Popover + Demo Role Preview Switcher --}}
    <div class="flex items-center gap-3">
        @include('layouts.component.notifications-dropdown')

        {{-- UI Demo Role Switcher (Filters Sidebar Navigation & Matrix Confidentiality Live) --}}
        <div class="flex items-center gap-2 pl-2 border-l border-slate-200" title="UI Prototype: switch roles to preview role-based menus and permissions">
            <div class="w-8 h-8 rounded-full bg-[#10379B] text-white font-bold text-xs flex items-center justify-center shrink-0"
                 x-text="activeRole === 'cosec' ? 'YA' : (activeRole === 'board_chair' ? 'AO' : (activeRole === 'committee_chair' ? 'MD' : 'AA'))">
            </div>
            <select x-model="activeRole" @change="setRole($event.target.value)"
                    class="bg-transparent text-slate-800 text-xs font-semibold pr-1 py-1 focus:outline-none cursor-pointer">
                <option value="cosec">Company Secretary</option>
                <option value="board_chair">Board Chairman</option>
                <option value="committee_chair">Committee Chairman</option>
                <option value="director">Board Member</option>
            </select>
        </div>
    </div>
</header>
