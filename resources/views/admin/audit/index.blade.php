@extends('layouts.app')

@section('title', 'Audit Logs')
@section('page-title', 'Security & Financial Audit Trail')

@section('content')
<div class="space-y-6">

    <!-- Search / Filter -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <form action="{{ route('admin.audit.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Search Actor / IP / Action</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Search query..."
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Filter Action</label>
                <select name="action" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                    <option value="">All Actions</option>
                    @foreach($actions as $act)
                        <option value="{{ $act }}" {{ $action === $act ? 'selected' : '' }}>{{ str_replace('_', ' ', $act) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md">
                    Filter Logs
                </button>
                <a href="{{ route('admin.audit.index') }}" class="px-3 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold text-xs">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        @if($logs->isEmpty())
            <p class="text-xs text-slate-400 py-12 text-center">No audit log records found.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 uppercase font-bold text-slate-400">
                        <tr>
                            <th class="px-4 py-3 rounded-l-xl">Action</th>
                            <th class="px-4 py-3">Actor</th>
                            <th class="px-4 py-3">Auditable Entity</th>
                            <th class="px-4 py-3">IP Address</th>
                            <th class="px-4 py-3">Payload (Diff)</th>
                            <th class="px-4 py-3 rounded-r-xl">Timestamp</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($logs as $log)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40">
                                <td class="px-4 py-3.5">
                                    <span class="px-2 py-0.5 rounded font-mono font-bold uppercase text-[10px] bg-brand-50 text-brand-700 dark:bg-brand-950/40 dark:text-brand-300">
                                        {{ str_replace('_', ' ', $log->action) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 font-bold text-slate-800 dark:text-slate-200">
                                    {{ $log->actor_name ?? 'System' }}
                                </td>
                                <td class="px-4 py-3.5 font-mono text-[11px] text-slate-500">
                                    {{ class_basename($log->auditable_type ?? 'N/A') }} #{{ $log->auditable_id ?? '—' }}
                                </td>
                                <td class="px-4 py-3.5 font-mono text-slate-400">
                                    {{ $log->ip_address ?? '127.0.0.1' }}
                                </td>
                                <td class="px-4 py-3.5 font-mono text-[10px] text-slate-500 max-w-xs truncate">
                                    @if($log->new_values)
                                        {{ json_encode($log->new_values) }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-slate-400 font-mono">
                                    {{ $log->created_at->format('M d, Y H:i:s') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
