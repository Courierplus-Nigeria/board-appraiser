<div x-data="{ selectedCommittee: 'all' }">
    <div class="bg-blue-50/70 border border-blue-200/80 rounded-xl p-4 mb-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-bold text-[#10379B]">Multi-Committee Parallel Routing &amp; Self-Review Bypass</div>
            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                Directors on 2+ committees are evaluated in parallel by each Committee Chairman. Committee Chairmen automatically skip Stage 2 self-review and route straight to Stage 3 (Board Chairman).
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-1.5 shrink-0">
            <button type="button" @click="selectedCommittee = 'all'"
                    :class="selectedCommittee === 'all' ? 'bg-[#10379B] text-white' : 'bg-white text-slate-700 border border-slate-200'"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                All Committees
            </button>
            @foreach($committees as $comm)
                <button type="button" @click="selectedCommittee = '{{ $comm['slug'] }}'"
                        :class="selectedCommittee === '{{ $comm['slug'] }}' ? 'bg-[#10379B] text-white' : 'bg-white text-slate-700 border border-slate-200'"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                    {{ $comm['short_name'] }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="space-y-5">
        @foreach($committees as $comm)
            <div x-show="selectedCommittee === 'all' || selectedCommittee === '{{ $comm['slug'] }}'"
                 class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold text-slate-900">{{ $comm['name'] }}</h3>
                            <span class="px-2 py-0.5 rounded-md bg-blue-50 text-[#10379B] text-[11px] font-semibold">
                                Chair: {{ $comm['chair_name'] }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $comm['mandate'] }}</p>
                    </div>
                    <span class="text-xs font-semibold text-slate-500">{{ $comm['completed_count'] }} / {{ count($comm['members']) }} Finalized</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                        <thead class="bg-[#F8FAFC] text-[11px] font-semibold text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Committee Member</th>
                                <th class="px-4 py-3">Committees</th>
                                <th class="px-4 py-3">Stage 1 (Self)</th>
                                <th class="px-4 py-3">Stage 2 Rating</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($comm['members'] as $member)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-blue-50 text-[#10379B] font-bold text-xs flex items-center justify-center shrink-0">
                                                {{ $member['initials'] }}
                                            </div>
                                            <div>
                                                <div class="font-semibold text-slate-900">{{ $member['name'] }}</div>
                                                <div class="text-[11px] text-slate-500">{{ $member['title'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($member['committees'] as $badge)
                                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[11px] font-medium">{{ $badge }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <template x-if="!blindMode">
                                            <span class="font-bold text-[#10379B]">{{ number_format($member['self_avg'], 2) }} / 5.0</span>
                                        </template>
                                        <template x-if="blindMode">
                                            <span class="text-slate-400">Hidden (Blind)</span>
                                        </template>
                                    </td>
                                    <td class="px-4 py-3.5 font-semibold text-slate-800">
                                        @if($member['is_chair_bypass'])
                                            <span class="text-slate-400">N/A</span>
                                        @elseif($member['chair_avg'])
                                            {{ number_format($member['chair_avg'], 2) }} / 5.0
                                        @else
                                            <span class="text-slate-400">Pending</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5">
                                        @include('layouts.component.status-badge', ['status' => $member['status_key'], 'label' => $member['status_label']])
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        @if($member['is_chair_bypass'])
                                            <span class="text-[11px] text-slate-400">Routed to Stage 3</span>
                                        @else
                                            <a href="{{ route('account.committee-reviews.evaluate', ['director' => $member['slug'], 'committee' => $comm['slug']]) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $member['chair_avg'] ? 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' : 'bg-[#10379B] text-white hover:bg-[#0C2B7A]' }}">
                                                {{ $member['chair_avg'] ? 'View / Edit' : 'Evaluate →' }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>
</div>
