@extends('layouts.app')

@section('title', 'Executive Dashboard')

@section('content')
    @component('layouts.component.page-header', [
        'title' => 'Executive Overview',
        'subtitle' => 'Monitor 360° Board appraisal progress, committee reviews, and NCCG 2018 deliverables with ease.',
    ])
        @slot('actions')
            <a href="{{ route('account.cycles.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-50 transition">
                + New Appraisal Period
            </a>
            <a href="{{ route('account.reports.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Export Board Pack</span>
            </a>
        @endslot
    @endcomponent

    @include('account.dashboard.components.partial')
@endsection
