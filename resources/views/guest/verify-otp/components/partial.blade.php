<div class="w-full max-w-md bg-white rounded-2xl border border-slate-200/90 shadow-sm p-8">
    <a href="{{ route('guest.login') }}" class="inline-flex items-center gap-1 text-xs font-medium text-slate-500 hover:text-slate-800 mb-5">
        &lsaquo; Back to Sign In
    </a>

    <h2 class="text-xl font-bold text-slate-900">Enter 6-Digit Access Code</h2>
    <p class="text-xs text-slate-500 mt-1">We sent a one-time security code to <strong class="text-slate-700">a.ogunlesi@courierplus-board.com</strong>.</p>

    <div class="grid grid-cols-6 gap-2.5 my-6">
        @foreach(['4','8','2','9','1','0'] as $digit)
            <input type="text" maxlength="1" value="{{ $digit }}"
                   class="w-full h-12 text-center text-lg font-bold text-slate-900 rounded-lg border border-slate-200 focus:border-[#10379B] focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
        @endforeach
    </div>

    <a href="{{ route('account.dashboard') }}"
       class="w-full inline-flex items-center justify-center bg-[#10379B] hover:bg-[#0C2B7A] text-white font-semibold text-xs py-2.5 px-4 rounded-lg transition">
        Verify &amp; Open BoardEval &rarr;
    </a>

    <div class="mt-4 text-center text-xs text-slate-500">
        Didn't receive a code? <span class="text-[#10379B] font-semibold cursor-pointer hover:underline">Resend in 45s</span>
    </div>
</div>
