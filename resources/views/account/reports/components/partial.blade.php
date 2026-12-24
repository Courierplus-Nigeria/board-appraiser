<div x-data="{ tab: 'board' }">
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-2.5 mb-6">
        @foreach([
            ['id' => 'board', 'num' => '01', 'title' => 'Board Effectiveness'],
            ['id' => 'committees', 'num' => '02', 'title' => 'Committee Reports'],
            ['id' => 'chairman', 'num' => '03', 'title' => 'Chairman Review'],
            ['id' => 'directors', 'num' => '04', 'title' => 'Director Dossiers'],
            ['id' => 'action_plan', 'num' => '05', 'title' => 'Action Plan'],
            ['id' => 'training', 'num' => '06', 'title' => 'Training Matrix'],
        ] as $t)
            <button type="button" @click="tab = '{{ $t['id'] }}'"
                    :class="tab === '{{ $t['id'] }}' ? 'bg-[#10379B] text-white border-[#10379B]' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
                    class="p-3 rounded-xl border text-left transition">
                <div class="text-[10px] font-semibold opacity-75">Deliverable {{ $t['num'] }}</div>
                <div class="text-xs font-bold mt-0.5">{{ $t['title'] }}</div>
            </button>
        @endforeach
    </div>

    {{-- Tab 1: Board Effectiveness --}}
    <div x-show="tab === 'board'" class="bg-white rounded-xl border border-slate-200/90 p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-sm font-bold text-slate-900">1. Comprehensive Board Effectiveness Report</h3>
                <p class="text-xs text-slate-500">Aggregated across all 9 Directors (18 Rating Questions + 4 Reflections).</p>
            </div>
            <span class="px-3 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-bold">Overall: 4.38 / 5.00</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($reportsData['board_pillars'] as $p)
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200/80">
                    <div class="flex justify-between text-xs font-bold text-slate-900">
                        <span>{{ $p['name'] }}</span>
                        <span class="text-[#10379B]">{{ number_format($p['score'], 2) }}</span>
                    </div>
                    <div class="w-full h-1.5 rounded-full bg-slate-200 mt-2 overflow-hidden">
                        <div class="h-1.5 rounded-full bg-[#10379B]" style="width: {{ ($p['score']/5)*100 }}%"></div>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-2 leading-relaxed">{{ $p['summary'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Tab 2: Committee Reports --}}
    <div x-show="tab === 'committees'" x-cloak class="bg-white rounded-xl border border-slate-200/90 p-6">
        <h3 class="text-sm font-bold text-slate-900 mb-4">2. Standing Committee Effectiveness Reports</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($reportsData['committees'] as $c)
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200/80">
                    <div class="flex justify-between items-start gap-2">
                        <div>
                            <div class="text-xs font-bold text-slate-900">{{ $c['name'] }}</div>
                            <div class="text-[11px] text-slate-500">Chair: {{ $c['chair'] }} &bull; {{ $c['meetings'] }} Meetings</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-[#10379B] text-xs font-bold">{{ number_format($c['score'], 2) }}/5</span>
                    </div>
                    <p class="text-xs text-slate-600 mt-2.5">{{ $c['finding'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Tab 3: Anonymized Chairman Assessment --}}
    <div x-show="tab === 'chairman'" x-cloak class="bg-white rounded-xl border border-slate-200/90 p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="text-sm font-bold text-slate-900">3. Chairman Effectiveness Assessment</h3>
                    @include('layouts.component.status-badge', ['status' => 'anonymized', 'label' => 'Strictly Anonymized (8 Peers)'])
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Peer identities stripped; reviewed by Governance &amp; HR Chair and Company Secretary.</p>
            </div>
            <span class="px-3 py-1 rounded-lg bg-purple-50 text-purple-700 text-xs font-bold">Mean: 4.62 / 5.00</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($reportsData['chairman_items'] as $item)
                <div class="p-3 rounded-lg border border-slate-200/80 flex items-center justify-between gap-3 text-xs">
                    <span class="font-medium text-slate-700">{{ $item['prompt'] }}</span>
                    <span class="px-2 py-0.5 rounded bg-blue-50 text-[#10379B] font-bold shrink-0">{{ number_format($item['avg'], 2) }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Tab 4: Individual Director Feedback Dossiers --}}
    <div x-show="tab === 'directors'" x-cloak class="bg-white rounded-xl border border-slate-200/90 p-6">
        <h3 class="text-sm font-bold text-slate-900 mb-4">4. Individual Director Feedback Dossiers</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($reportsData['director_dossiers'] as $doc)
                <div class="p-4 rounded-xl border border-slate-200/80 flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex justify-between text-xs font-bold text-slate-900">
                            <span>{{ $doc['name'] }}</span>
                            <span class="text-emerald-700">{{ number_format($doc['mean'], 2) }}/5</span>
                        </div>
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $doc['role'] }}</div>
                    </div>
                    <div class="flex justify-between items-center pt-2.5 border-t border-slate-100">
                        <a href="{{ route('account.matrix.director', ['director' => $doc['slug']]) }}" class="text-xs font-semibold text-[#10379B] hover:underline">Open Scorecard &rarr;</a>
                        <button type="button" @click="notify('Downloading PDF for {{ $doc['name'] }}')" class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-[11px] font-semibold">PDF</button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Tab 5: Board Improvement Action Plan --}}
    <div x-show="tab === 'action_plan'" x-cloak class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">5. 2027 Board Improvement Action Plan</h3>
            <button type="button" @click="notify('Add Action Item triggered')" class="px-3 py-1.5 rounded-lg bg-[#10379B] text-white text-xs font-semibold">+ Add Action</button>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                <thead class="bg-[#F8FAFC] text-[11px] font-semibold text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Priority Finding</th>
                        <th class="px-4 py-3">Remediation Action</th>
                        <th class="px-4 py-3">Owner</th>
                        <th class="px-4 py-3">Target</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($reportsData['action_plan'] as $act)
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $act['finding'] }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $act['action'] }}</td>
                            <td class="px-4 py-3.5 text-slate-700 font-medium">{{ $act['owner'] }}</td>
                            <td class="px-4 py-3.5 text-slate-500">{{ $act['timeline'] }}</td>
                            <td class="px-5 py-3.5">@include('layouts.component.status-badge', ['status' => $act['status'], 'label' => $act['status_label']])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tab 6: Training Recommendations --}}
    <div x-show="tab === 'training'" x-cloak class="bg-white rounded-xl border border-slate-200/90 p-6">
        <h3 class="text-sm font-bold text-slate-900 mb-4">6. Board Training &amp; Development Recommendations</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($reportsData['trainings'] as $tr)
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200/80">
                    <span class="px-2 py-0.5 rounded bg-blue-50 text-[#10379B] text-[11px] font-semibold">{{ $tr['quarter'] }}</span>
                    <div class="text-xs font-bold text-slate-900 mt-2">{{ $tr['program'] }}</div>
                    <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed">{{ $tr['rationale'] }}</p>
                    <div class="mt-3 pt-2.5 border-t border-slate-200/70 text-[11px] font-medium text-slate-600">{{ $tr['audience'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
