@extends('layouts.app')

@section('title', '6 Governance Deliverables & Reports')

@section('content')
    @component('layouts.component.page-header', [
        'title' => '6 Governance Deliverables',
        'subtitle' => 'Official NCCG 2018 Board Evaluation outputs: Board Effectiveness, Committee Reports, Anonymized Chairman Review, Individual Dossiers, Action Plan & Training.',
    ])
        @slot('actions')
            <button type="button" @click="notify('Generating Master 2026 Board Pack PDF...')"
                    class="px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">
                Export Complete Board Pack
            </button>
        @endslot
    @endcomponent

    @include('account.reports.components.partial', ['reportsData' => $reportsData])
@endsection
