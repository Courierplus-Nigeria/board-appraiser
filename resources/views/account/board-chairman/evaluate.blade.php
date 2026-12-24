@extends('layouts.app')

@section('title', 'Final Rating — ' . $evaluation['director']['name'])

@section('content')
    @component('layouts.component.page-header', [
        'backUrl' => route('account.board-chairman.index'),
        'breadcrumbParent' => 'Board Chair Review',
        'breadcrumbCurrent' => $evaluation['director']['name'],
        'title' => 'Final Board Appraisal: ' . $evaluation['director']['name'],
        'subtitle' => $evaluation['director']['role'] . ' • Committees: ' . implode(', ', $evaluation['director']['committees']),
    ])
        @slot('actions')
            <button type="button" @click="setBlindMode(!blindMode)"
                    class="px-3.5 py-2 rounded-lg border text-xs font-semibold"
                    :class="blindMode ? 'bg-blue-50 text-[#10379B] border-blue-200' : 'bg-amber-50 text-amber-800 border-amber-200'">
                <span x-text="blindMode ? 'Blind Mode ON' : 'Prior Scores Visible'"></span>
            </button>
        @endslot
    @endcomponent

    @include('layouts.component.rating-scale-legend')
    @include('account.board-chairman.components.evaluation-form', ['evaluation' => $evaluation])
@endsection
