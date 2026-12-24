@extends('layouts.app')

@section('title', '6 Governance Deliverables & Reports')

@section('content')
    @include('account.reports.components.partial', ['reportsData' => $reportsData])
@endsection
