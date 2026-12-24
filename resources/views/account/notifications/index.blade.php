@extends('layouts.app')

@section('title', 'Notifications Center')

@section('content')
    @include('account.notifications.components.partial', ['initialNotifications' => $initialNotifications])
@endsection
