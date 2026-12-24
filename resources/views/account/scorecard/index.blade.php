@extends('layouts.app')

@section('title', 'My Personal Director Scorecard')

@section('content')
    @component('layouts.component.page-header', [
        'title' => 'My Personal Scorecard',
        'subtitle' => 'Your private side-by-side 360° evaluation summary (Self vs. Committee Chairman vs. Board Chairman). Peer ratings remain confidential.',
    ])
        @slot('actions')
            <button type="button" @click="notify('Downloading your confidential personal scorecard PDF...')"
                    class="px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">
                Download My Scorecard PDF
            </button>
        @endslot
    @endcomponent

    @include('account.scorecard.components.partial', ['profile' => $profile])
@endsection
