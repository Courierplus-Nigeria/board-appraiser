@extends('layouts.app')

@section('title', 'Evaluate Committee Member — ' . $evaluation['director']['name'])

@section('content')
    @component('layouts.component.page-header', [
        'backUrl' => route('account.committee-reviews.index'),
        'breadcrumbParent' => 'Committee Queue',
        'breadcrumbCurrent' => $evaluation['director']['name'],
        'title' => 'Evaluate ' . $evaluation['director']['name'],
        'subtitle' => $evaluation['committee_name'] . ' • Reviewer: ' . $evaluation['reviewer_name'],
    ])
        @slot('actions')
            <button type="button" @click="setBlindMode(!blindMode)"
                    class="px-3.5 py-2 rounded-lg border text-xs font-semibold transition"
                    :class="blindMode ? 'bg-blue-50 text-[#10379B] border-blue-200' : 'bg-amber-50 text-amber-800 border-amber-200'">
                <span x-text="blindMode ? 'Blind Mode (Reveal Self-Rating)' : 'Visible Mode (Hide Self-Rating)'"></span>
            </button>
        @endslot
    @endcomponent

    @include('layouts.component.rating-scale-legend')
    @include('account.committee-reviews.components.evaluation-form', ['evaluation' => $evaluation])
@endsection
