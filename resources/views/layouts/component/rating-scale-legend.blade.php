<div x-data="{ open: true }" class="bg-white rounded-xl border border-slate-200/90 p-4 mb-5">
    <div class="flex items-center justify-between cursor-pointer" @click="open = !open">
        <div class="flex items-center gap-2.5">
            <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-[#10379B] text-xs font-bold">1 – 5 / N/A</span>
            <h3 class="text-xs sm:text-sm font-semibold text-slate-900">Standard NCCG 2018 Rating Scale</h3>
        </div>
        <button type="button" class="text-xs font-medium text-slate-500 hover:text-slate-800" x-text="open ? 'Hide' : 'Show'"></button>
    </div>

    <div x-show="open" x-transition class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 mt-3.5 pt-3.5 border-t border-slate-100">
        <div class="p-2.5 rounded-lg bg-rose-50/70 border border-rose-100">
            <div class="text-xs font-bold text-rose-700">1 — Poor</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Significantly below expectations</div>
        </div>
        <div class="p-2.5 rounded-lg bg-orange-50/70 border border-orange-100">
            <div class="text-xs font-bold text-orange-700">2 — Needs Imp.</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Falls below in key areas</div>
        </div>
        <div class="p-2.5 rounded-lg bg-amber-50/70 border border-amber-100">
            <div class="text-xs font-bold text-amber-800">3 — Satisfactory</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Meets required expectations</div>
        </div>
        <div class="p-2.5 rounded-lg bg-blue-50/70 border border-blue-100">
            <div class="text-xs font-bold text-[#10379B]">4 — Good</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Exceeds in most areas</div>
        </div>
        <div class="p-2.5 rounded-lg bg-emerald-50/70 border border-emerald-100">
            <div class="text-xs font-bold text-emerald-700">5 — Excellent</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Consistently exceeds</div>
        </div>
        <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200">
            <div class="text-xs font-bold text-slate-700">N/A</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Insufficient basis</div>
        </div>
    </div>
</div>
