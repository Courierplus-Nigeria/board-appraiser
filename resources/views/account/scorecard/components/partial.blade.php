<div class="bg-blue-50/70 border border-blue-200/80 rounded-xl p-4 mb-6 flex items-center justify-between gap-4">
    <div>
        <div class="text-xs font-bold text-[#10379B]">Private Director Feedback Card</div>
        <p class="text-xs text-slate-600 mt-0.5">Visible exclusively to you, the Chairman of the Board, Governance &amp; HR Committee Chair, and Company Secretary.</p>
    </div>
    @include('layouts.component.status-badge', ['status' => 'aligned', 'label' => 'Signed Off'])
</div>

@include('account.matrix.components.competency-breakdown', ['profile' => $profile])
