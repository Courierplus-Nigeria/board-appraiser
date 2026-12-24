@extends('layouts.app')

@section('title', 'At-a-Glance 360° Board Matrix')

@section('content')
    @component('layouts.component.page-header', [
        'title' => 'At-a-Glance Board Matrix',
        'subtitle' => 'Compare Director Self-Ratings (Stage 1), Committee Chairman Ratings (Stage 2), Board Chairman Final Ratings (Stage 3), and Perception Gaps side-by-side.',
    ])
        @slot('actions')
            <button type="button" @click="notify('Exporting 360° Board Matrix CSV/PDF...')"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">
                Export Matrix
            </button>
            <a href="{{ route('account.reports.index') }}"
               class="inline-flex items-center px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">
                6 Deliverables &rarr;
            </a>
        @endslot
    @endcomponent

    @include('account.matrix.components.partial', ['matrixRows' => $matrixRows, 'personalDirector' => $personalDirector])
@endsection
