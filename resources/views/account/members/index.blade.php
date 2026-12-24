@extends('layouts.app')

@section('title', 'Board Members & Role Management')

@section('content')
    @component('layouts.component.page-header', [
        'title' => 'Board Members & Roles',
        'subtitle' => 'View and manage all Directors, Committee Chairmen, Board Chairman, and Secretariat users here.',
    ])
        @slot('actions')
            <button type="button" @click="notify('Import Board Roster CSV dialog triggered')"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">
                Import
            </button>
            <button type="button" @click="notify('Exporting Board Roster CSV...')"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">
                Export
            </button>
            <a href="{{ route('account.members.create') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white text-xs font-semibold">
                + Add Board Member
            </a>
        @endslot
    @endcomponent

    @include('account.members.components.partial', [
        'initialMembers' => $initialMembers,
        'initialCommittees' => $initialCommittees,
    ])
@endsection
