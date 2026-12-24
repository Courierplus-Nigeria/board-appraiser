@extends('layouts.app')

@section('title', 'Add Board Member')

@section('content')
    @component('layouts.component.page-header', [
        'backUrl' => route('account.members.index'),
        'breadcrumbParent' => 'Board Members',
        'breadcrumbCurrent' => 'Add Board Member',
        'title' => 'Add Board Member',
    ])
    @endcomponent

    @include('account.members.components.create-form')
@endsection
