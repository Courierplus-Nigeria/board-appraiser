<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200/90 p-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-[#10379B] text-white font-bold text-lg flex items-center justify-center">
                {{ $directorProfile['initials'] }}
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">{{ $directorProfile['name'] }}</h3>
                <p class="text-xs font-medium text-[#10379B]">{{ $directorProfile['position'] }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Appointed: {{ $directorProfile['appointed'] }}</p>
            </div>
        </div>
        <div class="mt-5 pt-4 border-t border-slate-100 space-y-2.5 text-xs">
            <div class="flex justify-between"><span class="text-slate-500">Classification</span><span class="font-semibold text-slate-800">{{ $directorProfile['classification'] }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">2026 Attendance</span><span class="font-semibold text-emerald-600">{{ $directorProfile['attendance'] }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Conflict Filing</span><span class="font-semibold text-emerald-600">Up to Date</span></div>
        </div>
    </div>

    <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200/90 p-6 space-y-4 text-xs">
        <div class="border-l-2 border-[#10379B] pl-3">
            <h3 class="text-sm font-bold text-slate-900">Contact &amp; Verification Preferences</h3>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium text-slate-700 mb-1.5">Full Name</label>
                <input type="text" value="{{ $directorProfile['name'] }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1.5">Official Board Email</label>
                <input type="email" value="{{ $directorProfile['email'] }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1.5">Mobile OTP Phone</label>
                <input type="text" value="{{ $directorProfile['phone'] }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1.5">Preferred Sign-In</label>
                <select class="w-full rounded-lg border border-slate-200 px-3 py-2.5 bg-white">
                    <option>Passwordless Magic-Link + 6-Digit OTP</option>
                    <option>Email &amp; Password</option>
                </select>
            </div>
        </div>
        <div class="pt-2 flex justify-end">
            <button type="button" @click="notify('Profile preferences saved')" class="px-5 py-2.5 rounded-lg bg-[#10379B] hover:bg-[#0C2B7A] text-white font-semibold">
                Save Changes
            </button>
        </div>
    </div>
</div>
