@extends('layouts.app')

@section('title', 'Stage 2: Committee Chairman Review Queue')

@section('content')
    @component('layouts.component.page-header', [
        'title' => 'Committee Queue (Stage 2)',
        'subtitle' => 'Evaluate each Director serving on your committee(s). Multi-committee directors receive parallel reviews; Committee Chairmen automatically bypass self-review.',
    ])
        @slot('actions')
            <button type="button" @click="setBlindMode(!blindMode)"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border text-xs font-semibold transition"
                    :class="blindMode ? 'bg-blue-50 text-[#10379B] border-blue-200' : 'bg-amber-50 text-amber-800 border-amber-200'">
                <span x-text="blindMode ? 'Blind Mode Active' : 'Prior Ratings Visible'"></span>
            </button>
        @endslot
    @endcomponent

    @include('account.committee-reviews.components.partial', ['committees' => $committees])
@endsection
