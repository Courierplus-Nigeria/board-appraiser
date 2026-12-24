@extends('layouts.app')

@section('title', 'Stage 3: Board Chairman Review')

@section('content')
    @component('layouts.component.page-header', [
        'title' => 'Board Chairman Review (Stage 3)',
        'subtitle' => 'Conduct final individual Board Member evaluations once Self-Assessments and Committee Chairman reviews are submitted.',
    ])
        @slot('actions')
            <a href="{{ route('account.matrix.index') }}"
               class="inline-flex items-center px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold transition">
                Open 360° Board Matrix &rarr;
            </a>
        @endslot
    @endcomponent

    @include('account.board-chairman.components.partial', ['directors' => $directors])
@endsection
