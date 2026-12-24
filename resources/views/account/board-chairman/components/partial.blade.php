<div class="bg-purple-50/70 border border-purple-200/80 rounded-xl p-4 mb-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <div class="text-xs font-bold text-purple-800">Board Chairman Independence &amp; Upward Evaluation Rule</div>
        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
            The Board Chairman rates all peer Directors below. To prevent self-appraisal loops, the Board Chairman is evaluated separately via the <em>Strictly Anonymized Chairman Effectiveness Questionnaire</em> reviewed by the Governance &amp; HR Committee Chair.
        </p>
    </div>
    <a href="{{ route('account.reports.index') }}"
       class="px-3.5 py-2 rounded-lg bg-white border border-purple-200 text-purple-700 text-xs font-semibold hover:bg-purple-50 shrink-0">
        View Anonymized Chairman Report
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Individual Board Member Roster</h3>
            <p class="text-xs text-slate-500">Prior stage ratings automatically respect your Blind vs. Visible scoring mode.</p>
        </div>
        <button type="button" @click="setBlindMode(!blindMode)"
                class="px-3 py-1.5 rounded-lg border text-xs font-semibold self-start sm:self-auto"
                :class="blindMode ? 'bg-blue-50 text-[#10379B] border-blue-200' : 'bg-amber-50 text-amber-800 border-amber-200'">
            <span x-text="blindMode ? 'Blind Mode ON' : 'Prior Scores Visible'"></span>
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
            <thead class="bg-[#F8FAFC] text-[11px] font-semibold text-slate-500">
                <tr>
                    <th class="px-5 py-3">Board Member</th>
                    <th class="px-4 py-3">Attendance</th>
                    <th class="px-4 py-3">Stage 1: Self</th>
                    <th class="px-4 py-3">Stage 2: Committee Chair(s)</th>
                    <th class="px-4 py-3">Stage 3: Board Chair</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($directors as $d)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-50 text-[#10379B] font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ $d['initials'] }}
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-900">{{ $d['name'] }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $d['role'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-slate-600">{{ $d['attendance'] }}</td>
                        <td class="px-4 py-3.5">
                            <template x-if="!blindMode">
                                <span class="font-bold text-[#10379B]">{{ number_format($d['self_avg'], 2) }}</span>
                            </template>
                            <template x-if="blindMode">
                                <span class="text-slate-400">Hidden</span>
                            </template>
                        </td>
                        <td class="px-4 py-3.5">
                            @if($d['is_committee_chair_only'])
                                <span class="text-slate-400">Bypassed (Chair)</span>
                            @else
                                <template x-if="!blindMode">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($d['committee_scores'] as $cs)
                                            <span class="px-2 py-0.5 rounded bg-purple-50 text-purple-700 font-semibold text-[11px]">
                                                {{ $cs['short'] }}: {{ number_format($cs['score'], 2) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </template>
                                <template x-if="blindMode">
                                    <span class="text-slate-400">{{ count($d['committee_scores']) }} Review(s) Filed</span>
                                </template>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 font-bold text-emerald-700">
                            {{ $d['board_chair_avg'] ? number_format($d['board_chair_avg'], 2) . ' / 5.0' : 'Pending' }}
                        </td>
                        <td class="px-4 py-3.5">
                            @include('layouts.component.status-badge', ['status' => $d['status_key'], 'label' => $d['status_label']])
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('account.board-chairman.evaluate', ['director' => $d['slug']]) }}"
                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $d['board_chair_avg'] ? 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' : 'bg-[#10379B] text-white hover:bg-[#0C2B7A]' }}">
                                {{ $d['board_chair_avg'] ? 'View / Edit' : 'Final Rating →' }}
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
