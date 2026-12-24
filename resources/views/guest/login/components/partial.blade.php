<div x-data="{ tab: 'magic', email: 'a.ogunlesi@courierplus-board.com' }"
     class="w-full max-w-md bg-white rounded-2xl border border-slate-200/90 shadow-sm p-8">
    <div class="mb-6">
        <div class="text-xs font-semibold text-[#10379B] mb-1">CourierPlus Board Secretariat</div>
        <h2 class="text-xl font-bold text-slate-900">Sign in to BoardEval</h2>
        <p class="text-xs text-slate-500 mt-1">Select passwordless 6-digit OTP (recommended for Directors) or email credentials.</p>
    </div>

    <div class="grid grid-cols-2 gap-1 p-1 rounded-lg bg-slate-100 mb-6">
        <button type="button" @click="tab = 'magic'"
                :class="tab === 'magic' ? 'bg-white text-slate-900 shadow-2xs font-semibold' : 'text-slate-500 font-medium'"
                class="py-2 rounded-md text-xs transition">
            Magic Link / OTP
        </button>
        <button type="button" @click="tab = 'password'"
                :class="tab === 'password' ? 'bg-white text-slate-900 shadow-2xs font-semibold' : 'text-slate-500 font-medium'"
                class="py-2 rounded-md text-xs transition">
            Email &amp; Password
        </button>
    </div>

    <div x-show="tab === 'magic'" class="space-y-4">
        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1.5">Official Board Email</label>
            <input type="email" x-model="email"
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-[#10379B]">
        </div>
        <div class="p-3 rounded-lg bg-blue-50/70 border border-blue-100 text-xs text-slate-600 leading-relaxed">
            A 6-digit verification code will be sent to your registered Board email and mobile phone.
        </div>
        <a href="{{ route('guest.verify-otp') }}"
           class="w-full inline-flex items-center justify-center gap-2 bg-[#10379B] hover:bg-[#0C2B7A] text-white font-semibold text-xs py-2.5 px-4 rounded-lg transition">
            <span>Send 6-Digit Access Code</span>
            <span>&rarr;</span>
        </a>
    </div>

    <div x-show="tab === 'password'" x-cloak class="space-y-4">
        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1.5">Email Address</label>
            <input type="email" x-model="email"
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-[#10379B]">
        </div>
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label class="block text-xs font-medium text-slate-700">Password</label>
                <span class="text-xs text-[#10379B] font-medium cursor-pointer hover:underline">Forgot password?</span>
            </div>
            <input type="password" value="••••••••••••"
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-[#10379B]">
        </div>
        <a href="{{ route('account.dashboard') }}"
           class="w-full inline-flex items-center justify-center bg-[#10379B] hover:bg-[#0C2B7A] text-white font-semibold text-xs py-2.5 px-4 rounded-lg transition">
            Sign In to Workspace
        </a>
    </div>

    <div class="mt-7 pt-5 border-t border-slate-100">
        <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider text-center mb-2.5">Quick Role Preview Entry</div>
        <div class="grid grid-cols-2 gap-2">
            <a href="{{ route('account.dashboard') }}" onclick="localStorage.setItem('ba_preview_role','board_chair')"
               class="text-center py-2 px-3 rounded-lg border border-slate-200 hover:bg-blue-50 hover:border-blue-200 text-xs font-medium text-slate-700 transition">
                Board Chairman
            </a>
            <a href="{{ route('account.dashboard') }}" onclick="localStorage.setItem('ba_preview_role','cosec')"
               class="text-center py-2 px-3 rounded-lg border border-slate-200 hover:bg-blue-50 hover:border-blue-200 text-xs font-medium text-slate-700 transition">
                Company Secretary
            </a>
        </div>
    </div>
</div>
