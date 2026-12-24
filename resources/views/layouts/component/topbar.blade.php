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

    {{-- Right Controls: Notification Bell + Demo Role Preview Switcher --}}
    <div class="flex items-center gap-3">
        <button type="button" @click="notify('2 Directors pending Stage 1 submission before Jan 30 deadline')"
                class="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition" title="Notifications">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            <span class="w-2 h-2 rounded-full bg-rose-500 absolute top-1.5 right-1.5 ring-2 ring-white"></span>
        </button>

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
