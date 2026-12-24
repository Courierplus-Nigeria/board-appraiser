@extends('layouts.app')

@section('title', 'Stage 1: My Evaluations')

@section('content')
    @component('layouts.component.page-header', [
        'title' => 'My Evaluations (Stage 1)',
        'subtitle' => 'Complete your Individual Self-Assessment alongside anonymized Board, Committee, and Chairman Effectiveness surveys.',
    ])
        @slot('actions')
            <a href="{{ route('account.assessments.show', ['form' => 'self']) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold transition">
                Resume Self-Assessment &rarr;
            </a>
        @endslot
    @endcomponent

    @include('account.assessments.components.partial')
@endsection
