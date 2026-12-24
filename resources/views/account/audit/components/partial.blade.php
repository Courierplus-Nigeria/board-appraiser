<div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <h3 class="text-sm font-bold text-slate-900">Governance Activity Log</h3>
            <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-semibold">Live</span>
        </div>
        <span class="text-xs text-slate-400">Zero-identity hashing enforced on collective &amp; Chairman surveys</span>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
            <thead class="bg-[#F8FAFC] text-[11px] font-semibold text-slate-500">
                <tr>
                    <th class="px-5 py-3">Timestamp</th>
                    <th class="px-4 py-3">Actor / Role</th>
                    <th class="px-4 py-3">Event</th>
                    <th class="px-4 py-3">Confidentiality Scope</th>
                    <th class="px-5 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($auditLogs as $log)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-mono text-[11px] text-slate-500">{{ $log['time'] }}</td>
                        <td class="px-4 py-3.5 font-semibold text-slate-900">{{ $log['actor'] }}</td>
                        <td class="px-4 py-3.5 text-slate-600">{{ $log['event'] }}</td>
                        <td class="px-4 py-3.5 text-slate-500">{{ $log['scope'] }}</td>
                        <td class="px-5 py-3.5">
                            @include('layouts.component.status-badge', ['status' => $log['status'], 'label' => $log['status_label']])
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
