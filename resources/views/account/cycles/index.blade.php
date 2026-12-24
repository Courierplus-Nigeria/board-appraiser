@extends('layouts.app')

@section('title', 'Appraisal Cycles & Deadlines')

@section('content')
    @include('account.cycles.components.partial', ['initialCycles' => $initialCycles])
@endsection
