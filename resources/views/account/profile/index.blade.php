@extends('layouts.app')

@section('title', 'My Director Profile')

@section('content')
    @component('layouts.component.page-header', [
        'title' => 'My Director Profile',
        'subtitle' => 'Review your Board mandate, committee memberships, and secure OTP login preferences.',
    ])
    @endcomponent

    @include('account.profile.components.partial', ['directorProfile' => $directorProfile])
@endsection
