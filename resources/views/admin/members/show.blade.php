@extends('layouts.app')

@section('title', 'Member Profile Inspector')
@section('page-title', 'Member: ' . $member->member_code)

@section('content')
<div class="space-y-6">

    <!-- Top Identity Header -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-brand-100 dark:bg-brand-950/80 text-brand-600 font-black text-2xl flex items-center justify-center">
                {{ strtoupper(substr($member->user->name, 0, 1)) }}
            </div>
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $member->user->name }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $member->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                        {{ $member->status }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-300">
                        {{ $member->package?->name ?? 'Free Tier' }}
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-1">
                    Member Code: <span class="font-mono font-bold text-slate-700 dark:text-slate-300">{{ $member->member_code }}</span> &bull; 
                    Username: <span class="font-mono text-slate-700 dark:text-slate-300">{{ $member->user->username }}</span> &bull; 
                    Joined: {{ $member->joining_date->format('M d, Y') }}
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.genealogy.index', ['root' => $member->member_code]) }}" class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md">
                <i class="fa-solid fa-sitemap mr-1"></i> View Tree Node
            </a>
        </div>
    </div>

    <!-- Binary Volume Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
            <p class="text-xs font-bold uppercase text-slate-400">Left Total BV</p>
            <p class="text-xl font-black text-emerald-600 mt-1">{{ number_format($member->binaryPosition?->total_left_bv ?? 0, 2) }}</p>
            <p class="text-[11px] text-slate-400">Carry: {{ number_format($member->binaryPosition?->carry_forward_left ?? 0, 2) }} BV</p>
        </div>
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
            <p class="text-xs font-bold uppercase text-slate-400">Right Total BV</p>
            <p class="text-xl font-black text-cyan-600 mt-1">{{ number_format($member->binaryPosition?->total_right_bv ?? 0, 2) }}</p>
            <p class="text-[11px] text-slate-400">Carry: {{ number_format($member->binaryPosition?->carry_forward_right ?? 0, 2) }} BV</p>
        </div>
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
            <p class="text-xs font-bold uppercase text-slate-400">Lifetime Matched BV</p>
            <p class="text-xl font-black text-brand-600 mt-1">{{ number_format($member->binaryPosition?->lifetime_matched_bv ?? 0, 2) }}</p>
            <p class="text-[11px] text-slate-400">Rank: {{ $member->rank?->name ?? 'Member' }}</p>
        </div>
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
            <p class="text-xs font-bold uppercase text-slate-400">Lifetime Earnings</p>
            <p class="text-xl font-black text-amber-600 mt-1">@currency($member->total_earned)</p>
            <p class="text-[11px] text-slate-400">Withdrawn: @currency($member->total_withdrawn)</p>
        </div>
    </div>

    <!-- Management Controls Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Status Modifier Form -->
        <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
            <h3 class="font-bold text-base text-slate-900 dark:text-white mb-4">Account Status Management</h3>
            <form action="{{ route('admin.members.status', $member->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Set Account Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-bold outline-none">
                        <option value="active" {{ $member->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $member->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ $member->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                        <option value="blocked" {{ $member->status === 'blocked' ? 'selected' : '' }}>Blocked</option>
                        <option value="terminated" {{ $member->status === 'terminated' ? 'selected' : '' }}>Terminated</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Reason / Note for Audit Log</label>
                    <input type="text" name="reason" placeholder="Admin justification for compliance log"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                </div>
                <button type="submit" class="py-2.5 px-4 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs">
                    Update Member Status
                </button>
            </form>
        </div>

        <!-- Manual Wallet Balance Adjustment Form -->
        <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
            <h3 class="font-bold text-base text-slate-900 dark:text-white mb-4">Manual Wallet Adjustment (Audited)</h3>
            <form action="{{ route('admin.members.wallet-adjust', $member->id) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Target Wallet</label>
                        <select name="wallet_type" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-bold outline-none">
                            <option value="main">Main Wallet ({{ format_currency($member->getWallet('main')->balance) }})</option>
                            <option value="income">Income Wallet ({{ format_currency($member->getWallet('income')->balance) }})</option>
                            <option value="fund">Fund Wallet ({{ format_currency($member->getWallet('fund')->balance) }})</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Action</label>
                        <select name="action" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-bold outline-none">
                            <option value="credit">Credit (Add Funds)</option>
                            <option value="debit">Debit (Deduct Funds)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Amount ({{ $currencySymbol }})</label>
                    <input type="number" step="0.01" min="0.01" name="amount" required placeholder="100.00"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-bold outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Audit Trail Reason (Mandatory)</label>
                    <input type="text" name="reason" required placeholder="e.g. Compensation correction / bonus settlement"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                </div>

                <button type="submit" class="py-2.5 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md">
                    Execute Balance Adjustment
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
