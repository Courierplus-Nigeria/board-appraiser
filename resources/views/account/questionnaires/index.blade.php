@extends('layouts.app')

@section('title', 'Questionnaires & Rating Question Builder')

@section('content')
    @include('account.questionnaires.components.partial', [
        'initialTemplates' => $initialTemplates,
        'availableCycles' => $availableCycles,
    ])
@endsection
