<div x-data="{
        notifOpen: false,
        notifTab: 'all',
        notifications: [
            {
                id: 1,
                category: 'Appraisal',
                title: 'Stage 1 Submitted: Mrs. Bisi Okafor',
                body: 'Self-Assessment completed and routed to Governance & HR Committee Chairman for Stage 2 rating.',
                time: '12 mins ago',
                unread: true,
                tone: 'blue',
                url: '{{ route('account.committee-reviews.evaluate', ['director' => 'bisi-okafor']) }}'
            },
            {
                id: 2,
                category: 'Appraisal',
                title: 'Ready for Stage 3 Sign-Off: Dr. A. Adeyemi',
                body: 'Audit & Risk Committee Chairs finalized Stage 2 reviews. Ready for Board Chairman final appraisal.',
                time: '1 hour ago',
                unread: true,
                tone: 'purple',
                url: '{{ route('account.board-chairman.evaluate', ['director' => 'adebayo-adeyemi']) }}'
            },
            {
                id: 3,
                category: 'Alert',
                title: 'Perception Gap (-1.40 pts) Flagged',
                body: 'Significant variance detected between Self-Rating (4.80) and Chair Rating (3.40) for Mrs. B. Okafor.',
                time: '3 hours ago',
                unread: true,
                tone: 'rose',
                url: '{{ route('account.matrix.director', ['director' => 'bisi-okafor']) }}'
            },
            {
                id: 4,
                category: 'Deadline',
                title: 'Stage 1 Submission Reminder (2 Pending)',
                body: '2 Board Directors still have draft questionnaires ahead of the Jan 12 Stage 1 deadline.',
                time: 'Yesterday',
                unread: false,
                tone: 'emerald',
                url: '{{ route('account.cycles.index') }}'
            }
        ],
        unreadCount() {
            return this.notifications.filter(n => n.unread).length;
        },
        markAllRead() {
            this.notifications.forEach(n => n.unread = false);
            this.notify('All notifications marked as read');
        },
        openNotification(item) {
            item.unread = false;
            this.notifOpen = false;
            window.location.href = item.url;
        }
    }" class="relative">

    {{-- Notification Bell Trigger --}}
    <button type="button" @click="notifOpen = !notifOpen"
            class="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition"
            title="Notifications">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        <span x-show="unreadCount() > 0" x-cloak
              class="min-w-[16px] h-4 px-1 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center absolute -top-0.5 -right-0.5 ring-2 ring-white"
              x-text="unreadCount()"></span>
    </button>

    {{-- Dropdown Panel --}}
    <div x-show="notifOpen" x-cloak @click.outside="notifOpen = false"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="absolute right-0 mt-2 w-[340px] sm:w-[380px] bg-white rounded-2xl border border-slate-200 shadow-xl z-50 overflow-hidden">

        {{-- Popover Header --}}
        <div class="px-4 py-3.5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <h4 class="text-xs font-bold text-slate-900">Notifications</h4>
                <span x-show="unreadCount() > 0" class="px-2 py-0.5 rounded-full bg-blue-50 text-[#10379B] text-[10px] font-bold" x-text="unreadCount() + ' new'"></span>
            </div>
            <button type="button" x-show="unreadCount() > 0" @click="markAllRead()"
                    class="text-[11px] font-semibold text-[#10379B] hover:underline">
                Mark all read
            </button>
        </div>

        {{-- Filter Tabs --}}
        <div class="px-4 py-2 bg-[#F8FAFC] border-b border-slate-100 flex items-center gap-2 text-[11px]">
            <button type="button" @click="notifTab = 'all'"
                    :class="notifTab === 'all' ? 'bg-white text-slate-900 shadow-2xs font-semibold' : 'text-slate-500 hover:text-slate-800'"
                    class="px-2.5 py-1 rounded-md transition">
                All
            </button>
            <button type="button" @click="notifTab = 'unread'"
                    :class="notifTab === 'unread' ? 'bg-white text-slate-900 shadow-2xs font-semibold' : 'text-slate-500 hover:text-slate-800'"
                    class="px-2.5 py-1 rounded-md transition">
                Unread (<span x-text="unreadCount()"></span>)
            </button>
        </div>

        {{-- Notification Items List --}}
        <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
            <template x-for="item in notifications" :key="item.id">
                <button type="button"
                        x-show="notifTab === 'all' || item.unread"
                        @click="openNotification(item)"
                        :class="item.unread ? 'bg-blue-50/30 hover:bg-blue-50/60' : 'bg-white hover:bg-slate-50'"
                        class="w-full text-left px-4 py-3.5 flex items-start gap-3 transition">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 mt-0.5 text-xs font-bold"
                         :class="{
                             'bg-blue-100 text-[#10379B]': item.tone === 'blue',
                             'bg-purple-100 text-purple-700': item.tone === 'purple',
                             'bg-rose-100 text-rose-600': item.tone === 'rose',
                             'bg-emerald-100 text-emerald-700': item.tone === 'emerald',
                         }">
                        <span x-text="item.category[0]"></span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-xs font-semibold text-slate-900 leading-snug" x-text="item.title"></span>
                            <span x-show="item.unread" class="w-2 h-2 rounded-full bg-[#10379B] shrink-0 mt-1"></span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-2 leading-relaxed" x-text="item.body"></p>
                        <div class="text-[10px] font-medium text-slate-400 mt-1" x-text="item.time"></div>
                    </div>
                </button>
            </template>

            <div x-show="notifTab === 'unread' && unreadCount() === 0" class="px-4 py-8 text-center text-xs text-slate-400">
                You're all caught up — no unread notifications.
            </div>
        </div>

        {{-- Footer Link to Full Notifications Center --}}
        <div class="px-4 py-3 bg-[#F8FAFC] border-t border-slate-100 text-center">
            <a href="{{ route('account.notifications.index') }}"
               class="text-xs font-semibold text-[#10379B] hover:underline">
                View All Notifications &rarr;
            </a>
        </div>
    </div>
</div>
