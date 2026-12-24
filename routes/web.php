<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CourierPlus Board Evaluation Platform — UI Prototype Routes
|--------------------------------------------------------------------------
| Pure component-based Blade UI routes (no controllers/DB queries).
| Cleanly grouped into Guest Authentication & Authenticated Account modules.
*/

Route::redirect('/', '/login');

/*
|--------------------------------------------------------------------------
| 1. Guest Authentication Routes
|--------------------------------------------------------------------------
*/
Route::name('guest.')->group(function () {
    Route::view('/login', 'guest.login.index')->name('login');
    Route::view('/verify-otp', 'guest.verify-otp.index')->name('verify-otp');
});

/*
|--------------------------------------------------------------------------
| 2. Authenticated Account Governance Routes (/account/*)
|--------------------------------------------------------------------------
*/
Route::prefix('account')->name('account.')->group(function () {

    // Executive Dashboard
    Route::view('/dashboard', 'account.dashboard.index')->name('dashboard');

    // Stage 1: My Evaluations & Collective Surveys
    Route::prefix('assessments')->name('assessments.')->group(function () {
        Route::view('/', 'account.assessments.index')->name('index');

        Route::get('/{form}', function (string $form) {
            $catalog = [
                'self' => [
                    'title' => 'Individual Director Self-Assessment',
                    'subtitle' => 'Stage 1 of 3 • Rate your own Board & committee contribution across 10 governance competencies.',
                    'initial_answers' => [1 => '5', 2 => '4', 3 => '5', 4 => '4', 5 => '5', 6 => '5', 7 => '5', 8 => '4'],
                    'questions' => [
                        ['text' => 'I understand the Company\'s business model, strategy, risk profile and governance framework.', 'competency' => 'Strategic Knowledge'],
                        ['text' => 'I prepare adequately for Board and committee meetings.', 'competency' => 'Preparation'],
                        ['text' => 'I attend meetings regularly and participate actively and constructively.', 'competency' => 'Attendance & Participation'],
                        ['text' => 'I exercise independent judgement and raise difficult issues where necessary.', 'competency' => 'Independent Judgement'],
                        ['text' => 'I contribute relevant knowledge, experience and perspective.', 'competency' => 'Expertise Contribution'],
                        ['text' => 'I understand and manage actual, potential and perceived conflicts of interest.', 'competency' => 'Fiduciary & Governance'],
                        ['text' => 'I maintain confidentiality and observe boundaries between oversight and management.', 'competency' => 'Confidentiality & Integrity'],
                        ['text' => 'I follow through on responsibilities and assigned actions.', 'competency' => 'Action Follow-Up'],
                        ['text' => 'I keep my knowledge current through induction, training and professional development.', 'competency' => 'Continuous Development'],
                        ['text' => 'I contribute to a respectful, inclusive and ethical Board culture.', 'competency' => 'Collaboration & Culture'],
                    ],
                    'open_ended' => [],
                ],
                'board' => [
                    'title' => 'Board Effectiveness Questionnaire',
                    'subtitle' => 'Strictly anonymized collective Board assessment (18 rating questions + 4 open-ended reflections).',
                    'initial_answers' => [1 => '5', 2 => '4', 3 => '4', 4 => '4', 5 => '4', 6 => '5', 7 => '5', 8 => '4', 9 => '4', 10 => '4', 11 => '4', 12 => '5', 13 => '4', 14 => '4', 15 => '3', 16 => '5', 17 => '4', 18 => '5'],
                    'questions' => [
                        ['text' => 'The Board has a clear understanding of the Company\'s purpose, strategic direction and key objectives.', 'competency' => 'Purpose & Strategy'],
                        ['text' => 'The Board\'s annual workplan gives sufficient attention to strategy, performance, risk, capital allocation and governance.', 'competency' => 'Annual Workplan'],
                        ['text' => 'The Board tests management\'s strategic assumptions and considers external developments.', 'competency' => 'Strategic Challenge'],
                        ['text' => 'The Board receives timely, accurate, balanced and decision-useful information.', 'competency' => 'Information Quality'],
                        ['text' => 'Board papers clearly identify the decision sought, options, risks, financial implications and recommendations.', 'competency' => 'Board Papers'],
                        ['text' => 'Board meetings are well planned, appropriately paced and focused on matters reserved for the Board.', 'competency' => 'Meeting Effectiveness'],
                        ['text' => 'Directors ask probing questions and provide constructive challenge while maintaining respectful debate.', 'competency' => 'Constructive Debate'],
                        ['text' => 'The Board makes informed decisions and records clear resolutions, conditions and accountabilities.', 'competency' => 'Decision-Making'],
                        ['text' => 'The Board monitors implementation of its decisions and follows up overdue actions.', 'competency' => 'Action Tracking'],
                        ['text' => 'The Board effectively oversees enterprise risk management, internal control, compliance and assurance.', 'competency' => 'Risk & Internal Control'],
                        ['text' => 'The Board oversees major projects, investments, material contracts and capital expenditure.', 'competency' => 'Capital Oversight'],
                        ['text' => 'The Board receives adequate financial and non-financial performance information.', 'competency' => 'Performance Monitoring'],
                        ['text' => 'The Board oversees ethics, organisational culture, stakeholder interests and reputational risks.', 'competency' => 'Ethics & Culture'],
                        ['text' => 'The Board\'s composition and collective skills remain appropriate to strategy and risk.', 'competency' => 'Board Composition'],
                        ['text' => 'Effective succession arrangements exist for the Chairman, CEO and key executives.', 'competency' => 'Succession Planning'],
                        ['text' => 'The Board–management relationship preserves the distinction between oversight and day-to-day management.', 'competency' => 'Role Boundaries'],
                        ['text' => 'The Board reviews its effectiveness and acts on previous evaluation findings.', 'competency' => 'Continuous Improvement'],
                        ['text' => 'The governance framework, including charters, reserved matters and delegations, is understood and observed.', 'competency' => 'Governance Framework'],
                    ],
                    'open_ended' => [
                        '1. What are the three things the Board does particularly well?',
                        '2. What single change would most improve the Board\'s effectiveness?',
                        '3. Which strategic, financial, operational, regulatory or people risk is receiving insufficient Board attention?',
                        '4. What additional skills, information or training would improve performance?',
                    ],
                ],
                'committee-audit' => [
                    'title' => 'Audit & Risk Committee Effectiveness',
                    'subtitle' => 'Anonymized standing committee assessment (10 rating questions).',
                    'initial_answers' => [1 => '5', 2 => '5', 3 => '4', 4 => '4', 5 => '5', 6 => '4', 7 => '5', 8 => '5', 9 => '4', 10 => '4'],
                    'questions' => [
                        ['text' => 'The Committee has a clear mandate, approved terms of reference and annual workplan.', 'competency' => 'Mandate & Workplan'],
                        ['text' => 'The Committee\'s composition and collective expertise are appropriate to its responsibilities.', 'competency' => 'Expertise & Composition'],
                        ['text' => 'The Committee focuses on its mandate and escalates matters requiring Board decision.', 'competency' => 'Board Escalation'],
                        ['text' => 'The Committee receives complete, timely and decision-useful papers.', 'competency' => 'Committee Papers'],
                        ['text' => 'The Committee chair sets a focused agenda and facilitates balanced participation and challenge.', 'competency' => 'Chair Leadership'],
                        ['text' => 'Meetings are sufficiently frequent and allow adequate time for material matters.', 'competency' => 'Meeting Cadence'],
                        ['text' => 'The Committee scrutinises management proposals, risks, assumptions and assurance reports effectively.', 'competency' => 'Risk Scrutiny'],
                        ['text' => 'Recommendations to the Board are clear, reasoned and evidence-based.', 'competency' => 'Board Reporting'],
                        ['text' => 'Actions are assigned, tracked and closed promptly.', 'competency' => 'Action Closure'],
                        ['text' => 'The Committee evaluates its performance and follows up prior evaluation actions.', 'competency' => 'Self-Review'],
                    ],
                    'open_ended' => [],
                ],
                'committee-gov' => [
                    'title' => 'Governance & HR Committee Effectiveness',
                    'subtitle' => 'Anonymized standing committee assessment (10 rating questions).',
                    'initial_answers' => [],
                    'questions' => [
                        ['text' => 'The Committee has a clear mandate, approved terms of reference and annual workplan.', 'competency' => 'Mandate & Workplan'],
                        ['text' => 'The Committee\'s composition and collective expertise are appropriate to its responsibilities.', 'competency' => 'Expertise & Composition'],
                        ['text' => 'The Committee focuses on its mandate and escalates matters requiring Board decision.', 'competency' => 'Board Escalation'],
                        ['text' => 'The Committee receives complete, timely and decision-useful papers.', 'competency' => 'Committee Papers'],
                        ['text' => 'The Committee chair sets a focused agenda and facilitates balanced participation and challenge.', 'competency' => 'Chair Leadership'],
                        ['text' => 'Meetings are sufficiently frequent and allow adequate time for material matters.', 'competency' => 'Meeting Cadence'],
                        ['text' => 'The Committee scrutinises management proposals, risks, assumptions and assurance reports effectively.', 'competency' => 'Oversight Scrutiny'],
                        ['text' => 'Recommendations to the Board are clear, reasoned and evidence-based.', 'competency' => 'Board Reporting'],
                        ['text' => 'Actions are assigned, tracked and closed promptly.', 'competency' => 'Action Closure'],
                        ['text' => 'The Committee evaluates its performance and follows up prior evaluation actions.', 'competency' => 'Self-Review'],
                    ],
                    'open_ended' => [],
                ],
                'chairman' => [
                    'title' => 'Chairman Effectiveness Questionnaire',
                    'subtitle' => 'Strictly anonymized upward peer evaluation of the Board Chairman (10 rating questions).',
                    'initial_answers' => [1 => '5', 2 => '5', 3 => '4', 4 => '5'],
                    'questions' => [
                        ['text' => 'Provides effective leadership and promotes collective responsibility.', 'competency' => 'Board Leadership'],
                        ['text' => 'Ensures agendas reflect strategic priorities and material risks.', 'competency' => 'Strategic Agenda'],
                        ['text' => 'Ensures directors receive adequate information and time for deliberation.', 'competency' => 'Deliberation Quality'],
                        ['text' => 'Encourages participation, constructive challenge and balanced contributions.', 'competency' => 'Inclusive Challenge'],
                        ['text' => 'Manages dominant behaviour and resolves disagreement constructively.', 'competency' => 'Consensus Building'],
                        ['text' => 'Maintains an appropriate relationship with the CEO and preserves role boundaries.', 'competency' => 'Chair–CEO Boundary'],
                        ['text' => 'Ensures decisions, actions and follow-up are clear.', 'competency' => 'Decision Clarity'],
                        ['text' => 'Supports induction, development, succession and Board renewal.', 'competency' => 'Succession & Renewal'],
                        ['text' => 'Promotes effective relationships between the Board and committees.', 'competency' => 'Committee Alignment'],
                        ['text' => 'Leads evaluation openly and ensures agreed actions are implemented.', 'competency' => 'Evaluation Follow-Through'],
                    ],
                    'open_ended' => [],
                ],
            ];

            $questionnaire = $catalog[$form] ?? $catalog['self'];
            return view('account.assessments.show', compact('questionnaire'));
        })->name('show');
    });

    // Stage 2: Committee Chairman Reviews
    Route::prefix('committee-reviews')->name('committee-reviews.')->group(function () {
        Route::get('/', function () {
            $committees = [
                [
                    'slug' => 'audit-risk',
                    'short_name' => 'Audit & Risk',
                    'name' => 'Statutory Audit & Enterprise Risk Committee',
                    'chair_name' => 'Alhaji Musa Danjuma (FCA)',
                    'mandate' => 'Financial reporting integrity, internal audit, cybersecurity, and enterprise risk controls.',
                    'completed_count' => 3,
                    'members' => [
                        ['slug' => 'musa-danjuma', 'initials' => 'MD', 'name' => 'Alhaji Musa Danjuma (FCA)', 'title' => 'INED • Committee Chair', 'committees' => ['Audit & Risk (Chair)', 'Finance'], 'self_submitted' => true, 'self_avg' => 4.50, 'chair_avg' => null, 'is_chair_bypass' => true, 'status_key' => 'bypassed', 'status_label' => 'Self-Review Bypassed'],
                        ['slug' => 'adebayo-adeyemi', 'initials' => 'AA', 'name' => 'Dr. Adebayo Adeyemi', 'title' => 'INED (Multi-Committee)', 'committees' => ['Audit & Risk', 'Gov & HR'], 'self_submitted' => true, 'self_avg' => 4.60, 'chair_avg' => 4.10, 'is_chair_bypass' => false, 'status_key' => 'completed', 'status_label' => 'Stage 2 Filed'],
                        ['slug' => 'tunde-bakare', 'initials' => 'TB', 'name' => 'Engr. Tunde Bakare', 'title' => 'Non-Executive Director', 'committees' => ['Audit & Risk'], 'self_submitted' => true, 'self_avg' => 4.80, 'chair_avg' => null, 'is_chair_bypass' => false, 'status_key' => 'stage_2', 'status_label' => 'Ready for Chair'],
                    ],
                ],
                [
                    'slug' => 'gov-hr',
                    'short_name' => 'Governance & HR',
                    'name' => 'Governance, Nomination & Remuneration Committee',
                    'chair_name' => 'Justice (Rtd.) Funmi Williams',
                    'mandate' => 'Board composition, succession planning, executive remuneration, and annual Board evaluation oversight.',
                    'completed_count' => 2,
                    'members' => [
                        ['slug' => 'funmi-williams', 'initials' => 'FW', 'name' => 'Justice (Rtd.) Funmi Williams', 'title' => 'Senior INED • Committee Chair', 'committees' => ['Gov & HR (Chair)'], 'self_submitted' => true, 'self_avg' => 4.60, 'chair_avg' => null, 'is_chair_bypass' => true, 'status_key' => 'bypassed', 'status_label' => 'Self-Review Bypassed'],
                        ['slug' => 'bisi-okafor', 'initials' => 'BO', 'name' => 'Mrs. Bisi Okafor', 'title' => 'Non-Executive Director', 'committees' => ['Gov & HR', 'Finance'], 'self_submitted' => true, 'self_avg' => 4.80, 'chair_avg' => null, 'is_chair_bypass' => false, 'status_key' => 'stage_2', 'status_label' => 'Pending Review'],
                        ['slug' => 'adebayo-adeyemi', 'initials' => 'AA', 'name' => 'Dr. Adebayo Adeyemi', 'title' => 'INED (Multi-Committee)', 'committees' => ['Audit & Risk', 'Gov & HR'], 'self_submitted' => true, 'self_avg' => 4.60, 'chair_avg' => 4.30, 'is_chair_bypass' => false, 'status_key' => 'completed', 'status_label' => 'Stage 2 Filed'],
                    ],
                ],
            ];
            return view('account.committee-reviews.index', compact('committees'));
        })->name('index');

        Route::get('/{director}/evaluate', function (Request $request, string $director) {
            $dir = $director === 'adebayo-adeyemi'
                ? ['name' => 'Dr. Adebayo Adeyemi', 'initials' => 'AA', 'attendance' => '4 / 4 Meetings (100%)', 'self_avg' => 4.60]
                : ['name' => 'Mrs. Bisi Okafor', 'initials' => 'BO', 'attendance' => '3 / 4 Meetings (75%)', 'self_avg' => 4.80];

            $commSlug = $request->query('committee', 'gov-hr');
            $evaluation = [
                'director' => $dir,
                'committee_name' => $commSlug === 'audit-risk' ? 'Statutory Audit & Enterprise Risk Committee' : 'Governance, Nomination & Remuneration Committee',
                'reviewer_name' => $commSlug === 'audit-risk' ? 'Alhaji Musa Danjuma (FCA)' : 'Justice (Rtd.) Funmi Williams',
                'initial_answers' => [1 => '4', 2 => '3', 3 => '4', 4 => '4', 5 => '4', 6 => '3', 7 => '3', 8 => '3', 9 => '4', 10 => '4'],
                'questions' => [
                    ['text' => 'Attends Committee meetings regularly and punctually.', 'competency' => 'Attendance', 'self_score' => 5],
                    ['text' => 'Adequately prepares for meetings by reviewing Committee papers and relevant documents.', 'competency' => 'Preparation', 'self_score' => 5],
                    ['text' => 'Actively participates in Committee discussions and contributes constructively.', 'competency' => 'Participation', 'self_score' => 5],
                    ['text' => 'Demonstrates a good understanding of the Committee\'s mandate, responsibilities and workplan.', 'competency' => 'Mandate', 'self_score' => 5],
                    ['text' => 'Brings relevant knowledge, skills and experience to the Committee\'s deliberations.', 'competency' => 'Expertise', 'self_score' => 5],
                    ['text' => 'Exercises sound judgment and independent thinking in considering issues before the Committee.', 'competency' => 'Independent Judgement', 'self_score' => 5],
                    ['text' => 'Demonstrates appropriate diligence in reviewing reports, identifying risks and seeking clarification.', 'competency' => 'Risk Diligence', 'self_score' => 4],
                    ['text' => 'Follows up on Committee decisions, recommendations and assigned responsibilities.', 'competency' => 'Action Follow-Up', 'self_score' => 5],
                    ['text' => 'Works collaboratively with other Committee members and demonstrates professionalism and integrity.', 'competency' => 'Integrity & Culture', 'self_score' => 5],
                    ['text' => 'Contributes meaningfully to the Committee\'s effectiveness and the overall performance of the Board.', 'competency' => 'Overall Effectiveness', 'self_score' => 5],
                ],
                'comments' => [
                    'strengths' => 'Strong commercial perspective and respectful collegial tone during committee sessions.',
                    'improvements' => 'Deeper pre-meeting preparation on technical risk packs and timely action follow-up.',
                    'training' => 'Enterprise Risk & Regulatory Oversight Masterclass (Q2 2027).',
                ],
            ];
            return view('account.committee-reviews.evaluate', compact('evaluation'));
        })->name('evaluate');
    });

    // Stage 3: Board Chairman Reviews
    Route::prefix('board-chairman')->name('board-chairman.')->group(function () {
        Route::get('/', function () {
            $directors = [
                ['slug' => 'adebayo-adeyemi', 'initials' => 'AA', 'name' => 'Dr. Adebayo Adeyemi', 'role' => 'Independent Non-Executive Director', 'attendance' => '4 / 4 (100%)', 'self_avg' => 4.60, 'is_committee_chair_only' => false, 'committee_scores' => [['short' => 'Audit', 'score' => 4.10], ['short' => 'Risk', 'score' => 4.30]], 'board_chair_avg' => 4.20, 'status_key' => 'aligned', 'status_label' => 'Aligned (-0.4)'],
                ['slug' => 'bisi-okafor', 'initials' => 'BO', 'name' => 'Mrs. Bisi Okafor', 'role' => 'Non-Executive Director', 'attendance' => '3 / 4 (75%)', 'self_avg' => 4.80, 'is_committee_chair_only' => false, 'committee_scores' => [['short' => 'Gov/HR', 'score' => 3.20]], 'board_chair_avg' => 3.40, 'status_key' => 'gap', 'status_label' => 'Gap (-1.4)'],
                ['slug' => 'musa-danjuma', 'initials' => 'MD', 'name' => 'Alhaji Musa Danjuma (FCA)', 'role' => 'INED • Audit Committee Chair', 'attendance' => '4 / 4 (100%)', 'self_avg' => 4.50, 'is_committee_chair_only' => false, 'committee_scores' => [['short' => 'Finance', 'score' => 4.60]], 'board_chair_avg' => 4.70, 'status_key' => 'completed', 'status_label' => 'Finalized'],
                ['slug' => 'funmi-williams', 'initials' => 'FW', 'name' => 'Justice (Rtd.) Funmi Williams', 'role' => 'Senior INED • Gov & HR Chair', 'attendance' => '4 / 4 (100%)', 'self_avg' => 4.60, 'is_committee_chair_only' => true, 'committee_scores' => [], 'board_chair_avg' => 4.80, 'status_key' => 'completed', 'status_label' => 'Finalized'],
                ['slug' => 'tunde-bakare', 'initials' => 'TB', 'name' => 'Engr. Tunde Bakare', 'role' => 'Non-Executive Director', 'attendance' => '3 / 4 (75%)', 'self_avg' => 4.80, 'is_committee_chair_only' => false, 'committee_scores' => [['short' => 'Audit', 'score' => 3.90]], 'board_chair_avg' => null, 'status_key' => 'stage_3', 'status_label' => 'Ready for Sign-Off'],
            ];
            return view('account.board-chairman.index', compact('directors'));
        })->name('index');

        Route::get('/{director}/evaluate', function (string $director) {
            $dir = $director === 'bisi-okafor'
                ? ['initials' => 'BO', 'name' => 'Mrs. Bisi Okafor', 'role' => 'Non-Executive Director', 'attendance' => '3 / 4 Board Meetings (75%)', 'committees' => ['Governance & HR'], 'self_avg' => 4.80, 'committee_avg' => 3.20]
                : ['initials' => 'AA', 'name' => 'Dr. Adebayo Adeyemi', 'role' => 'Independent Non-Executive Director', 'attendance' => '4 / 4 Board Meetings (100%)', 'committees' => ['Audit', 'Risk'], 'self_avg' => 4.60, 'committee_avg' => 4.20];

            $evaluation = [
                'director' => $dir,
                'initial_answers' => [1 => '5', 2 => '4', 3 => '4', 4 => '4', 5 => '4', 6 => '5', 7 => '4', 8 => '5', 9 => '4', 10 => '4'],
                'committee_notes' => [
                    ['committee' => 'Audit & Risk Committee', 'chair' => 'Alhaji M. Danjuma', 'score' => 4.10, 'summary' => 'Probes internal audit findings and enterprise risk exposures with discipline.'],
                    ['committee' => 'Governance & HR Committee', 'chair' => 'Justice F. Williams', 'score' => 4.30, 'summary' => 'Constructive guidance on executive succession and governance charters.'],
                ],
                'questions' => [
                    ['text' => 'Attends Board meetings regularly and punctually.', 'competency' => 'Attendance', 'self_score' => 5, 'committee_score' => 5],
                    ['text' => 'Adequately prepares for meetings by reviewing Board papers and relevant documents.', 'competency' => 'Preparation', 'self_score' => 5, 'committee_score' => 4],
                    ['text' => 'Actively participates in Board discussions and contributes constructively.', 'competency' => 'Participation', 'self_score' => 5, 'committee_score' => 4],
                    ['text' => 'Demonstrates relevant knowledge and understanding of the Company\'s business and industry.', 'competency' => 'Strategic Knowledge', 'self_score' => 4, 'committee_score' => 4],
                    ['text' => 'Exercises sound judgment and independent thinking in Board deliberations.', 'competency' => 'Independent Judgement', 'self_score' => 4, 'committee_score' => 4],
                    ['text' => 'Demonstrates an understanding of fiduciary duties and corporate governance responsibilities.', 'competency' => 'Fiduciary Duty', 'self_score' => 5, 'committee_score' => 5],
                    ['text' => 'Constructively challenges Management and seeks clarification on important matters.', 'competency' => 'Constructive Challenge', 'self_score' => 4, 'committee_score' => 4],
                    ['text' => 'Demonstrates integrity, professionalism and respect for differing opinions.', 'competency' => 'Integrity & Culture', 'self_score' => 5, 'committee_score' => 5],
                    ['text' => 'Works collaboratively with other Board members and contributes to effective decision-making.', 'competency' => 'Collaboration', 'self_score' => 4, 'committee_score' => 4],
                    ['text' => 'Demonstrates commitment to the Company\'s strategic objectives and long-term interests.', 'competency' => 'Strategic Commitment', 'self_score' => 5, 'committee_score' => 4],
                ],
                'general_comment' => 'Consistent independent perspective with strong governance grounding; recommended for continued leadership on cross-committee risk oversight.',
            ];
            return view('account.board-chairman.evaluate', compact('evaluation'));
        })->name('evaluate');
    });

    // Stage 4: At-a-Glance Board Matrix & 10-Competency Drill-Down
    Route::prefix('matrix')->name('matrix.')->group(function () {
        Route::get('/', function () {
            $matrixRows = [
                ['slug' => 'chief-ogunlesi', 'initials' => 'AO', 'name' => 'Chief A. Ogunlesi', 'role' => 'Chairman of the Board', 'is_board_chair' => true, 'is_chair_bypass' => false, 'self_avg' => 0, 'committee_scores' => [], 'committee_avg' => 0, 'board_chair_avg' => 0, 'peer_chair_score' => 4.62, 'overall_mean' => 4.62, 'variance_formatted' => 'Peer-Rated', 'gap_tone' => 'emerald', 'status_key' => 'anonymized', 'status_label' => 'Anonymized Upward', 'alignment_filter' => 'aligned'],
                ['slug' => 'adebayo-adeyemi', 'initials' => 'AA', 'name' => 'Dr. A. Adeyemi', 'role' => 'Independent Non-Executive Director', 'is_board_chair' => false, 'is_chair_bypass' => false, 'self_avg' => 4.60, 'committee_scores' => [['short' => 'Audit', 'score' => 4.10], ['short' => 'Risk', 'score' => 4.30]], 'committee_avg' => 4.20, 'board_chair_avg' => 4.20, 'peer_chair_score' => null, 'overall_mean' => 4.30, 'variance_formatted' => '-0.4 (Aligned)', 'gap_tone' => 'emerald', 'status_key' => 'aligned', 'status_label' => 'Aligned', 'alignment_filter' => 'aligned'],
                ['slug' => 'bisi-okafor', 'initials' => 'BO', 'name' => 'Mrs. B. Okafor', 'role' => 'Non-Executive Director', 'is_board_chair' => false, 'is_chair_bypass' => false, 'self_avg' => 4.80, 'committee_scores' => [['short' => 'Gov/HR', 'score' => 3.20]], 'committee_avg' => 3.20, 'board_chair_avg' => 3.40, 'peer_chair_score' => null, 'overall_mean' => 3.80, 'variance_formatted' => '-1.4 (Gap)', 'gap_tone' => 'rose', 'status_key' => 'gap', 'status_label' => 'Gap Flagged', 'alignment_filter' => 'gap'],
                ['slug' => 'musa-danjuma', 'initials' => 'MD', 'name' => 'Alhaji M. Danjuma', 'role' => 'INED • Audit Committee Chair', 'is_board_chair' => false, 'is_chair_bypass' => false, 'self_avg' => 4.50, 'committee_scores' => [['short' => 'Finance', 'score' => 4.60]], 'committee_avg' => 4.60, 'board_chair_avg' => 4.70, 'peer_chair_score' => null, 'overall_mean' => 4.60, 'variance_formatted' => '+0.2 (Aligned)', 'gap_tone' => 'emerald', 'status_key' => 'aligned', 'status_label' => 'Aligned', 'alignment_filter' => 'aligned'],
                ['slug' => 'funmi-williams', 'initials' => 'FW', 'name' => 'Justice F. Williams', 'role' => 'Senior INED • Gov & HR Chair', 'is_board_chair' => false, 'is_chair_bypass' => true, 'self_avg' => 4.60, 'committee_scores' => [], 'committee_avg' => 0, 'board_chair_avg' => 4.80, 'peer_chair_score' => null, 'overall_mean' => 4.70, 'variance_formatted' => '+0.2 (Aligned)', 'gap_tone' => 'emerald', 'status_key' => 'aligned', 'status_label' => 'Aligned', 'alignment_filter' => 'aligned'],
                ['slug' => 'tunde-bakare', 'initials' => 'TB', 'name' => 'Engr. T. Bakare', 'role' => 'Non-Executive Director', 'is_board_chair' => false, 'is_chair_bypass' => false, 'self_avg' => 4.80, 'committee_scores' => [['short' => 'Audit', 'score' => 3.90]], 'committee_avg' => 3.90, 'board_chair_avg' => 3.90, 'peer_chair_score' => null, 'overall_mean' => 4.20, 'variance_formatted' => '-0.9 (Gap)', 'gap_tone' => 'rose', 'status_key' => 'gap', 'status_label' => 'Gap Flagged', 'alignment_filter' => 'gap'],
            ];

            $personalDirector = [
                'slug' => 'adebayo-adeyemi',
                'name' => 'Dr. Adebayo Adeyemi',
                'role' => 'Independent Non-Executive Director',
                'committees' => ['Audit', 'Risk'],
                'self_avg' => 4.60,
                'committee_avg' => 4.20,
                'board_chair_avg' => 4.20,
                'variance_formatted' => '-0.4 (Aligned)',
            ];

            return view('account.matrix.index', compact('matrixRows', 'personalDirector'));
        })->name('index');

        Route::get('/{director}', function (string $director) {
            $isGap = in_array($director, ['bisi-okafor', 'tunde-bakare'], true);
            $profile = $isGap ? [
                'name' => 'Mrs. Bisi Okafor',
                'role' => 'Non-Executive Director',
                'attendance' => '3 / 4 Board Meetings (75%)',
                'committees' => ['Governance & HR Committee'],
                'self_avg' => 4.80,
                'committee_avg' => 3.20,
                'committee_summary' => ['Gov & HR: 3.20'],
                'board_chair_avg' => 3.40,
                'variance_formatted' => '-1.4 (Gap Flagged)',
                'alignment_note' => 'Flagged for 1-on-1 Chairman coaching debrief',
                'competencies' => [
                    ['label' => 'Attendance & Punctuality', 'prompt' => 'Regular and punctual Board & committee attendance.', 'self' => 5.0, 'committee' => 3.5, 'board_chair' => 3.5],
                    ['label' => 'Meeting Preparation', 'prompt' => 'Review of Board & committee packs ahead of meetings.', 'self' => 5.0, 'committee' => 3.0, 'board_chair' => 3.0],
                    ['label' => 'Active Participation', 'prompt' => 'Constructive contributions during deliberations.', 'self' => 5.0, 'committee' => 3.5, 'board_chair' => 3.5],
                    ['label' => 'Strategic Knowledge', 'prompt' => 'Understanding of business model, strategy & risk.', 'self' => 4.5, 'committee' => 3.0, 'board_chair' => 3.5],
                    ['label' => 'Independent Judgement', 'prompt' => 'Sound judgement and independent thinking.', 'self' => 5.0, 'committee' => 3.0, 'board_chair' => 3.5],
                    ['label' => 'Fiduciary & Governance', 'prompt' => 'Conflict management and oversight boundaries.', 'self' => 5.0, 'committee' => 3.5, 'board_chair' => 4.0],
                    ['label' => 'Risk Diligence & Challenge', 'prompt' => 'Probing management assumptions & control reports.', 'self' => 4.5, 'committee' => 3.0, 'board_chair' => 3.0],
                    ['label' => 'Action Follow-Up', 'prompt' => 'Closing assigned responsibilities promptly.', 'self' => 4.5, 'committee' => 3.0, 'board_chair' => 3.0],
                    ['label' => 'Continuous Development', 'prompt' => 'Ongoing induction and governance training.', 'self' => 4.5, 'committee' => 3.0, 'board_chair' => 3.5],
                    ['label' => 'Integrity & Collaboration', 'prompt' => 'Respectful, inclusive, ethical Board culture.', 'self' => 5.0, 'committee' => 3.5, 'board_chair' => 3.5],
                ],
                'feedback' => [
                    'committee_strengths' => 'Constructive interpersonal tone and strong stakeholder relationships.',
                    'committee_training' => 'Financial Statement & Enterprise Risk Scrutiny for NEDs (Q1 2027).',
                    'board_chair_comment' => 'Valued colleague; our 2027 development priority is strengthening pre-meeting preparation depth and risk paper interrogation.',
                ],
            ] : [
                'name' => 'Dr. Adebayo Adeyemi',
                'role' => 'Independent Non-Executive Director',
                'attendance' => '4 / 4 Board Meetings (100%)',
                'committees' => ['Audit Committee', 'Risk Committee'],
                'self_avg' => 4.60,
                'committee_avg' => 4.20,
                'committee_summary' => ['Audit: 4.10', 'Risk: 4.30'],
                'board_chair_avg' => 4.20,
                'variance_formatted' => '-0.4 (Aligned)',
                'alignment_note' => 'Consistent across Self, Committee Chairs & Board Chair',
                'competencies' => [
                    ['label' => 'Attendance & Punctuality', 'prompt' => 'Regular and punctual Board & committee attendance.', 'self' => 5.0, 'committee' => 5.0, 'board_chair' => 5.0],
                    ['label' => 'Meeting Preparation', 'prompt' => 'Review of Board & committee packs ahead of meetings.', 'self' => 4.5, 'committee' => 4.0, 'board_chair' => 4.0],
                    ['label' => 'Active Participation', 'prompt' => 'Constructive contributions during deliberations.', 'self' => 5.0, 'committee' => 4.5, 'board_chair' => 4.5],
                    ['label' => 'Strategic Knowledge', 'prompt' => 'Understanding of business model, strategy & risk.', 'self' => 4.5, 'committee' => 4.0, 'board_chair' => 4.0],
                    ['label' => 'Independent Judgement', 'prompt' => 'Sound judgement and independent thinking.', 'self' => 4.5, 'committee' => 4.5, 'board_chair' => 4.5],
                    ['label' => 'Fiduciary & Governance', 'prompt' => 'Conflict management and oversight boundaries.', 'self' => 5.0, 'committee' => 4.5, 'board_chair' => 4.5],
                    ['label' => 'Risk Diligence & Challenge', 'prompt' => 'Probing management assumptions & control reports.', 'self' => 4.5, 'committee' => 4.0, 'board_chair' => 4.0],
                    ['label' => 'Action Follow-Up', 'prompt' => 'Closing assigned responsibilities promptly.', 'self' => 4.0, 'committee' => 4.0, 'board_chair' => 4.0],
                    ['label' => 'Continuous Development', 'prompt' => 'Ongoing induction and governance training.', 'self' => 4.0, 'committee' => 3.5, 'board_chair' => 3.5],
                    ['label' => 'Integrity & Collaboration', 'prompt' => 'Respectful, inclusive, ethical Board culture.', 'self' => 5.0, 'committee' => 4.0, 'board_chair' => 4.0],
                ],
                'feedback' => [
                    'committee_strengths' => 'Anchors enterprise risk and audit debates with calm analytical authority.',
                    'committee_training' => 'AI Governance, Cybersecurity & Digital Logistics Briefing (Q2 2027).',
                    'board_chair_comment' => 'Exemplary independent director who balances rigorous scrutiny with collaborative Board leadership.',
                ],
            ];
            return view('account.matrix.director', compact('profile'));
        })->name('director');
    });

    // Personal Director Scorecard (Confidential Rule #3)
    Route::get('/scorecard', function () {
        $profile = [
            'name' => 'Dr. Adebayo Adeyemi',
            'role' => 'Independent Non-Executive Director',
            'attendance' => '4 / 4 Board Meetings (100%)',
            'committees' => ['Audit Committee', 'Risk Committee'],
            'self_avg' => 4.60,
            'committee_avg' => 4.20,
            'committee_summary' => ['Audit: 4.10', 'Risk: 4.30'],
            'board_chair_avg' => 4.20,
            'variance_formatted' => '-0.4 (Aligned)',
            'alignment_note' => 'Consistent across Self, Committee Chairs & Board Chair',
            'competencies' => [
                ['label' => 'Attendance & Punctuality', 'prompt' => 'Regular and punctual Board & committee attendance.', 'self' => 5.0, 'committee' => 5.0, 'board_chair' => 5.0],
                ['label' => 'Meeting Preparation', 'prompt' => 'Review of Board & committee packs ahead of meetings.', 'self' => 4.5, 'committee' => 4.0, 'board_chair' => 4.0],
                ['label' => 'Active Participation', 'prompt' => 'Constructive contributions during deliberations.', 'self' => 5.0, 'committee' => 4.5, 'board_chair' => 4.5],
                ['label' => 'Strategic Knowledge', 'prompt' => 'Understanding of business model, strategy & risk.', 'self' => 4.5, 'committee' => 4.0, 'board_chair' => 4.0],
                ['label' => 'Independent Judgement', 'prompt' => 'Sound judgement and independent thinking.', 'self' => 4.5, 'committee' => 4.5, 'board_chair' => 4.5],
                ['label' => 'Fiduciary & Governance', 'prompt' => 'Conflict management and oversight boundaries.', 'self' => 5.0, 'committee' => 4.5, 'board_chair' => 4.5],
                ['label' => 'Risk Diligence & Challenge', 'prompt' => 'Probing management assumptions & control reports.', 'self' => 4.5, 'committee' => 4.0, 'board_chair' => 4.0],
                ['label' => 'Action Follow-Up', 'prompt' => 'Closing assigned responsibilities promptly.', 'self' => 4.0, 'committee' => 4.0, 'board_chair' => 4.0],
                ['label' => 'Continuous Development', 'prompt' => 'Ongoing induction and governance training.', 'self' => 4.0, 'committee' => 3.5, 'board_chair' => 3.5],
                ['label' => 'Integrity & Collaboration', 'prompt' => 'Respectful, inclusive, ethical Board culture.', 'self' => 5.0, 'committee' => 4.0, 'board_chair' => 4.0],
            ],
            'feedback' => [
                'committee_strengths' => 'Anchors enterprise risk and audit debates with calm analytical authority.',
                'committee_training' => 'AI Governance, Cybersecurity & Digital Logistics Briefing (Q2 2027).',
                'board_chair_comment' => 'Exemplary independent director who balances rigorous scrutiny with collaborative Board leadership.',
            ],
        ];
        return view('account.scorecard.index', compact('profile'));
    })->name('scorecard.index');

    // 6 Governance Deliverables
    Route::get('/reports', function () {
        $reportsData = [
            'board_pillars' => [
                ['name' => 'Strategy & Workplan', 'score' => 4.52, 'summary' => 'Strong alignment on corporate purpose and annual strategic priorities.'],
                ['name' => 'Board Papers & Info', 'score' => 4.30, 'summary' => 'Decision-useful packs; lead-time SLA tightened to 7 clear days.'],
                ['name' => 'Debate & Decisions', 'score' => 4.44, 'summary' => 'Constructive challenge and disciplined resolution tracking.'],
                ['name' => 'Risk & Capital Oversight', 'score' => 4.36, 'summary' => 'Robust internal control and financial assurance oversight.'],
                ['name' => 'Succession & Composition', 'score' => 4.12, 'summary' => 'Executive & CEO succession bench prioritized for Q1 2027.'],
                ['name' => 'Governance Framework', 'score' => 4.56, 'summary' => 'Clear boundaries between Board oversight and executive operations.'],
            ],
            'committees' => [
                ['name' => 'Audit & Enterprise Risk Committee', 'chair' => 'Alhaji Musa Danjuma (FCA)', 'meetings' => 4, 'score' => 4.55, 'finding' => 'High rigor on internal audit and financial reporting integrity.'],
                ['name' => 'Governance, Nomination & HR Committee', 'chair' => 'Justice (Rtd.) Funmi Williams', 'meetings' => 4, 'score' => 4.42, 'finding' => 'Effective oversight of Board renewal and annual evaluation cycle.'],
                ['name' => 'Finance & Strategy Committee', 'chair' => 'Chief Kola Balogun', 'meetings' => 4, 'score' => 4.31, 'finding' => 'Strong capex discipline and investment evaluation framework.'],
                ['name' => 'Technology & Digital Ops Committee', 'chair' => 'Dr. Adebayo Adeyemi', 'meetings' => 3, 'score' => 4.38, 'finding' => 'Valuable oversight on cloud migration and API security resilience.'],
            ],
            'chairman_items' => [
                ['prompt' => '1. Effective leadership and collective responsibility', 'avg' => 4.75],
                ['prompt' => '2. Agendas reflect strategic priorities and risks', 'avg' => 4.63],
                ['prompt' => '3. Adequate information and time for deliberation', 'avg' => 4.50],
                ['prompt' => '4. Encourages participation and constructive challenge', 'avg' => 4.75],
                ['prompt' => '5. Manages dominant behaviour constructively', 'avg' => 4.63],
                ['prompt' => '6. Appropriate Chair–CEO boundary', 'avg' => 4.75],
                ['prompt' => '7. Clear decisions, actions and follow-up', 'avg' => 4.50],
                ['prompt' => '8. Supports induction, succession and renewal', 'avg' => 4.38],
                ['prompt' => '9. Effective Board–Committee alignment', 'avg' => 4.63],
                ['prompt' => '10. Leads evaluation openly and tracks actions', 'avg' => 4.68],
            ],
            'director_dossiers' => [
                ['slug' => 'adebayo-adeyemi', 'name' => 'Dr. A. Adeyemi', 'role' => 'INED', 'mean' => 4.30],
                ['slug' => 'bisi-okafor', 'name' => 'Mrs. B. Okafor', 'role' => 'NED', 'mean' => 3.80],
                ['slug' => 'musa-danjuma', 'name' => 'Alhaji M. Danjuma', 'role' => 'INED • Audit Chair', 'mean' => 4.60],
                ['slug' => 'funmi-williams', 'name' => 'Justice F. Williams', 'role' => 'SID • Gov/HR Chair', 'mean' => 4.70],
                ['slug' => 'tunde-bakare', 'name' => 'Engr. T. Bakare', 'role' => 'NED', 'mean' => 4.20],
            ],
            'action_plan' => [
                ['finding' => 'Executive & CEO Succession Depth', 'action' => 'Formalize emergency and medium-term succession charter.', 'owner' => 'Gov & HR Committee Chair', 'timeline' => 'Q1 2027', 'status' => 'stage_2', 'status_label' => 'In Progress'],
                ['finding' => 'Board Pack Lead-Time SLA', 'action' => 'Enforce 7-day pre-meeting digital upload with executive summary.', 'owner' => 'Company Secretary & CEO', 'timeline' => 'Jan 2027', 'status' => 'completed', 'status_label' => 'Adopted'],
                ['finding' => 'Cyber & Tech Resilience Review', 'action' => 'Add semi-annual IT/Cyber stress-test to Board workplan.', 'owner' => 'Audit & Risk Chair', 'timeline' => 'Q2 2027', 'status' => 'pending', 'status_label' => 'Scheduled'],
            ],
            'trainings' => [
                ['quarter' => 'Q1 2027', 'program' => 'Enterprise Risk & Financial Scrutiny for NEDs', 'rationale' => 'Closes perception gaps on technical risk pack interrogation.', 'audience' => 'All Non-Executive Directors'],
                ['quarter' => 'Q2 2027', 'program' => 'Cybersecurity, AI Governance & Digital Logistics', 'rationale' => 'Top training request from Board Effectiveness open-ended reflections.', 'audience' => 'Full Board & ExCo'],
                ['quarter' => 'Q3 2027', 'program' => 'NCCG 2018 & Sustainability / ESG Disclosure Standards', 'rationale' => 'Keeps governance and non-financial reporting oversight current.', 'audience' => 'Audit/Risk & Gov Committees'],
            ],
        ];
        return view('account.reports.index', compact('reportsData'));
    })->name('reports.index');

    // Company Secretary: Appraisal Cycles & Deadlines
    Route::get('/cycles', function () {
        $initialCycles = [
            ['title' => '2026 Annual Board Evaluation', 'cadence' => 'Annual', 'period_label' => 'FY 2026 (Jan – Dec 2026)', 'start_date' => '2026-12-10', 'stage1_deadline' => '2027-01-12', 'stage2_deadline' => '2027-01-22', 'stage3_deadline' => '2027-01-30', 'scoring_mode' => 'Blind / Independent', 'reminder_rule' => '7d, 3d & 24h before deadline', 'status' => 'Active', 'completion' => 68, 'participants' => '9 Directors • 4 Committees', 'forms_enabled' => ['Individual Self-Assessment', 'Committee Chair Review', 'Board Chair Final Rating', 'Board Effectiveness (18 Qs)']],
            ['title' => 'Q1 2027 Board Pulse Review', 'cadence' => 'Quarterly', 'period_label' => 'Q1 2027 (Jan – Mar 2027)', 'start_date' => '2027-03-25', 'stage1_deadline' => '2027-04-05', 'stage2_deadline' => '2027-04-10', 'stage3_deadline' => '2027-04-15', 'scoring_mode' => 'Blind / Independent', 'reminder_rule' => 'Every Monday & Thursday', 'status' => 'Draft', 'completion' => 0, 'participants' => '9 Directors • 4 Committees', 'forms_enabled' => ['Individual Self-Assessment', 'Committee Chair Review', 'Board Chair Final Rating']],
            ['title' => 'Mid-Year 2026 Committee Check-In', 'cadence' => 'Ad-Hoc', 'period_label' => 'July 2026 Special Review', 'start_date' => '2026-07-01', 'stage1_deadline' => '2026-07-10', 'stage2_deadline' => '2026-07-15', 'stage3_deadline' => '2026-07-20', 'scoring_mode' => 'Visible Prior Scores', 'reminder_rule' => '7d, 3d & 24h before deadline', 'status' => 'Closed', 'completion' => 100, 'participants' => '8 Directors • 4 Committees', 'forms_enabled' => ['Committee Effectiveness (10 Qs)', 'Committee Chair Review']],
        ];
        return view('account.cycles.index', compact('initialCycles'));
    })->name('cycles.index');

    // Company Secretary: Questionnaires & Rating Question Builder (Unified 3-Tier + Cycle Linking)
    Route::get('/questionnaires', function () {
        $availableCycles = [
            ['title' => '2026 Annual Board Evaluation', 'status' => 'Active'],
            ['title' => 'Q1 2027 Board Pulse Review', 'status' => 'Draft'],
            ['title' => 'Mid-Year 2026 Committee Check-In', 'status' => 'Closed'],
        ];

        $initialTemplates = [
            [
                'key' => 'director_360',
                'short_title' => '1. Individual Director 360° Appraisal',
                'full_title' => 'Unified 3-Tier Director Appraisal (Stage 1 Self → Stage 2 Comm. Chair → Stage 3 Board Chair)',
                'stage_target' => '3-Tier Individual Appraisal',
                'confidentiality' => 'Compared 1-to-1 across Self, Committee Chair(s), and Board Chairman',
                'is_unified_3tier' => true,
                'assigned_cycles' => ['2026 Annual Board Evaluation', 'Q1 2027 Board Pulse Review'],
                'questions' => [
                    [
                        'text' => 'I understand the Company\'s business model, strategy, risk profile and governance framework.',
                        'stage2_text' => 'Demonstrates a good understanding of the Committee\'s mandate, responsibilities and workplan.',
                        'stage3_text' => 'Demonstrates relevant knowledge and understanding of the Company\'s business and industry.',
                        'competency' => 'Strategic Knowledge',
                        'type' => 'rating_1_5',
                        'required' => true,
                        'active' => true,
                    ],
                    [
                        'text' => 'I prepare adequately for Board and committee meetings.',
                        'stage2_text' => 'Adequately prepares for meetings by reviewing Committee papers and relevant documents.',
                        'stage3_text' => 'Adequately prepares for meetings by reviewing Board papers and relevant documents.',
                        'competency' => 'Meeting Preparation',
                        'type' => 'rating_1_5',
                        'required' => true,
                        'active' => true,
                    ],
                    [
                        'text' => 'I attend meetings regularly and participate actively and constructively.',
                        'stage2_text' => 'Attends Committee meetings regularly and punctually, contributing constructively.',
                        'stage3_text' => 'Attends Board meetings regularly and punctually, participating actively.',
                        'competency' => 'Attendance & Participation',
                        'type' => 'rating_1_5',
                        'required' => true,
                        'active' => true,
                    ],
                    [
                        'text' => 'I exercise independent judgement and raise difficult issues where necessary.',
                        'stage2_text' => 'Exercises sound judgment and independent thinking in considering issues before the Committee.',
                        'stage3_text' => 'Exercises sound judgment and independent thinking in Board deliberations.',
                        'competency' => 'Independent Judgement',
                        'type' => 'rating_1_5',
                        'required' => true,
                        'active' => true,
                    ],
                    [
                        'text' => 'I understand and manage actual, potential and perceived conflicts of interest.',
                        'stage2_text' => '',
                        'stage3_text' => 'Demonstrates an understanding of fiduciary duties and corporate governance responsibilities.',
                        'competency' => 'Fiduciary & Governance',
                        'type' => 'rating_1_5',
                        'required' => true,
                        'active' => true,
                    ],
                    [
                        'text' => 'I follow through on responsibilities and assigned actions.',
                        'stage2_text' => 'Follows up on Committee decisions, recommendations and assigned responsibilities.',
                        'stage3_text' => '',
                        'competency' => 'Action Follow-Up',
                        'type' => 'rating_1_5',
                        'required' => true,
                        'active' => true,
                    ],
                    [
                        'text' => 'Key strengths, areas requiring improvement, and recommended training',
                        'stage2_text' => '',
                        'stage3_text' => '',
                        'competency' => 'Qualitative Feedback',
                        'type' => 'open_text',
                        'required' => true,
                        'active' => true,
                    ],
                ],
            ],
            [
                'key' => 'board_effectiveness',
                'short_title' => '2. Board Effectiveness Survey',
                'full_title' => 'Collective Board Effectiveness Questionnaire (18 Qs + 4 Open)',
                'stage_target' => 'Collective Board Survey',
                'confidentiality' => 'Strictly anonymized & aggregated into Board Effectiveness Report',
                'is_unified_3tier' => false,
                'assigned_cycles' => ['2026 Annual Board Evaluation'],
                'questions' => [
                    ['text' => 'The Board has a clear understanding of the Company\'s purpose, strategic direction and key objectives.', 'competency' => 'Purpose & Strategy', 'type' => 'rating_1_5', 'required' => true, 'active' => true, 'stage2_text' => '', 'stage3_text' => ''],
                    ['text' => 'The Board effectively oversees enterprise risk management, internal control, compliance and assurance.', 'competency' => 'Risk & Internal Control', 'type' => 'rating_1_5', 'required' => true, 'active' => true, 'stage2_text' => '', 'stage3_text' => ''],
                    ['text' => 'What single change would most improve the Board\'s effectiveness?', 'competency' => 'Open Reflection', 'type' => 'open_text', 'required' => true, 'active' => true, 'stage2_text' => '', 'stage3_text' => ''],
                ],
            ],
            [
                'key' => 'committee_effectiveness',
                'short_title' => '3. Committee Effectiveness Survey',
                'full_title' => 'Standing Committee Effectiveness Questionnaire (10 Qs)',
                'stage_target' => 'Committee Survey',
                'confidentiality' => 'Anonymized & aggregated per Standing Committee',
                'is_unified_3tier' => false,
                'assigned_cycles' => ['2026 Annual Board Evaluation', 'Mid-Year 2026 Committee Check-In'],
                'questions' => [
                    ['text' => 'The Committee has a clear mandate, approved terms of reference and annual workplan.', 'competency' => 'Mandate & Workplan', 'type' => 'rating_1_5', 'required' => true, 'active' => true, 'stage2_text' => '', 'stage3_text' => ''],
                    ['text' => 'The Committee scrutinises management proposals, risks, assumptions and assurance reports effectively.', 'competency' => 'Risk Scrutiny', 'type' => 'rating_1_5', 'required' => true, 'active' => true, 'stage2_text' => '', 'stage3_text' => ''],
                ],
            ],
            [
                'key' => 'chairman_effectiveness',
                'short_title' => '4. Chairman Effectiveness Survey',
                'full_title' => 'Upward Board Chairman Effectiveness Questionnaire (10 Qs)',
                'stage_target' => 'Upward Peer Leadership',
                'confidentiality' => 'Strictly anonymized; reviewed by Gov/HR Chair & Company Secretary',
                'is_unified_3tier' => false,
                'assigned_cycles' => ['2026 Annual Board Evaluation'],
                'questions' => [
                    ['text' => 'Provides effective leadership and promotes collective responsibility.', 'competency' => 'Board Leadership', 'type' => 'rating_1_5', 'required' => true, 'active' => true, 'stage2_text' => '', 'stage3_text' => ''],
                    ['text' => 'Maintains an appropriate relationship with the CEO and preserves role boundaries.', 'competency' => 'Chair–CEO Boundary', 'type' => 'rating_1_5', 'required' => true, 'active' => true, 'stage2_text' => '', 'stage3_text' => ''],
                ],
            ],
        ];
        return view('account.questionnaires.index', compact('initialTemplates', 'availableCycles'));
    })->name('questionnaires.index');

    // Company Secretary: Standing Committees & Chairmanship Management
    Route::get('/committees', function () {
        $initialCommittees = [
            [
                'code' => 'COM-001',
                'name' => 'Audit & Enterprise Risk Committee',
                'short_name' => 'Audit & Risk',
                'type' => 'Standing Committee',
                'chair_name' => 'Alhaji M. Danjuma (FCA)',
                'mandate' => 'Financial reporting integrity, internal audit assurance, cybersecurity, and enterprise risk controls.',
                'members_count' => 4,
                'status' => 'Active',
            ],
            [
                'code' => 'COM-002',
                'name' => 'Governance, Nomination & HR Committee',
                'short_name' => 'Gov & HR',
                'type' => 'Standing Committee',
                'chair_name' => 'Justice (Rtd.) Funmi Williams',
                'mandate' => 'Board composition, succession planning, executive remuneration, and annual Board evaluation oversight.',
                'members_count' => 3,
                'status' => 'Active',
            ],
            [
                'code' => 'COM-003',
                'name' => 'Finance & Strategy Committee',
                'short_name' => 'Finance',
                'type' => 'Standing Committee',
                'chair_name' => 'Chief Kola Balogun',
                'mandate' => 'Capital allocation, annual budgets, major investment reviews, and long-term corporate strategy.',
                'members_count' => 4,
                'status' => 'Active',
            ],
            [
                'code' => 'COM-004',
                'name' => 'Technology & Operations Committee',
                'short_name' => 'Tech & Ops',
                'type' => 'Standing Committee',
                'chair_name' => 'Dr. Adebayo Adeyemi',
                'mandate' => 'Digital logistics infrastructure, cloud migration governance, and operational resilience.',
                'members_count' => 3,
                'status' => 'Active',
            ],
        ];

        $availableDirectors = [
            'Alhaji M. Danjuma (FCA)',
            'Justice (Rtd.) Funmi Williams',
            'Chief Kola Balogun',
            'Dr. Adebayo Adeyemi',
            'Mrs. Bisi Okafor',
            'Engr. Tunde Bakare',
            'Mr. Chidi Nwosu',
        ];

        return view('account.committees.index', compact('initialCommittees', 'availableDirectors'));
    })->name('committees.index');

    // Company Secretary: Board Members, Roles & Add Member Form
    Route::prefix('members')->name('members.')->group(function () {
        Route::get('/', function () {
            $initialCommittees = [
                ['name' => 'Audit & Enterprise Risk Committee', 'short_name' => 'Audit & Risk'],
                ['name' => 'Governance, Nomination & HR Committee', 'short_name' => 'Gov & HR'],
                ['name' => 'Finance & Strategy Committee', 'short_name' => 'Finance'],
                ['name' => 'Technology & Operations Committee', 'short_name' => 'Tech & Ops'],
            ];
            $initialMembers = [
                ['member_id' => 'BRD-001', 'name' => 'Chief A. Ogunlesi', 'email' => 'a.ogunlesi@courierplus-board.com', 'phone' => '+234 803 000 2026', 'board_classification' => 'Board Chairman (NED)', 'portal_role' => 'Board Chairman', 'committees' => [], 'chaired_committees' => [], 'appointed' => 'Mar 14, 2021', 'status' => 'Active'],
                ['member_id' => 'BRD-002', 'name' => 'Justice F. Williams', 'email' => 'f.williams@courierplus-board.com', 'phone' => '+234 802 310 4401', 'board_classification' => 'Senior Independent Director', 'portal_role' => 'Committee Chairman', 'committees' => ['Gov & HR'], 'chaired_committees' => ['Gov & HR'], 'appointed' => 'Jan 10, 2022', 'status' => 'Active'],
                ['member_id' => 'BRD-003', 'name' => 'Alhaji M. Danjuma', 'email' => 'm.danjuma@courierplus-board.com', 'phone' => '+234 809 555 1180', 'board_classification' => 'Independent NED', 'portal_role' => 'Committee Chairman', 'committees' => ['Audit & Risk', 'Finance'], 'chaired_committees' => ['Audit & Risk'], 'appointed' => 'Jun 01, 2022', 'status' => 'Active'],
                ['member_id' => 'BRD-004', 'name' => 'Dr. A. Adeyemi', 'email' => 'a.adeyemi@courierplus-board.com', 'phone' => '+234 803 712 8899', 'board_classification' => 'Independent NED', 'portal_role' => 'Committee Chairman', 'committees' => ['Audit & Risk', 'Gov & HR', 'Tech & Ops'], 'chaired_committees' => ['Tech & Ops'], 'appointed' => 'Feb 15, 2023', 'status' => 'Active'],
                ['member_id' => 'BRD-005', 'name' => 'Mrs. B. Okafor', 'email' => 'b.okafor@courierplus-board.com', 'phone' => '+234 805 400 7712', 'board_classification' => 'Non-Executive Director', 'portal_role' => 'Director', 'committees' => ['Gov & HR', 'Finance'], 'chaired_committees' => [], 'appointed' => 'Sep 01, 2023', 'status' => 'Active'],
                ['member_id' => 'BRD-006', 'name' => 'Engr. T. Bakare', 'email' => 't.bakare@courierplus-board.com', 'phone' => '+234 806 220 9934', 'board_classification' => 'Non-Executive Director', 'portal_role' => 'Director', 'committees' => ['Audit & Risk'], 'chaired_committees' => [], 'appointed' => 'Jan 20, 2024', 'status' => 'Active'],
                ['member_id' => 'BRD-007', 'name' => 'Mr. C. Nwosu', 'email' => 'c.nwosu@courierplus-ng.com', 'phone' => '+234 803 900 1001', 'board_classification' => 'Managing Director / CEO', 'portal_role' => 'Director', 'committees' => ['Finance', 'Tech & Ops'], 'chaired_committees' => [], 'appointed' => 'Aug 01, 2020', 'status' => 'Active'],
                ['member_id' => 'SEC-001', 'name' => 'Barr. Y. Adebisi (FCIS)', 'email' => 'cosec@courierplus-ng.com', 'phone' => '+234 803 444 9090', 'board_classification' => 'Company Secretary', 'portal_role' => 'Company Secretary', 'committees' => [], 'chaired_committees' => [], 'appointed' => 'Jan 15, 2021', 'status' => 'Active'],
            ];
            return view('account.members.index', compact('initialMembers', 'initialCommittees'));
        })->name('index');

        Route::view('/create', 'account.members.create')->name('create');
    });

    // Security & Audit Trail
    Route::get('/audit', function () {
        $auditLogs = [
            ['time' => '2026-12-23 14:22:10', 'actor' => 'Barr. Y. Adebisi (Company Secretary)', 'event' => 'Toggled Governance Setting: Blind / Independent Scoring Mode ON', 'scope' => 'Global Policy', 'status' => 'completed', 'status_label' => 'Verified'],
            ['time' => '2026-12-23 11:05:44', 'actor' => 'Anonymous Peer Token #8F2A', 'event' => 'Submitted Chairman Effectiveness Questionnaire (Zero-Identity Hash)', 'scope' => 'Strictly Anonymized', 'status' => 'anonymized', 'status_label' => 'Anonymized'],
            ['time' => '2026-12-22 17:48:09', 'actor' => 'Chief A. Ogunlesi (Board Chairman)', 'event' => 'Finalized Stage 3 Appraisal for Dr. A. Adeyemi', 'scope' => '3-Tier Confidential', 'status' => 'completed', 'status_label' => 'Signed Off'],
            ['time' => '2026-12-22 09:15:31', 'actor' => 'Alhaji M. Danjuma (Audit Chair)', 'event' => 'Auto-bypassed Stage 2 self-review; routed straight to Board Chairman', 'scope' => 'Loop Protection', 'status' => 'bypassed', 'status_label' => 'Rule Enforced'],
        ];
        return view('account.audit.index', compact('auditLogs'));
    })->name('audit.index');

    // General Governance Settings
    Route::view('/settings', 'account.settings.index')->name('settings.index');

    // Notifications Center
    Route::get('/notifications', function () {
        $initialNotifications = [
            ['id' => 1, 'category' => 'Appraisal', 'title' => 'Stage 1 Submitted: Mrs. Bisi Okafor', 'body' => 'Self-Assessment completed and routed to Governance & HR Committee Chairman for Stage 2 rating.', 'time' => '12 mins ago', 'unread' => true, 'tone' => 'blue', 'url' => route('account.committee-reviews.evaluate', ['director' => 'bisi-okafor'])],
            ['id' => 2, 'category' => 'Appraisal', 'title' => 'Ready for Stage 3 Sign-Off: Dr. A. Adeyemi', 'body' => 'Audit & Risk Committee Chairs finalized Stage 2 reviews. Ready for Board Chairman final appraisal.', 'time' => '1 hour ago', 'unread' => true, 'tone' => 'purple', 'url' => route('account.board-chairman.evaluate', ['director' => 'adebayo-adeyemi'])],
            ['id' => 3, 'category' => 'Alert', 'title' => 'Perception Gap (-1.40 pts) Flagged', 'body' => 'Variance of -1.40 pts detected between Self-Rating (4.80) and Board Chair Rating (3.40) for Mrs. B. Okafor.', 'time' => '3 hours ago', 'unread' => true, 'tone' => 'rose', 'url' => route('account.matrix.director', ['director' => 'bisi-okafor'])],
            ['id' => 4, 'category' => 'Deadline', 'title' => 'Stage 1 Submission Reminder (2 Directors Pending)', 'body' => 'Automated reminder scheduled 72 hours before the Jan 12 Stage 1 deadline for 2 remaining draft submissions.', 'time' => 'Yesterday • 4:15 PM', 'unread' => false, 'tone' => 'emerald', 'url' => route('account.cycles.index')],
            ['id' => 5, 'category' => 'Governance', 'title' => '2026 Annual Board Evaluation Cycle Launched', 'body' => 'Blind / Independent Scoring Mode active; 9 Directors and 4 Standing Committees invited via magic-link.', 'time' => 'Dec 22, 2026 • 9:00 AM', 'unread' => false, 'tone' => 'blue', 'url' => route('account.audit.index')],
        ];
        return view('account.notifications.index', compact('initialNotifications'));
    })->name('notifications.index');

    // Director Profile
    Route::get('/profile', function () {
        $directorProfile = [
            'initials' => 'AO',
            'name' => 'Chief A. Ogunlesi',
            'position' => 'Chairman of the Board (Non-Executive)',
            'appointed' => '14 March 2021',
            'classification' => 'Non-Executive Board Chairman',
            'attendance' => '4 / 4 Meetings (100%)',
            'email' => 'a.ogunlesi@courierplus-board.com',
            'phone' => '+234 803 000 2026',
        ];
        return view('account.profile.index', compact('directorProfile'));
    })->name('profile.index');
});
