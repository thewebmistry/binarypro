@extends('layouts.app')

@section('title', 'Wallets & Financial Ledger')
@section('page-title', 'My Wallets & Transactions')

@section('content')
<div class="space-y-6" x-data="{ transferModal: false, convertModal: false }">

    <!-- Wallet Balances Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Main Wallet -->
        <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between text-slate-400 mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider">Main Wallet</span>
                    <i class="fa-solid fa-wallet text-brand-500"></i>
                </div>
                <div class="text-3xl font-black text-slate-900 dark:text-white">
                    @currency($mainWallet->balance)
                </div>
                <p class="text-xs text-slate-400 mt-1">General purpose account</p>
            </div>
            <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 flex gap-2">
                <button @click="convertModal = true" class="w-full py-2 px-3 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-xs font-bold text-slate-700 dark:text-slate-200">
                    <i class="fa-solid fa-arrows-rotate mr-1"></i> Convert
                </button>
            </div>
        </div>

        <!-- Income Wallet -->
        <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between text-slate-400 mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider">Income Wallet</span>
                    <i class="fa-solid fa-coins text-emerald-500"></i>
                </div>
                <div class="text-3xl font-black text-emerald-600 dark:text-emerald-400">
                    @currency($incomeWallet->balance)
                </div>
                <p class="text-xs text-slate-400 mt-1">Earned binary matching & sponsor commissions</p>
            </div>
            <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 flex gap-2">
                <a href="{{ route('member.withdrawals.index') }}" class="w-full py-2 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold text-center">
                    <i class="fa-solid fa-money-bill-transfer mr-1"></i> Request Payout
                </a>
            </div>
        </div>

        <!-- Fund Wallet -->
        <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between text-slate-400 mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider">Fund Wallet</span>
                    <i class="fa-solid fa-vault text-cyan-500"></i>
                </div>
                <div class="text-3xl font-black text-slate-900 dark:text-white">
                    @currency($fundWallet->balance)
                </div>
                <p class="text-xs text-slate-400 mt-1">Peer-to-peer transfers & E-PIN purchases</p>
            </div>
            <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 flex gap-2">
                <button @click="transferModal = true" class="w-full py-2 px-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold">
                    <i class="fa-solid fa-paper-plane mr-1"></i> Send Funds
                </button>
            </div>
        </div>
    </div>

    <!-- Ledger / Transaction History -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h3 class="font-bold text-lg text-slate-900 dark:text-white">Financial Transactions Ledger</h3>
                <p class="text-xs text-slate-400 mt-0.5">Immutable double-entry audit records</p>
            </div>
            
            <div class="flex items-center gap-2">
                <a href="{{ route('member.wallets.index') }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ !$type ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                    All Wallets
                </a>
                <a href="{{ route('member.wallets.index', ['wallet_type' => 'main']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $type === 'main' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                    Main
                </a>
                <a href="{{ route('member.wallets.index', ['wallet_type' => 'income']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $type === 'income' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                    Income
                </a>
                <a href="{{ route('member.wallets.index', ['wallet_type' => 'fund']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $type === 'fund' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                    Fund
                </a>
            </div>
        </div>

        @if($transactions->isEmpty())
            <div class="py-12 text-center text-slate-400">
                <i class="fa-solid fa-receipt text-4xl mb-3"></i>
                <p class="text-sm">No transaction records found.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 uppercase font-bold text-slate-400">
                        <tr>
                            <th class="px-4 py-3 rounded-l-xl">TX UUID</th>
                            <th class="px-4 py-3">Wallet</th>
                            <th class="px-4 py-3">Category / Description</th>
                            <th class="px-4 py-3">Amount</th>
                            <th class="px-4 py-3">Before / After</th>
                            <th class="px-4 py-3 rounded-r-xl">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($transactions as $tx)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="px-4 py-3.5 font-mono text-[10px] text-slate-400">
                                    {{ substr($tx->uuid, 0, 8) }}...
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                        {{ $tx->wallet->type }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-bold text-slate-800 dark:text-slate-200">{{ $tx->description }}</p>
                                    <p class="text-[10px] text-slate-400 uppercase font-mono">{{ str_replace('_', ' ', $tx->category) }}</p>
                                </td>
                                <td class="px-4 py-3.5 font-black text-sm {{ $tx->type === 'credit' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $tx->type === 'credit' ? '+' : '-' }}@currency($tx->amount)
                                </td>
                                <td class="px-4 py-3.5 text-[11px] font-mono text-slate-400">
                                    @currency($tx->balance_before) &rarr; <span class="text-slate-700 dark:text-slate-200 font-bold">@currency($tx->balance_after)</span>
                                </td>
                                <td class="px-4 py-3.5 text-slate-400 font-mono text-[11px]">
                                    {{ $tx->created_at->format('M d, Y H:i') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>

    <!-- P2P Transfer Modal -->
    <div x-show="transferModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div @click.away="transferModal = false" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 w-full max-w-md shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base text-slate-900 dark:text-white">Send Funds to Member</h3>
                <button @click="transferModal = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <form action="{{ route('member.wallets.transfer') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Recipient Member Code / Username</label>
                    <input type="text" name="recipient_code" required placeholder="e.g. BP-100002 or username"
                           class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Amount (Available: {{ format_currency($fundWallet->balance) }})</label>
                    <input type="number" step="0.01" min="1" max="{{ $fundWallet->balance }}" name="amount" required placeholder="50.00"
                           class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Security Transaction PIN</label>
                    <input type="password" name="pin" maxlength="6" placeholder="Enter PIN"
                           class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Remarks (Optional)</label>
                    <input type="text" name="remarks" placeholder="Gift / Payout"
                           class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm outline-none">
                </div>
                <div class="pt-2">
                    <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm">
                        Confirm & Send Funds
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Convert Modal -->
    <div x-show="convertModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div @click.away="convertModal = false" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 w-full max-w-md shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base text-slate-900 dark:text-white">Convert Wallet Funds</h3>
                <button @click="convertModal = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <form action="{{ route('member.wallets.convert') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Source Wallet</label>
                    <select name="from_wallet" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm outline-none">
                        <option value="income">Income Wallet ({{ format_currency($incomeWallet->balance) }})</option>
                        <option value="main">Main Wallet ({{ format_currency($mainWallet->balance) }})</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Destination Wallet</label>
                    <select name="to_wallet" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm outline-none">
                        <option value="fund">Fund Wallet</option>
                        <option value="main">Main Wallet</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Amount ({{ $currencySymbol }})</label>
                    <input type="number" step="0.01" min="1" name="amount" required placeholder="50.00"
                           class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm outline-none">
                </div>
                <div class="pt-2">
                    <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm">
                        Execute Conversion
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
