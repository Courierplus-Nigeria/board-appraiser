<div x-data="{ filterGap: 'all', search: '' }">
    {{-- Confidentiality Rule #3: Restricted Personal View when previewing as Individual Director --}}
    <div x-show="activeRole === 'director' && directorReportScope === 'personal_only'" x-cloak class="space-y-5">
        <div class="bg-blue-50/70 border border-blue-200 rounded-xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="px-2.5 py-0.5 rounded-full bg-white text-[#10379B] text-[11px] font-semibold border border-blue-200">
                    Confidentiality Safeguard Active
                </span>
                <h3 class="text-sm font-bold text-slate-900 mt-2">Peer Matrix Restricted — Viewing Your Personal Scorecard Only</h3>
                <p class="text-xs text-slate-600 mt-1 max-w-2xl leading-relaxed">
                    Under Governance Policy 3, Individual Board Members see only their personal Self vs. Committee Chair vs. Board Chair comparison. Full Board-wide visibility is restricted to the Board Chairman, Governance &amp; HR Chair, and Company Secretary.
                </p>
            </div>
            <button type="button" @click="setRole('board_chair')"
                    class="px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold shrink-0">
                Preview as Board Chairman &rarr;
            </button>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/90 p-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                <div>
                    <h4 class="text-sm font-bold text-slate-900">{{ $personalDirector['name'] }}</h4>
                    <p class="text-xs text-slate-500">{{ $personalDirector['role'] }} &bull; {{ implode(', ', $personalDirector['committees']) }}</p>
                </div>
                <a href="{{ route('account.matrix.director', ['director' => $personalDirector['slug']]) }}"
                   class="px-3.5 py-2 rounded-lg bg-[#10379B] text-white text-xs font-semibold self-start">
                    10-Competency Drill-Down &rarr;
                </a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4">
                <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-slate-100">
                    <div class="text-[11px] text-slate-500">Stage 1: Self</div>
                    <div class="text-xl font-bold text-[#10379B] mt-1">{{ number_format($personalDirector['self_avg'], 2) }}</div>
                </div>
                <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-slate-100">
                    <div class="text-[11px] text-slate-500">Stage 2: Committee Chair</div>
                    <div class="text-xl font-bold text-purple-700 mt-1">{{ number_format($personalDirector['committee_avg'], 2) }}</div>
                </div>
                <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-slate-100">
                    <div class="text-[11px] text-slate-500">Stage 3: Board Chair</div>
                    <div class="text-xl font-bold text-emerald-700 mt-1">{{ number_format($personalDirector['board_chair_avg'], 2) }}</div>
                </div>
                <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-slate-100">
                    <div class="text-[11px] text-slate-500">Gap (Chair vs Self)</div>
                    <div class="text-xl font-bold text-slate-900 mt-1">{{ $personalDirector['variance_formatted'] }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Full Board Matrix --}}
    <div x-show="activeRole !== 'director' || directorReportScope === 'full_board'">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
            @include('layouts.component.stat-card', ['label' => 'Self-Assessment Mean', 'value' => '4.51 / 5.0', 'delta' => 'Stage 1 across Directors', 'tone' => 'purple'])
            @include('layouts.component.stat-card', ['label' => 'Committee Chair Mean', 'value' => '4.28 / 5.0', 'delta' => 'Multi-committee weighted avg', 'tone' => 'blue'])
            @include('layouts.component.stat-card', ['label' => 'Board Chairman Mean', 'value' => '4.24 / 5.0', 'delta' => 'Final Stage 3 average', 'tone' => 'emerald'])
            @include('layouts.component.stat-card', ['label' => 'Perception Gaps', 'value' => '2 Flagged', 'delta' => 'Variance ≥ ±0.80 pts', 'deltaTone' => 'rose', 'tone' => 'rose'])
        </div>

        {{-- Table Toolbar (Circooles Style) --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div class="relative w-full sm:w-72">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" x-model="search" placeholder="Search director..."
                       class="w-full bg-white rounded-lg border border-slate-200 pl-9 pr-3 py-2 text-xs focus:outline-none focus:border-[#10379B]">
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="filterGap = 'all'"
                        :class="filterGap === 'all' ? 'bg-[#10379B] text-white border-[#10379B]' : 'bg-white text-slate-600 border-slate-200'"
                        class="px-3 py-1.5 rounded-lg border text-xs font-semibold">All Directors</button>
                <button type="button" @click="filterGap = 'gap'"
                        :class="filterGap === 'gap' ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-slate-600 border-slate-200'"
                        class="px-3 py-1.5 rounded-lg border text-xs font-semibold">Gaps Flagged</button>
                <button type="button" @click="filterGap = 'aligned'"
                        :class="filterGap === 'aligned' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-600 border-slate-200'"
                        class="px-3 py-1.5 rounded-lg border text-xs font-semibold">Aligned</button>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-2">
                <h3 class="text-sm font-bold text-slate-900">All Board Members</h3>
                <span class="px-2 py-0.5 rounded-md bg-blue-50 text-[#10379B] text-xs font-semibold">{{ count($matrixRows) }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                    <thead class="bg-[#F8FAFC] text-[11px] font-semibold text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Director Name</th>
                            <th class="px-4 py-3">Self Rating</th>
                            <th class="px-4 py-3">Committee Chair(s)</th>
                            <th class="px-4 py-3">Board Chair</th>
                            <th class="px-4 py-3">Overall Avg</th>
                            <th class="px-4 py-3">Gap (Chair vs Self)</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($matrixRows as $row)
                            <tr x-show="(filterGap === 'all' || filterGap === '{{ $row['alignment_filter'] }}') && (!search || '{{ strtolower($row['name']) }}'.includes(search.toLowerCase()))"
                                class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-blue-50 text-[#10379B] font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ $row['initials'] }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-slate-900">{{ $row['name'] }}</div>
                                            <div class="text-[11px] text-slate-500">{{ $row['role'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 font-semibold text-[#10379B]">
                                    {{ $row['is_board_chair'] ? 'Peer Eval' : number_format($row['self_avg'], 2) . ' / 5.0' }}
                                </td>
                                <td class="px-4 py-3.5">
                                    @if($row['is_board_chair'])
                                        <span class="text-purple-700 font-medium">8/8 Peer Directors</span>
                                    @elseif($row['is_chair_bypass'])
                                        <span class="text-slate-400">Bypassed (Chair)</span>
                                    @else
                                        <div class="space-y-1">
                                            <div x-show="multiCommitteeMode !== 'average_only'" class="flex flex-wrap gap-1">
                                                @foreach($row['committee_scores'] as $cs)
                                                    <span class="px-2 py-0.5 rounded bg-purple-50 text-purple-700 font-semibold text-[11px]">
                                                        {{ $cs['short'] }}: {{ number_format($cs['score'], 2) }}
                                                    </span>
                                                @endforeach
                                            </div>
                                            @if(count($row['committee_scores']) > 1)
                                                <div class="text-[11px] font-semibold text-slate-600">Avg: {{ number_format($row['committee_avg'], 2) }}</div>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 font-semibold text-emerald-700">
                                    {{ $row['is_board_chair'] ? number_format($row['peer_chair_score'], 2) . ' (Peer)' : number_format($row['board_chair_avg'], 2) . ' / 5.0' }}
                                </td>
                                <td class="px-4 py-3.5 font-bold text-slate-900">{{ number_format($row['overall_mean'], 2) }}</td>
                                <td class="px-4 py-3.5 font-bold {{ $row['gap_tone'] === 'rose' ? 'text-rose-600' : 'text-emerald-600' }}">
                                    {{ $row['variance_formatted'] }}
                                </td>
                                <td class="px-4 py-3.5">
                                    @include('layouts.component.status-badge', ['status' => $row['status_key'], 'label' => $row['status_label']])
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('account.matrix.director', ['director' => $row['slug']]) }}"
                                       class="text-[#10379B] font-semibold hover:underline">
                                        Drill-Down &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
