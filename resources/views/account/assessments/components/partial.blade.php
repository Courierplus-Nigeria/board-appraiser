@php
    $forms = [
        [
            'slug' => 'self',
            'category' => '3-Tier Individual Appraisal • Stage 1 of 3',
            'title' => '1. Individual Director Self-Assessment',
            'questions_count' => '10 Rating Questions (1–5 / N/A)',
            'confidentiality' => 'Compared side-by-side with Committee Chair & Board Chair ratings',
            'badge_type' => 'stage_2',
            'badge_label' => 'In Draft (8/10)',
            'progress' => 80,
            'cta' => 'Resume Assessment',
        ],
        [
            'slug' => 'board',
            'category' => 'Collective Governance Survey',
            'title' => '2. Board Effectiveness Questionnaire',
            'questions_count' => '18 Rating Questions + 4 Open-Ended Reflections',
            'confidentiality' => 'Strictly Anonymized & Aggregated into Board Report',
            'badge_type' => 'completed',
            'badge_label' => 'Submitted',
            'progress' => 100,
            'cta' => 'Review Submission',
        ],
        [
            'slug' => 'committee-audit',
            'category' => 'Standing Committee Survey',
            'title' => '3. Audit & Risk Committee Effectiveness',
            'questions_count' => '10 Rating Questions',
            'confidentiality' => 'Anonymized & Aggregated per Committee',
            'badge_type' => 'completed',
            'badge_label' => 'Submitted',
            'progress' => 100,
            'cta' => 'Review Submission',
        ],
        [
            'slug' => 'committee-gov',
            'category' => 'Standing Committee Survey',
            'title' => '4. Governance & HR Committee Effectiveness',
            'questions_count' => '10 Rating Questions',
            'confidentiality' => 'Anonymized & Aggregated per Committee',
            'badge_type' => 'pending',
            'badge_label' => 'Not Started',
            'progress' => 0,
            'cta' => 'Start Survey',
        ],
        [
            'slug' => 'chairman',
            'category' => 'Upward Peer Leadership Survey',
            'title' => '5. Chairman Effectiveness Questionnaire',
            'questions_count' => '10 Rating Questions on Board Chairman Leadership',
            'confidentiality' => 'Strictly Anonymized • Reviewed by Gov/HR Chair & CoSec',
            'badge_type' => 'anonymized',
            'badge_label' => 'Confidential',
            'progress' => 40,
            'cta' => 'Continue Survey',
        ],
    ];
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @foreach($forms as $f)
        <div class="bg-white rounded-xl border border-slate-200/90 p-5 flex flex-col justify-between hover:border-blue-300 transition">
            <div>
                <div class="flex items-center justify-between gap-2 mb-2">
                    <span class="text-[11px] font-semibold text-[#10379B]">{{ $f['category'] }}</span>
                    @include('layouts.component.status-badge', ['status' => $f['badge_type'], 'label' => $f['badge_label']])
                </div>
                <h3 class="text-sm font-bold text-slate-900">{{ $f['title'] }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ $f['questions_count'] }}</p>
                <div class="mt-3 p-2.5 rounded-lg bg-[#F8FAFC] border border-slate-200/70 text-[11px] text-slate-600">
                    <strong>Visibility:</strong> {{ $f['confidentiality'] }}
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-slate-100">
                <div class="flex items-center justify-between text-xs text-slate-500 mb-1.5">
                    <span>Completion</span>
                    <span class="font-semibold text-slate-800">{{ $f['progress'] }}%</span>
                </div>
                <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden mb-4">
                    <div class="h-1.5 rounded-full {{ $f['progress'] === 100 ? 'bg-emerald-500' : 'bg-[#10379B]' }}" style="width: {{ $f['progress'] }}%"></div>
                </div>
                <a href="{{ route('account.assessments.show', ['form' => $f['slug']]) }}"
                   class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-4 rounded-lg text-xs font-semibold transition {{ $f['progress'] === 100 ? 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' : 'bg-[#10379B] text-white hover:bg-[#0C2B7A]' }}">
                    <span>{{ $f['cta'] }}</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    @endforeach
</div>
