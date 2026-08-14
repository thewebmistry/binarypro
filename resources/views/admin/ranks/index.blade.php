@extends('layouts.app')

@section('title', 'Rank Management')
@section('page-title', 'Ranks & Leadership Rewards')

@section('content')
<div class="space-y-6" x-data="{ createModal: false }">

    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-bold text-base text-slate-900 dark:text-white">Rank Progression Hierarchy</h3>
            <p class="text-xs text-slate-400 mt-0.5">Configure volume criteria, direct referral requirements, and cash/gift bonuses</p>
        </div>

        <div class="flex items-center gap-3">
            <form action="{{ route('admin.ranks.evaluate') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs shadow-md flex items-center gap-1.5">
                    <i class="fa-solid fa-trophy"></i> Evaluate All Member Ranks
                </button>
            </form>
            <button @click="createModal = true" class="px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md">
                <i class="fa-solid fa-plus mr-1"></i> Add Rank Level
            </button>
        </div>
    </div>

    <!-- Ranks Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($ranks as $rank)
            <div class="rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 flex flex-col justify-between shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-amber-500/5 rounded-full -mr-6 -mt-6 pointer-events-none"></div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-50 dark:bg-amber-950/40 text-amber-600 text-xs font-bold font-mono">
                            Level {{ $rank->level }}
                        </span>
                        <span class="text-xs font-bold text-slate-400">{{ $rank->members_count }} Achievers</span>
                    </div>

                    <h4 class="font-bold text-lg text-slate-900 dark:text-white">{{ $rank->name }}</h4>
                    <p class="text-xs text-amber-600 dark:text-amber-400 font-bold mt-1">
                        Bonus: @currency($rank->bonus_amount)
                    </p>

                    <div class="space-y-2 text-xs text-slate-600 dark:text-slate-300 mt-4 border-t border-slate-100 dark:border-slate-800 pt-3">
                        <div class="flex justify-between">
                            <span>Left Leg BV:</span>
                            <span class="font-bold text-slate-900 dark:text-white">{{ number_format($rank->min_left_bv, 0) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Right Leg BV:</span>
                            <span class="font-bold text-slate-900 dark:text-white">{{ number_format($rank->min_right_bv, 0) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Direct Active:</span>
                            <span class="font-bold text-slate-900 dark:text-white">{{ $rank->min_direct_active }} Members</span>
                        </div>
                        @if($rank->gift_description)
                            <div class="pt-2 text-[11px] text-slate-400 italic">
                                Gift: {{ $rank->gift_description }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 dark:border-slate-800 mt-4">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Active Criteria</span>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Create Rank Modal -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div @click.away="createModal = false" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 w-full max-w-md shadow-2xl">
            <h3 class="font-bold text-base text-slate-900 dark:text-white mb-4">Create Rank Level</h3>
            
            <form action="{{ route('admin.ranks.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Rank Title</label>
                        <input type="text" name="name" required placeholder="Sapphire Executive"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Level #</label>
                        <input type="number" name="level" min="1" required placeholder="5"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-bold">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Min Left BV</label>
                        <input type="number" step="0.01" min="0" name="min_left_bv" required placeholder="15000"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Min Right BV</label>
                        <input type="number" step="0.01" min="0" name="min_right_bv" required placeholder="15000"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-bold">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Personal BV</label>
                        <input type="number" step="0.01" min="0" name="min_personal_bv" value="100"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Direct Active Count</label>
                        <input type="number" min="0" name="min_direct_active" value="4" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-bold">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Cash Bonus ({{ $currencySymbol }})</label>
                    <input type="number" step="0.01" min="0" name="bonus_amount" value="500" required
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-bold">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Gift / Reward Description</label>
                    <input type="text" name="gift_description" placeholder="Apple MacBook / Vacation"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                </div>

                <div class="pt-2 flex gap-2">
                    <button type="button" @click="createModal = false" class="w-1/2 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold text-xs">
                        Cancel
                    </button>
                    <button type="submit" class="w-1/2 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md">
                        Save Rank
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
