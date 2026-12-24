@extends('layouts.app')

@section('title', '10-Competency Breakdown — ' . $profile['name'])

@section('content')
    @component('layouts.component.page-header', [
        'backUrl' => route('account.matrix.index'),
        'breadcrumbParent' => 'At-a-Glance Board Matrix',
        'breadcrumbCurrent' => $profile['name'],
        'title' => $profile['name'] . ' — 360° Competency Breakdown',
        'subtitle' => $profile['role'] . ' • Attendance: ' . $profile['attendance'] . ' • Committees: ' . implode(', ', $profile['committees']),
    ])
        @slot('actions')
            <button type="button" @click="notify('Downloading Individual Director Feedback Dossier PDF...')"
                    class="px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">
                Download Feedback PDF
            </button>
        @endslot
    @endcomponent

    @include('account.matrix.components.competency-breakdown', ['profile' => $profile])
@endsection
