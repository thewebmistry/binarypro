@extends('layouts.app')

@section('title', 'Withdrawal Payouts')
@section('page-title', 'Withdrawal & Payout Desk')

@section('content')
<div class="space-y-6" x-data="{ 
    method: 'bank_transfer',
    amount: 100,
    feeRate: {{ $feePercent }},
    get fee() { return (this.amount * (this.feeRate / 100)).toFixed(2); },
    get payable() { return Math.max(0, this.amount - this.fee).toFixed(2); }
}">

    <!-- Top Grid: Request Form + Balance Card -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Available Balance Card -->
        <div class="p-6 rounded-3xl bg-gradient-to-br from-slate-900 to-indigo-950 text-white shadow-xl flex flex-col justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-indigo-300">Withdrawable Balance</span>
                <div class="text-4xl font-black text-white mt-2">
                    @currency($incomeWallet->balance)
                </div>
                <p class="text-xs text-slate-300 mt-2 leading-relaxed">
                    Commissions earned through binary pair matching and direct sponsor bonuses.
                </p>
            </div>

            <div class="pt-6 border-t border-slate-800/80 space-y-2 text-xs">
                <div class="flex justify-between text-slate-400">
                    <span>Min Withdrawal:</span>
                    <span class="font-bold text-white">@currency($minWithdrawal)</span>
                </div>
                <div class="flex justify-between text-slate-400">
                    <span>Max Payout:</span>
                    <span class="font-bold text-white">@currency($maxWithdrawal)</span>
                </div>
                <div class="flex justify-between text-slate-400">
                    <span>Processing Fee:</span>
                    <span class="font-bold text-white">{{ $feePercent }}%</span>
                </div>
            </div>
        </div>

        <!-- Request Payout Form -->
        <div class="lg:col-span-2 p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
            <h3 class="font-bold text-base text-slate-900 dark:text-white mb-4">Request New Payout</h3>

            <form action="{{ route('member.withdrawals.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Withdrawal Amount ({{ $currencySymbol }})</label>
                        <input type="number" step="0.01" min="{{ $minWithdrawal }}" max="{{ min($maxWithdrawal, $incomeWallet->balance) }}"
                               name="amount" x-model.number="amount" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm font-bold outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Payout Method</label>
                        <select name="payout_method" x-model="method" required
                                class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm font-bold outline-none">
                            <option value="bank_transfer">Bank Wire Transfer</option>
                            <option value="crypto_usdt">Crypto (USDT TRC20 / ERC20)</option>
                            <option value="upi">UPI / Instant Pay</option>
                            <option value="manual">Manual Settlement</option>
                        </select>
                    </div>
                </div>

                <!-- Dynamic Payout Fields -->
                <!-- Bank Transfer -->
                <div x-show="method === 'bank_transfer'" class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-800">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Account Holder Name</label>
                        <input type="text" name="account_name" placeholder="John Doe" class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Account Number / IBAN</label>
                        <input type="text" name="account_number" placeholder="1234567890" class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Bank Name</label>
                        <input type="text" name="bank_name" placeholder="State Bank / Chase" class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">IFSC / SWIFT Code</label>
                        <input type="text" name="ifsc_swift" placeholder="SBIN0001234" class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                    </div>
                </div>

                <!-- Crypto -->
                <div x-show="method === 'crypto_usdt'" class="space-y-3 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-800">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">USDT Wallet Address</label>
                        <input type="text" name="crypto_address" placeholder="T..." class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-mono outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Network</label>
                        <select name="crypto_network" class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                            <option value="TRC20">TRON (TRC20)</option>
                            <option value="BEP20">Binance Smart Chain (BEP20)</option>
                            <option value="ERC20">Ethereum (ERC20)</option>
                        </select>
                    </div>
                </div>

                <!-- UPI -->
                <div x-show="method === 'upi'" class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-800">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">UPI ID / VPA</label>
                    <input type="text" name="upi_id" placeholder="username@okhdfcbank" class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                </div>

                <!-- Live Fee Calculation Summary -->
                <div class="p-4 rounded-2xl bg-indigo-50/50 dark:bg-indigo-950/30 border border-indigo-100 dark:border-indigo-900/50 flex items-center justify-between text-xs font-bold">
                    <div>
                        <span class="text-slate-500">Gross: {{ $currencySymbol }}<span x-text="amount"></span></span>
                        <span class="text-slate-400 mx-2">&bull;</span>
                        <span class="text-rose-500">Fee ({{ $feePercent }}%): {{ $currencySymbol }}<span x-text="fee"></span></span>
                    </div>
                    <div class="text-brand-600 dark:text-brand-400 text-sm font-extrabold">
                        Net Payable: {{ $currencySymbol }}<span x-text="payable"></span>
                    </div>
                </div>

                <button type="submit" :disabled="amount > {{ $incomeWallet->balance }} || amount < {{ $minWithdrawal }}"
                        class="w-full py-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 disabled:opacity-50 text-white font-bold text-sm shadow-md transition-all">
                    Submit Withdrawal Request
                </button>
            </form>
        </div>
    </div>

    <!-- Payout History Table -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <h3 class="font-bold text-base text-slate-900 dark:text-white mb-4">Payout Requests History</h3>

        @if($withdrawals->isEmpty())
            <div class="py-12 text-center text-slate-400">
                <i class="fa-solid fa-money-bill-transfer text-4xl mb-3"></i>
                <p class="text-sm">No payout requests submitted yet.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 uppercase font-bold text-slate-400">
                        <tr>
                            <th class="px-4 py-3 rounded-l-xl">Reference</th>
                            <th class="px-4 py-3">Method</th>
                            <th class="px-4 py-3">Requested / Fee</th>
                            <th class="px-4 py-3">Payable</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 rounded-r-xl">Requested Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($withdrawals as $w)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40">
                                <td class="px-4 py-3.5 font-mono font-bold text-slate-700 dark:text-slate-300">
                                    {{ substr($w->uuid, 0, 8) }}...
                                    @if($w->transaction_reference)
                                        <span class="block text-[10px] text-slate-400 font-mono">Ref: {{ $w->transaction_reference }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 uppercase font-semibold text-slate-600 dark:text-slate-400">
                                    {{ str_replace('_', ' ', $w->payout_method) }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="font-bold text-slate-800 dark:text-slate-200">@currency($w->amount)</span>
                                    <span class="text-rose-500 block text-[10px]">Fee: -@currency($w->fee)</span>
                                </td>
                                <td class="px-4 py-3.5 font-extrabold text-sm text-emerald-600 dark:text-emerald-400">
                                    @currency($w->payable_amount)
                                </td>
                                <td class="px-4 py-3.5">
                                    @php
                                        $badgeClasses = match($w->status) {
                                            'paid' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300',
                                            'approved', 'processing' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950/50 dark:text-indigo-300',
                                            'rejected' => 'bg-rose-100 text-rose-800 dark:bg-rose-950/50 dark:text-rose-300',
                                            default => 'bg-amber-100 text-amber-800 dark:bg-amber-950/50 dark:text-amber-300',
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $badgeClasses }}">
                                        {{ $w->status }}
                                    </span>
                                    @if($w->reject_reason)
                                        <span class="block text-[10px] text-rose-500 mt-0.5">{{ $w->reject_reason }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-slate-400 font-mono">
                                    {{ $w->requested_at->format('M d, Y H:i') }}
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

</div>
@endsection
