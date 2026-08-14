@extends('layouts.app')

@section('title', 'Membership Packages')
@section('page-title', 'Packages & Team Upgrades')

@section('content')
<div class="space-y-8" x-data="{ purchaseModal: false, selectedPkg: null, paymentMethod: 'fund_wallet', epinCode: '', currencySymbol: '{{ $currencySymbol }}' }">

    <!-- Current Tier Banner -->
    <div class="p-6 rounded-3xl bg-slate-900 text-white flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-brand-400">Current Status</span>
            <h3 class="text-xl font-bold mt-0.5">Active Tier: {{ $member?->package?->name ?? 'Free Affiliate' }}</h3>
            <p class="text-xs text-slate-400">Personal BV: <span class="font-bold text-white">{{ $member?->personal_bv ?? 0 }}</span> &bull; Daily Binary Cap: <span class="font-bold text-emerald-400">@currency($member?->package?->daily_capping ?? 500)</span></p>
        </div>
        <div class="text-right">
            <span class="text-xs text-slate-400 block">Fund Wallet Balance</span>
            <span class="text-xl font-black text-white">@currency($fundWallet->balance)</span>
        </div>
    </div>

    <!-- Package Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($packages as $pkg)
            @php $isCurrent = ($member?->package_id === $pkg->id); @endphp
            <div class="rounded-3xl bg-white dark:bg-slate-900 border-2 {{ $isCurrent ? 'border-brand-600 shadow-brand-500/10' : 'border-slate-200 dark:border-slate-800' }} shadow-lg p-6 flex flex-col justify-between relative overflow-hidden">
                @if($isCurrent)
                    <div class="absolute top-4 right-4 px-2 py-0.5 rounded-full bg-brand-500 text-white font-bold text-[10px] uppercase">
                        Current
                    </div>
                @endif

                <div>
                    <h4 class="font-bold text-lg text-slate-900 dark:text-white">{{ $pkg->name }}</h4>
                    <p class="text-xs text-slate-400 mt-1 min-h-[32px]">{{ $pkg->description }}</p>

                    <div class="my-6">
                        <span class="text-3xl font-black text-slate-900 dark:text-white">@currency($pkg->price, 0)</span>
                        <span class="text-xs text-slate-400 block mt-1 font-bold text-brand-600 dark:text-brand-400">{{ $pkg->bv }} Business Volume (BV)</span>
                    </div>

                    <ul class="space-y-2.5 text-xs text-slate-600 dark:text-slate-300 mb-6">
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-emerald-500"></i>
                            <span>Daily Cap: <strong>@currency($pkg->daily_capping, 0)</strong></span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-emerald-500"></i>
                            <span>Direct Sponsor: <strong>{{ $pkg->direct_commission }}%</strong></span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-emerald-500"></i>
                            <span>Max Pairs: <strong>{{ $pkg->max_pairs_per_day }}/day</strong></span>
                        </li>
                        @if($pkg->features)
                            @foreach($pkg->features as $feat)
                                <li class="flex items-center gap-2 text-slate-400">
                                    <i class="fa-solid fa-star text-amber-400 text-[10px]"></i>
                                    <span>{{ $feat }}</span>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>

                <div>
                    @if($isCurrent)
                        <button disabled class="w-full py-3 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-400 font-bold text-xs cursor-default">
                            Active Tier
                        </button>
                    @else
                        <button @click="selectedPkg = {{ json_encode($pkg) }}; purchaseModal = true"
                                class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md transition-all">
                            Upgrade / Activate
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Purchase Modal -->
    <div x-show="purchaseModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div @click.away="purchaseModal = false" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 w-full max-w-md shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base text-slate-900 dark:text-white">Activate Package</h3>
                <button @click="purchaseModal = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <form action="{{ route('member.packages.purchase') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="package_id" :value="selectedPkg ? selectedPkg.id : ''">

                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-800">
                    <p class="text-xs text-slate-400">Selected Package:</p>
                    <p class="font-bold text-base text-slate-900 dark:text-white" x-text="selectedPkg ? selectedPkg.name : ''"></p>
                    <p class="text-sm font-black text-brand-600 mt-1" x-text="selectedPkg ? (currencySymbol + selectedPkg.price + ' (' + selectedPkg.bv + ' BV)') : ''"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Payment Method</label>
                    <select name="payment_method" x-model="paymentMethod" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm outline-none font-semibold">
                        <option value="fund_wallet">Fund Wallet ({{ format_currency($fundWallet->balance) }})</option>
                        <option value="epin">E-PIN Activation Code</option>
                    </select>
                </div>

                <div x-show="paymentMethod === 'epin'">
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">E-PIN Code</label>
                    <input type="text" name="epin_code" placeholder="EP-XXXX-XXXX-XXXX"
                           class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm font-mono outline-none">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-md">
                        Confirm Activation & Upgrade
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
