@extends('layouts.app')

@section('title', 'Commission Cycles')
@section('page-title', 'Commissions & Matching Cycles')

@section('content')
<div class="space-y-6">

    <!-- Top Action Card for Running Cycle -->
    <div class="p-6 rounded-3xl bg-slate-900 text-white shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-brand-400">Calculation Engine</span>
            <h3 class="text-xl font-bold mt-0.5">Binary Matching Calculation Cycle</h3>
            <p class="text-xs text-slate-400 mt-1">Calculates matched pairs, updates carry forward, applies daily caps, and settles to member Income Wallets.</p>
        </div>

        <form action="{{ route('admin.commissions.run-cycle') }}" method="POST" class="flex items-center gap-3">
            @csrf
            <input type="date" name="cycle_date" value="{{ date('Y-m-d') }}"
                   class="px-3 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs font-mono text-white outline-none">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-lg shadow-brand-500/25 flex items-center gap-2 whitespace-nowrap">
                <i class="fa-solid fa-play"></i> Execute Cycle Now
            </button>
        </form>
    </div>

    <!-- Stats Banner -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
            <span class="text-xs font-bold uppercase text-slate-400">Total Settled Commissions</span>
            <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1">@currency($totalSettled)</div>
        </div>
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
            <span class="text-xs font-bold uppercase text-slate-400">Commissions Settled Today</span>
            <div class="text-2xl font-black text-brand-600 dark:text-brand-400 mt-1">@currency($todaySettled)</div>
        </div>
    </div>

    <!-- Commissions Table -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-base text-slate-900 dark:text-white">Commission Transaction Ledger ({{ $commissions->total() }})</h3>
        </div>

        @if($commissions->isEmpty())
            <p class="text-xs text-slate-400 py-12 text-center">No commission records generated yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 uppercase font-bold text-slate-400">
                        <tr>
                            <th class="px-4 py-3 rounded-l-xl">Recipient Member</th>
                            <th class="px-4 py-3">Commission Type</th>
                            <th class="px-4 py-3">Source Member / Cycle</th>
                            <th class="px-4 py-3">Matched BV (L/R)</th>
                            <th class="px-4 py-3">Amount</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 rounded-r-xl">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($commissions as $comm)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40">
                                <td class="px-4 py-3.5">
                                    <a href="{{ route('admin.members.show', $comm->member_id) }}" class="font-bold text-slate-900 dark:text-white hover:text-brand-600">
                                        {{ $comm->member->user->name }}
                                    </a>
                                    <p class="text-[10px] font-mono text-slate-400">{{ $comm->member->member_code }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $comm->commission_type === 'binary_matching' ? 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950/50 dark:text-indigo-300' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300' }}">
                                        {{ str_replace('_', ' ', $comm->commission_type) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-slate-600 dark:text-slate-400 font-mono">
                                    {{ $comm->sourceMember ? $comm->sourceMember->member_code : ($comm->calculation_cycle ?? 'N/A') }}
                                </td>
                                <td class="px-4 py-3.5 font-mono">
                                    @if($comm->commission_type === 'binary_matching')
                                        <span class="text-emerald-600 font-bold">{{ number_format($comm->matched_bv_left, 0) }}</span> /
                                        <span class="text-cyan-600 font-bold">{{ number_format($comm->matched_bv_right, 0) }}</span>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 font-black text-sm text-emerald-600 dark:text-emerald-400">
                                    +@currency($comm->amount)
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $comm->status === 'settled' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $comm->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-slate-400 font-mono">
                                    {{ $comm->created_at->format('M d, Y H:i') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $commissions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
