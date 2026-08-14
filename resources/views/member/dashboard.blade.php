@extends('layouts.app')

@section('title', 'Member Dashboard')
@section('page-title', 'Network Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Top Referral Link Bar -->
    <div class="p-4 sm:p-5 rounded-3xl bg-gradient-to-r from-brand-900 via-indigo-900 to-slate-900 text-white shadow-xl shadow-brand-900/10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-brand-600/30 border border-brand-500/30 flex items-center justify-center text-brand-300">
                <i class="fa-solid fa-share-nodes"></i>
            </div>
            <div>
                <span class="text-xs font-semibold text-brand-300">My Referral Sponsor Link</span>
                <p class="text-xs text-slate-300">Share your link to place new partners into your binary downline</p>
            </div>
        </div>

        <div class="flex items-center gap-2 bg-slate-950/60 p-1.5 rounded-2xl border border-white/10"
             x-data="{ copied: false, link: '{{ route('register', ['ref' => $member?->member_code ?? $user->username]) }}' }">
            <input type="text" readonly :value="link"
                   class="bg-transparent px-3 py-1 text-xs font-mono text-slate-200 outline-none w-48 sm:w-64">
            <button @click="navigator.clipboard.writeText(link); copied = true; setTimeout(() => copied = false, 2000)"
                    class="px-3.5 py-1.5 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-md transition-all flex items-center gap-1.5">
                <i class="fa-solid" :class="copied ? 'fa-check' : 'fa-copy'"></i>
                <span x-text="copied ? 'Copied!' : 'Copy'"></span>
            </button>
        </div>
    </div>

    <!-- Wallets Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Main Wallet -->
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm relative overflow-hidden group">
            <div class="flex items-center justify-between text-slate-500 dark:text-slate-400 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider">Main Wallet</span>
                <div class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-950/40 text-brand-600 dark:text-brand-400 flex items-center justify-center">
                    <i class="fa-solid fa-wallet text-sm"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-slate-900 dark:text-white">
                @currency($wallets['main']->balance ?? 0)
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Available for activation & internal transfer</p>
        </div>

        <!-- Income Wallet -->
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm relative overflow-hidden group">
            <div class="flex items-center justify-between text-slate-500 dark:text-slate-400 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider">Income Wallet</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                    <i class="fa-solid fa-coins text-sm"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400">
                @currency($wallets['income']->balance ?? 0)
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Total Binary & Referral Commissions</p>
        </div>

        <!-- Fund Wallet -->
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm relative overflow-hidden group">
            <div class="flex items-center justify-between text-slate-500 dark:text-slate-400 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider">Fund Wallet</span>
                <div class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-950/40 text-cyan-600 dark:text-cyan-400 flex items-center justify-center">
                    <i class="fa-solid fa-vault text-sm"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-slate-900 dark:text-white">
                @currency($wallets['fund']->balance ?? 0)
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Dedicated for peer transfers & E-PINs</p>
        </div>

        <!-- Total Earned -->
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm relative overflow-hidden group">
            <div class="flex items-center justify-between text-slate-500 dark:text-slate-400 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider">Lifetime Payout</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                    <i class="fa-solid fa-hand-holding-dollar text-sm"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-amber-600 dark:text-amber-400">
                @currency($member?->total_earned ?? 0)
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Withdrawn: @currency($member?->total_withdrawn ?? 0)</p>
        </div>
    </div>

    <!-- Binary Volume & Team Strength Card -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Leg Counter -->
        <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-indigo-500"></span>
                    <h3 class="font-bold text-sm text-slate-800 dark:text-slate-200">Left Team Volume</h3>
                </div>
                <span class="text-xs font-bold text-slate-400">{{ $binaryPosition?->left_count ?? 0 }} Members</span>
            </div>
            <div class="space-y-3">
                <div>
                    <span class="text-xs text-slate-400">Total Business Volume</span>
                    <div class="text-2xl font-black text-slate-900 dark:text-white">
                        {{ number_format($binaryPosition?->total_left_bv ?? 0, 2) }} <span class="text-xs font-bold text-brand-600">BV</span>
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex justify-between items-center text-xs">
                    <span class="text-slate-400">Carry Forward:</span>
                    <span class="font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($binaryPosition?->carry_forward_left ?? 0, 2) }} BV</span>
                </div>
            </div>
        </div>

        <!-- Binary Matching Summary -->
        <div class="p-6 rounded-3xl bg-gradient-to-br from-slate-900 to-indigo-950 text-white shadow-xl flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between text-indigo-300 text-xs font-bold uppercase tracking-wider mb-2">
                    <span>Matching Ratio 1:1</span>
                    <i class="fa-solid fa-scale-balanced"></i>
                </div>
                <h4 class="text-lg font-black">Lifetime Matched BV</h4>
                <div class="text-3xl font-black text-emerald-400 mt-2">
                    {{ number_format($binaryPosition?->lifetime_matched_bv ?? 0, 2) }} <span class="text-xs font-bold text-slate-300">BV</span>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800 text-xs text-slate-300 flex justify-between items-center">
                <span>Active Package:</span>
                <span class="font-bold text-brand-300">{{ $member?->package?->name ?? 'Free Tier' }}</span>
            </div>
        </div>

        <!-- Right Leg Counter -->
        <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-cyan-500"></span>
                    <h3 class="font-bold text-sm text-slate-800 dark:text-slate-200">Right Team Volume</h3>
                </div>
                <span class="text-xs font-bold text-slate-400">{{ $binaryPosition?->right_count ?? 0 }} Members</span>
            </div>
            <div class="space-y-3">
                <div>
                    <span class="text-xs text-slate-400">Total Business Volume</span>
                    <div class="text-2xl font-black text-slate-900 dark:text-white">
                        {{ number_format($binaryPosition?->total_right_bv ?? 0, 2) }} <span class="text-xs font-bold text-cyan-600">BV</span>
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex justify-between items-center text-xs">
                    <span class="text-slate-400">Carry Forward:</span>
                    <span class="font-bold text-cyan-600 dark:text-cyan-400">{{ number_format($binaryPosition?->carry_forward_right ?? 0, 2) }} BV</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Commissions -->
        <div class="lg:col-span-2 p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base text-slate-900 dark:text-white">Recent Commission Settlements</h3>
                <a href="{{ route('member.wallets.index') }}" class="text-xs font-bold text-brand-600 dark:text-brand-400 hover:underline">
                    View Ledger
                </a>
            </div>

            @if($recentCommissions->isEmpty())
                <div class="py-12 text-center text-slate-400">
                    <i class="fa-solid fa-receipt text-3xl mb-2"></i>
                    <p class="text-xs">No commission payouts yet. Build your binary legs to start earning!</p>
                </div>
            @else
                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($recentCommissions as $comm)
                        <div class="py-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-arrow-down-left"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-xs text-slate-800 dark:text-slate-200">
                                        {{ str_replace('_', ' ', ucwords($comm->commission_type)) }}
                                    </p>
                                    <p class="text-[10px] text-slate-400 font-mono">
                                        {{ $comm->created_at->format('M d, Y H:i') }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-black text-xs text-emerald-600 dark:text-emerald-400">
                                    +@currency($comm->amount)
                                </span>
                                <span class="block text-[10px] font-mono text-slate-400">{{ $comm->status }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Quick Actions & KYC status -->
        <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm space-y-4">
            <h3 class="font-bold text-base text-slate-900 dark:text-white">Account Status</h3>
            
            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200/60 dark:border-slate-800">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-500 dark:text-slate-400">KYC Verification:</span>
                    <span class="font-bold uppercase {{ $member?->isKycVerified() ? 'text-emerald-600' : 'text-amber-500' }}">
                        {{ $member?->kyc_status ?? 'Unverified' }}
                    </span>
                </div>
                @if(!$member?->isKycVerified())
                    <a href="{{ route('member.kyc.index') }}" class="mt-3 block text-center py-2 px-3 rounded-xl bg-amber-500/10 hover:bg-amber-500/20 text-amber-600 dark:text-amber-400 text-xs font-bold">
                        Upload KYC Documents
                    </a>
                @endif
            </div>

            <div class="space-y-2 pt-2">
                <a href="{{ route('member.genealogy.binary') }}" class="w-full flex items-center justify-between p-3 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-brand-50 hover:text-brand-600 dark:hover:bg-slate-700/50 text-xs font-bold text-slate-700 dark:text-slate-200 transition-colors">
                    <span class="flex items-center gap-2"><i class="fa-solid fa-sitemap text-brand-500"></i> Open Binary Tree</span>
                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                </a>
                <a href="{{ route('member.epins.index') }}" class="w-full flex items-center justify-between p-3 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-brand-50 hover:text-brand-600 dark:hover:bg-slate-700/50 text-xs font-bold text-slate-700 dark:text-slate-200 transition-colors">
                    <span class="flex items-center gap-2"><i class="fa-solid fa-key text-emerald-500"></i> Purchase E-PINs</span>
                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                </a>
                <a href="{{ route('member.withdrawals.index') }}" class="w-full flex items-center justify-between p-3 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-brand-50 hover:text-brand-600 dark:hover:bg-slate-700/50 text-xs font-bold text-slate-700 dark:text-slate-200 transition-colors">
                    <span class="flex items-center gap-2"><i class="fa-solid fa-money-bill-transfer text-amber-500"></i> Request Payout</span>
                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
