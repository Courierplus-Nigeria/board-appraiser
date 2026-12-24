@extends('layouts.app')

@section('title', $questionnaire['title'])

@section('content')
    @component('layouts.component.page-header', [
        'backUrl' => route('account.assessments.index'),
        'breadcrumbParent' => 'My Evaluations',
        'breadcrumbCurrent' => $questionnaire['title'],
        'title' => $questionnaire['title'],
        'subtitle' => $questionnaire['subtitle'],
    ])
    @endcomponent

    @include('layouts.component.rating-scale-legend')
    @include('account.assessments.components.questionnaire-form', ['questionnaire' => $questionnaire])
@endsection
