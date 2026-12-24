@php
    $subtitle = $subtitle ?? null;
    $backUrl = $backUrl ?? null;
    $breadcrumbParent = $breadcrumbParent ?? null;
    $breadcrumbCurrent = $breadcrumbCurrent ?? null;
@endphp

<div class="mb-6">
    @if($backUrl || $breadcrumbParent)
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-3">
            @if($backUrl)
                <a href="{{ $backUrl }}" class="inline-flex items-center gap-1 font-medium text-slate-600 hover:text-slate-900">
                    &lsaquo; Go Back
                </a>
                <span class="text-slate-300">|</span>
            @endif
            @if($breadcrumbParent)
                <span>{{ $breadcrumbParent }}</span>
                <span class="text-slate-300">&rsaquo;</span>
                <span class="font-semibold text-[#10379B]">{{ $breadcrumbCurrent ?? $title }}</span>
            @endif
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">{{ $title }}</h1>
            @if($subtitle)
                <p class="text-xs sm:text-[13px] text-slate-500 mt-1 max-w-3xl">{{ $subtitle }}</p>
            @endif
        </div>
        @if(isset($actions))
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                {{ $actions }}
            </div>
        @endif
    </div>
</div>
