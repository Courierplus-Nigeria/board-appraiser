@extends('layouts.app')

@section('title', 'Security & Confidentiality Audit Trail')

@section('content')
    @component('layouts.component.page-header', [
        'title' => 'Security & Audit Trail',
        'subtitle' => 'Immutable governance log tracking evaluation launches, anonymized submissions, policy changes, and report exports.',
    ])
        @slot('actions')
            <button type="button" @click="notify('Exporting Audit Trail CSV for NCCG compliance archive...')"
                    class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">
                Export Audit Log
            </button>
        @endslot
    @endcomponent

    @include('account.audit.components.partial', ['auditLogs' => $auditLogs])
@endsection
