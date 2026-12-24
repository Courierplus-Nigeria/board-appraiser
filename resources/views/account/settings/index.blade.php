@extends('layouts.app')

@section('title', 'General Governance Settings')

@section('content')
    @component('layouts.component.page-header', [
        'title' => 'General Settings & Governance Policies',
        'subtitle' => 'Switch between Blind Rating and Visible Previous-Stage Rating mode, and configure multi-committee aggregation, Chairman loop protection, and confidentiality.',
    ])
        @slot('actions')
            <button type="button" @click="notify('All Governance Policy Settings saved!')"
                    class="px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">
                Save Policy Settings
            </button>
        @endslot
    @endcomponent

    @include('account.settings.components.partial')
@endsection
