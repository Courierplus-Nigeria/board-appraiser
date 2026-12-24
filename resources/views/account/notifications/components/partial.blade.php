<div x-data="{
        items: @js($initialNotifications),
        filter: 'all',
        unreadCount() { return this.items.filter(i => i.unread).length; },
        markAllRead() {
            this.items.forEach(i => i.unread = false);
            this.notify('All notifications marked as read');
        },
        toggleRead(idx) {
            this.items[idx].unread = !this.items[idx].unread;
        },
        dismiss(idx) {
            this.items.splice(idx, 1);
            this.notify('Notification dismissed');
        }
    }">

    @component('layouts.component.page-header', [
        'title' => 'Notifications Center',
        'subtitle' => 'Track evaluation stage handoffs, perception gap alerts, submission deadlines, and governance reminders.',
    ])
        @slot('actions')
            <button type="button" @click="markAllRead()"
                    class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">
                Mark All as Read
            </button>
        @endslot
    @endcomponent

    {{-- Filter Pills --}}
    <div class="flex flex-wrap items-center gap-2 mb-5">
        @foreach([
            'all' => 'All Notifications',
            'unread' => 'Unread Only',
            'Appraisal' => 'Appraisal Stages',
            'Alert' => 'Gap Alerts',
            'Deadline' => 'Deadlines & Reminders',
            'Governance' => 'Governance & Security',
        ] as $key => $label)
            <button type="button" @click="filter = '{{ $key }}'"
                    :class="filter === '{{ $key }}' ? 'bg-[#10379B] text-white border-[#10379B]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                    class="px-3.5 py-1.5 rounded-lg border text-xs font-semibold transition">
                {{ $label }}
            </button>
        @endforeach
    </div>

    {{-- Notifications List Card --}}
    <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <h3 class="text-sm font-bold text-slate-900">Activity &amp; Alerts</h3>
                <span class="px-2 py-0.5 rounded-md bg-blue-50 text-[#10379B] text-xs font-semibold" x-text="unreadCount() + ' unread'"></span>
            </div>
        </div>

        <div class="divide-y divide-slate-100">
            <template x-for="(item, idx) in items" :key="item.id">
                <div x-show="filter === 'all' || (filter === 'unread' ? item.unread : item.category === filter)"
                     :class="item.unread ? 'bg-blue-50/30' : 'bg-white'"
                     class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                    <div class="flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 text-xs font-bold"
                             :class="{
                                 'bg-blue-100 text-[#10379B]': item.tone === 'blue',
                                 'bg-purple-100 text-purple-700': item.tone === 'purple',
                                 'bg-rose-100 text-rose-600': item.tone === 'rose',
                                 'bg-emerald-100 text-emerald-700': item.tone === 'emerald',
                             }"
                             x-text="item.category[0]"></div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-bold text-slate-900" x-text="item.title"></span>
                                <span x-show="item.unread" class="w-2 h-2 rounded-full bg-[#10379B]"></span>
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-semibold" x-text="item.category"></span>
                            </div>
                            <p class="text-xs text-slate-600 mt-1 leading-relaxed" x-text="item.body"></p>
                            <div class="text-[11px] text-slate-400 mt-1" x-text="item.time"></div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0 self-end sm:self-center">
                        <a :href="item.url" class="px-3 py-1.5 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">
                            Open &rarr;
                        </a>
                        <button type="button" @click="toggleRead(idx)"
                                class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-medium"
                                x-text="item.unread ? 'Mark Read' : 'Unread'"></button>
                        <button type="button" @click="dismiss(idx)"
                                class="px-2 py-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 text-xs font-bold" title="Dismiss">&times;</button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
