@extends('layouts.app')

@section('title', 'Standing Committees & Chairmanship')

@section('content')
    @include('account.committees.components.partial', [
        'initialCommittees' => $initialCommittees,
        'availableDirectors' => $availableDirectors,
    ])
@endsection
