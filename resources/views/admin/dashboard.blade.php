@extends('layouts.app')

@section('title', 'Admin Executive Control')
@section('page-title', 'Executive Overview')

@section('content')
<div class="space-y-6">

    <!-- Top Admin Action Bar with Green Gradient Glow -->
    <div class="p-6 rounded-3xl bg-slate-900/90 border border-slate-800 text-white flex flex-col md:flex-row md:items-center justify-between gap-6 shadow-2xl backdrop-blur-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-500/10 rounded-full filter blur-2xl pointer-events-none"></div>

        <div>
            <div class="flex items-center gap-2 text-emerald-400 font-bold text-xs uppercase tracking-wider">
                <i class="fa-solid fa-shield-halved"></i> Master Control Panel
            </div>
            <h2 class="text-2xl font-black mt-1">Tohila Central Control</h2>
            <p class="text-xs text-slate-400 mt-1">Real-time network health, compensation liability, and system performance</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Manual Trigger Matching Cycle -->
            <form action="{{ route('admin.commissions.run-cycle') }}" method="POST">
                @csrf
                <button type="submit" class="px-5 py-2.5 rounded-xl green-gradient-bg hover:opacity-95 text-white font-bold text-xs green-gradient-glow transition-all flex items-center gap-2 shadow-lg">
                    <i class="fa-solid fa-play"></i> Run Matching Cycle Now
                </button>
            </form>

            <a href="{{ route('admin.withdrawals.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs border border-slate-700 transition-all">
                Pending Payouts ({{ $pendingWithdrawalsCount }})
            </a>
            <a href="{{ route('admin.kyc.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs border border-slate-700 transition-all">
                Pending KYC ({{ $pendingKycCount }})
            </a>
        </div>
    </div>

    <!-- Executive KPI Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Members -->
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between text-slate-500 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider">Network Members</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                    <i class="fa-solid fa-users text-sm"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-slate-900 dark:text-white">
                {{ number_format($totalMembers) }}
            </div>
            <p class="text-xs text-emerald-600 dark:text-emerald-400 mt-1 font-bold">{{ $activeMembers }} Active ({{ $newRegistrationsToday }} Joined Today)</p>
        </div>

        <!-- Total Sales Revenue -->
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between text-slate-500 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider">Gross Sales</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold text-sm">
                    {{ $currencySymbol }}
                </div>
            </div>
            <div class="text-2xl font-black text-slate-900 dark:text-white">
                @currency($totalSales)
            </div>
            <p class="text-xs text-slate-400 mt-1">Total System Volume: {{ number_format($totalBv, 0) }} BV</p>
        </div>

        <!-- Total Commissions Distributed -->
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between text-slate-500 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider">Commissions Paid</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/40 text-amber-600 flex items-center justify-center">
                    <i class="fa-solid fa-hand-holding-dollar text-sm"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-amber-600 dark:text-amber-400">
                @currency($totalCommissions)
            </div>
            <p class="text-xs text-slate-400 mt-1">Binary: @currency($totalBinaryMatching) &bull; Direct: @currency($totalDirectCommission)</p>
        </div>

        <!-- Wallet Liabilities -->
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between text-slate-500 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider">Wallet Liabilities</span>
                <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-950/40 text-teal-600 flex items-center justify-center">
                    <i class="fa-solid fa-vault text-sm"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-slate-900 dark:text-white">
                @currency($totalWalletLiabilities)
            </div>
            <p class="text-xs text-slate-400 mt-1">Pending Payouts: @currency($pendingWithdrawalsAmount)</p>
        </div>
    </div>

    <!-- Tables Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Registrations -->
        <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base text-slate-900 dark:text-white">Recent Member Registrations</h3>
                <a href="{{ route('admin.members.index') }}" class="text-xs font-bold text-emerald-600 hover:underline">View All Members</a>
            </div>

            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($recentMembers as $m)
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-emerald-50 dark:bg-emerald-950/80 text-emerald-600 font-bold flex items-center justify-center text-xs">
                                {{ strtoupper(substr($m->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <a href="{{ route('admin.members.show', $m->id) }}" class="text-xs font-bold text-slate-900 dark:text-white hover:text-emerald-600 transition-colors">
                                    {{ $m->user->name }}
                                </a>
                                <p class="text-[10px] font-mono text-slate-400">{{ $m->member_code }} &bull; Sponsor: {{ $m->sponsor?->member_code ?? 'None' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                                {{ $m->package?->name ?? 'Free Tier' }}
                            </span>
                            <span class="block text-[10px] text-slate-400 font-mono">{{ $m->created_at->format('M d, H:i') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Audit Log Trail -->
        <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base text-slate-900 dark:text-white">Security & Financial Audit Trail</h3>
                <a href="{{ route('admin.audit.index') }}" class="text-xs font-bold text-emerald-600 hover:underline">View Full Trail</a>
            </div>

            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($recentAuditLogs as $log)
                    <div class="py-2.5 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="font-bold text-slate-800 dark:text-slate-200 uppercase font-mono text-[11px]">{{ str_replace('_', ' ', $log->action) }}</span>
                        </div>
                        <div class="text-right text-slate-400 text-[11px]">
                            <span>{{ $log->actor_name }} &bull; {{ $log->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</div>
@endsection
