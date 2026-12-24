{{-- Top 4 Pastel Icon KPI Cards (Circooles Aesthetic) --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    @include('layouts.component.stat-card', [
        'label' => 'Participating Directors',
        'value' => '9 / 9',
        'delta' => '↑ 78% Stage 1 Self-Assessments filed',
        'tone' => 'purple',
        'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
    ])
    @include('layouts.component.stat-card', [
        'label' => 'Committee Chair Reviews',
        'value' => '11 / 14',
        'delta' => '↑ 3 reviews awaiting Committee Chair',
        'tone' => 'blue',
        'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
    ])
    @include('layouts.component.stat-card', [
        'label' => 'Collective Board Score',
        'value' => '4.38 / 5.0',
        'delta' => '↑ +0.24 vs 2025 evaluation cycle',
        'tone' => 'emerald',
        'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
    ])
    @include('layouts.component.stat-card', [
        'label' => 'Perception Gaps Flagged',
        'value' => '2 Directors',
        'delta' => '↓ Variance ≥ ±0.80 pts (Chair vs Self)',
        'deltaTone' => 'rose',
        'tone' => 'rose',
        'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
    ])
</div>

{{-- 3-Tier Appraisal Workflow Strip --}}
<div class="bg-white rounded-xl border border-slate-200/90 p-5 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Multi-Stage Board Appraisal Flow</h2>
            <p class="text-xs text-slate-500">Each Director progresses from Self-Assessment to Committee Chair(s), Board Chairman, and the At-a-Glance Matrix.</p>
        </div>
        <span class="px-2.5 py-1 rounded-md bg-blue-50 text-[#10379B] text-xs font-semibold" x-text="activeCycle"></span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-3.5">
        <a href="{{ route('account.assessments.index') }}" class="p-4 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/30 transition">
            <div class="flex items-center justify-between text-[11px] font-semibold text-[#10379B]">
                <span>STAGE 1</span>
                <span class="px-2 py-0.5 rounded bg-blue-50">7/9 Filed</span>
            </div>
            <div class="mt-2 text-xs font-bold text-slate-900">Director Self-Assessment</div>
            <p class="mt-1 text-[11px] text-slate-500 leading-relaxed">10-question self-rating + anonymized Board, Committee &amp; Chair surveys.</p>
        </a>

        <a href="{{ route('account.committee-reviews.index') }}" class="p-4 rounded-xl border border-slate-200 hover:border-purple-300 hover:bg-purple-50/30 transition">
            <div class="flex items-center justify-between text-[11px] font-semibold text-purple-700">
                <span>STAGE 2</span>
                <span class="px-2 py-0.5 rounded bg-purple-50">3 Pending</span>
            </div>
            <div class="mt-2 text-xs font-bold text-slate-900">Committee Chair Review</div>
            <p class="mt-1 text-[11px] text-slate-500 leading-relaxed">Parallel ratings by each Committee Chairman (self-review auto-bypassed).</p>
        </a>

        <a href="{{ route('account.board-chairman.index') }}" class="p-4 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30 transition">
            <div class="flex items-center justify-between text-[11px] font-semibold text-emerald-700">
                <span>STAGE 3</span>
                <span class="px-2 py-0.5 rounded bg-emerald-50">2 Ready</span>
            </div>
            <div class="mt-2 text-xs font-bold text-slate-900">Board Chairman Sign-Off</div>
            <p class="mt-1 text-[11px] text-slate-500 leading-relaxed">Final individual appraisal across 10 competencies &amp; strengths summary.</p>
        </a>

        <a href="{{ route('account.matrix.index') }}" class="p-4 rounded-xl border border-[#10379B]/20 bg-blue-50/60 hover:bg-blue-50 transition">
            <div class="flex items-center justify-between text-[11px] font-semibold text-[#10379B]">
                <span>STAGE 4</span>
                <span class="px-2 py-0.5 rounded bg-white text-[#10379B]">360° View</span>
            </div>
            <div class="mt-2 text-xs font-bold text-slate-900">At-a-Glance Matrix</div>
            <p class="mt-1 text-[11px] text-slate-600 leading-relaxed">Side-by-side Self vs. Committee Chair vs. Board Chair variance &amp; 6 reports.</p>
        </a>
    </div>
</div>

{{-- Two-Column Bottom Workspace --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    {{-- Action Queue Card --}}
    <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200/90 p-5">
        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Priority Action Queue</h3>
                <p class="text-xs text-slate-500">Previewing tasks for <strong class="text-slate-700" x-text="roleLabel(activeRole)"></strong></p>
            </div>
            <a href="{{ route('account.members.create') }}" class="text-xs font-semibold text-[#10379B] hover:underline">+ Onboard Member</a>
        </div>

        <div class="divide-y divide-slate-100">
            <div class="py-3.5 flex items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[13px] font-semibold text-slate-900">Individual Director Self-Assessment</span>
                        @include('layouts.component.status-badge', ['status' => 'pending', 'label' => '8/10 Draft'])
                    </div>
                    <div class="text-xs text-slate-500 mt-0.5">Stage 1 &bull; Due Jan 12, 2027</div>
                </div>
                <a href="{{ route('account.assessments.show', ['form' => 'self']) }}"
                   class="px-3.5 py-1.5 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold shrink-0">
                    Continue
                </a>
            </div>

            <div class="py-3.5 flex items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[13px] font-semibold text-slate-900">Evaluate Mrs. Bisi Okafor (Governance &amp; HR)</span>
                        @include('layouts.component.status-badge', ['status' => 'stage_2'])
                    </div>
                    <div class="text-xs text-slate-500 mt-0.5">Self-Assessment completed &bull; Ready for Committee Chairman rating</div>
                </div>
                <a href="{{ route('account.committee-reviews.evaluate', ['director' => 'bisi-okafor']) }}"
                   class="px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold shrink-0">
                    Rate Member
                </a>
            </div>

            <div class="py-3.5 flex items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[13px] font-semibold text-slate-900">Final Board Chair Appraisal: Dr. A. Adeyemi</span>
                        @include('layouts.component.status-badge', ['status' => 'stage_3'])
                    </div>
                    <div class="text-xs text-slate-500 mt-0.5">Audit &amp; Risk Chair ratings submitted &bull; Ready for final sign-off</div>
                </div>
                <a href="{{ route('account.board-chairman.evaluate', ['director' => 'adebayo-adeyemi']) }}"
                   class="px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold shrink-0">
                    Final Rating
                </a>
            </div>

            <div class="py-3.5 flex items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[13px] font-semibold text-slate-900">Inspect Perception Gap (-1.4 pts) on Matrix</span>
                        @include('layouts.component.status-badge', ['status' => 'gap'])
                    </div>
                    <div class="text-xs text-slate-500 mt-0.5">Compare 10 competencies side-by-side for Mrs. Bisi Okafor</div>
                </div>
                <a href="{{ route('account.matrix.director', ['director' => 'bisi-okafor']) }}"
                   class="px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold shrink-0">
                    Drill-Down
                </a>
            </div>
        </div>
    </div>

    {{-- 8-Week Evaluation Roadmap Card --}}
    <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200/90 p-5">
        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Evaluation Cycle Timeline</h3>
                <p class="text-xs text-slate-500">Coordinated by Company Secretary</p>
            </div>
            <a href="{{ route('account.cycles.index') }}" class="text-xs font-semibold text-[#10379B] hover:underline">Edit Deadlines</a>
        </div>

        @php
            $weeks = [
                ['wk' => 'Week 1', 'task' => 'Approval & finalisation of questionnaires', 'state' => 'done'],
                ['wk' => 'Week 2', 'task' => 'Circulation of digital links to Directors', 'state' => 'done'],
                ['wk' => 'Weeks 3–4', 'task' => 'Completion of Self, Committee & Board Chair ratings', 'state' => 'active'],
                ['wk' => 'Weeks 5–6', 'task' => 'Analysis of responses & governance document review', 'state' => 'upcoming'],
                ['wk' => 'Week 7', 'task' => 'Presentation of 6 Evaluation Reports to Board', 'state' => 'upcoming'],
                ['wk' => 'Week 8', 'task' => 'Approval of Board Improvement Action Plan', 'state' => 'upcoming'],
            ];
        @endphp

        <div class="mt-3.5 space-y-2.5">
            @foreach($weeks as $w)
                <div class="flex items-center gap-3 p-2.5 rounded-lg border {{ $w['state'] === 'active' ? 'bg-blue-50/70 border-blue-200' : 'bg-[#F8FAFC] border-slate-100' }}">
                    <span class="px-2 py-0.5 rounded text-[11px] font-semibold shrink-0 {{ $w['state'] === 'active' ? 'bg-[#10379B] text-white' : ($w['state'] === 'done' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600') }}">
                        {{ $w['wk'] }}
                    </span>
                    <span class="text-xs font-medium text-slate-700">{{ $w['task'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
