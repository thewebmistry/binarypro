@extends('layouts.app')

@section('title', 'Withdrawals Desk')
@section('page-title', 'Withdrawals & Payout Approvals')

@section('content')
<div class="space-y-6" x-data="{ rejectModal: false, paidModal: false, activeId: null }">

    <!-- Filter Buttons -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-bold text-base text-slate-900 dark:text-white">Payout Requests Queue</h3>
            <p class="text-xs text-slate-400 mt-0.5">Approve, reject, and record bank/crypto transaction hashes</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.withdrawals.index', ['status' => 'requested']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $status === 'requested' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                Pending ({{ $pendingCount }})
            </a>
            <a href="{{ route('admin.withdrawals.index', ['status' => 'approved']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $status === 'approved' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                Approved ({{ $approvedCount }})
            </a>
            <a href="{{ route('admin.withdrawals.index', ['status' => 'paid']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $status === 'paid' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                Paid Payouts
            </a>
            <a href="{{ route('admin.withdrawals.index', ['status' => 'all']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $status === 'all' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                All
            </a>
        </div>
    </div>

    <!-- Withdrawals Table -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        @if($withdrawals->isEmpty())
            <p class="text-xs text-slate-400 py-12 text-center">No payout requests in this view.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 uppercase font-bold text-slate-400">
                        <tr>
                            <th class="px-4 py-3 rounded-l-xl">Member</th>
                            <th class="px-4 py-3">Method & Payout Details</th>
                            <th class="px-4 py-3">Gross / Fee</th>
                            <th class="px-4 py-3">Net Payable</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Requested</th>
                            <th class="px-4 py-3 rounded-r-xl text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($withdrawals as $w)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40">
                                <td class="px-4 py-3.5">
                                    <a href="{{ route('admin.members.show', $w->member_id) }}" class="font-bold text-slate-900 dark:text-white hover:text-brand-600">
                                        {{ $w->member->user->name }}
                                    </a>
                                    <p class="text-[10px] font-mono text-slate-400">{{ $w->member->member_code }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">
                                        {{ str_replace('_', ' ', $w->payout_method) }}
                                    </span>
                                    <div class="mt-1 text-[11px] font-mono text-slate-500">
                                        @if($w->payout_details)
                                            @foreach($w->payout_details as $k => $v)
                                                @if($v && $k !== 'method')
                                                    <span>{{ $k }}: {{ $v }} &bull; </span>
                                                @endif
                                            @endforeach
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="font-bold text-slate-800 dark:text-slate-200">@currency($w->amount)</span>
                                    <span class="text-rose-500 block text-[10px]">Fee: -@currency($w->fee)</span>
                                </td>
                                <td class="px-4 py-3.5 font-extrabold text-sm text-emerald-600 dark:text-emerald-400">
                                    @currency($w->payable_amount)
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $w->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($w->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $w->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-slate-400 font-mono">
                                    {{ $w->requested_at->format('M d, Y H:i') }}
                                </td>
                                <td class="px-4 py-3.5 text-right space-x-1 whitespace-nowrap">
                                    @if($w->status === 'requested')
                                        <form action="{{ route('admin.withdrawals.approve', $w->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px]">
                                                Approve
                                            </button>
                                        </form>
                                        <button @click="activeId = {{ $w->id }}; rejectModal = true" class="px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold text-[11px]">
                                            Reject
                                        </button>
                                    @elseif($w->status === 'approved')
                                        <button @click="activeId = {{ $w->id }}; paidModal = true" class="px-2.5 py-1 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-bold text-[11px]">
                                            Mark as Paid
                                        </button>
                                        <button @click="activeId = {{ $w->id }}; rejectModal = true" class="px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold text-[11px]">
                                            Reject
                                        </button>
                                    @else
                                        <span class="text-slate-400 font-mono text-[10px]">{{ $w->transaction_reference ?? 'Finalized' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $withdrawals->links() }}
            </div>
        @endif
    </div>

    <!-- Reject Modal -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div @click.away="rejectModal = false" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 w-full max-w-md shadow-2xl">
            <h3 class="font-bold text-base text-slate-900 dark:text-white mb-2">Reject Withdrawal & Refund</h3>
            <p class="text-xs text-slate-400 mb-4">The withdrawn amount will be immediately refunded back into the member's Income Wallet.</p>
            
            <form :action="'/admin/withdrawals/' + activeId + '/reject'" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Rejection Reason</label>
                    <input type="text" name="reason" required placeholder="e.g. Invalid bank details / KYC issue"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                </div>
                <div class="flex gap-2">
                    <button type="button" @click="rejectModal = false" class="w-1/2 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold text-xs">
                        Cancel
                    </button>
                    <button type="submit" class="w-1/2 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md">
                        Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Mark Paid Modal -->
    <div x-show="paidModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div @click.away="paidModal = false" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 w-full max-w-md shadow-2xl">
            <h3 class="font-bold text-base text-slate-900 dark:text-white mb-2">Record Settlement & Mark Paid</h3>
            <p class="text-xs text-slate-400 mb-4">Enter the bank reference number or crypto transaction hash.</p>
            
            <form :action="'/admin/withdrawals/' + activeId + '/paid'" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Transaction Reference / Hash</label>
                    <input type="text" name="transaction_reference" required placeholder="e.g. TXN-9847294829 or 0x..."
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-mono outline-none">
                </div>
                <div class="flex gap-2">
                    <button type="button" @click="paidModal = false" class="w-1/2 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold text-xs">
                        Cancel
                    </button>
                    <button type="submit" class="w-1/2 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md">
                        Mark as Paid
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
