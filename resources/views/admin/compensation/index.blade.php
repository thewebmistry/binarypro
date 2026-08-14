@extends('layouts.app')

@section('title', 'Compensation Plan Engine')
@section('page-title', 'MLM Compensation Plan Configurator')

@section('content')
<div class="space-y-6 max-w-4xl">

    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-bold text-lg text-slate-900 dark:text-white">Active Plan: {{ $plan->name }}</h3>
                <p class="text-xs text-slate-400 mt-0.5">Configure matching payout calculations, carry-forward, and qualification thresholds</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300">
                Live & Active
            </span>
        </div>

        <form action="{{ route('admin.compensation.update', $plan->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- General Plan Metadata -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Plan Display Name</label>
                    <input type="text" name="name" value="{{ old('name', $plan->name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-bold outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Binary Matching Ratio</label>
                    <select name="pair_ratio" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-bold outline-none">
                        <option value="1:1" {{ $plan->pair_ratio === '1:1' ? 'selected' : '' }}>1:1 Balanced Ratio (Standard)</option>
                        <option value="2:1_or_1:2" {{ $plan->pair_ratio === '2:1_or_1:2' ? 'selected' : '' }}>2:1 or 1:2 Dynamic Ratio</option>
                    </select>
                </div>
            </div>

            <!-- Mathematical Commission Parameters -->
            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-800 space-y-4">
                <h4 class="text-xs font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400">Commission & Matching Parameters</h4>
                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Matching Commission (%)</label>
                        <input type="number" step="0.01" min="0" max="100" name="matching_percentage" value="{{ old('matching_percentage', $plan->matching_percentage) }}" required
                               class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Direct Sponsor Bonus (%)</label>
                        <input type="number" step="0.01" min="0" max="100" name="direct_referral_percentage" value="{{ old('direct_referral_percentage', $plan->direct_referral_percentage) }}" required
                               class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Min Matching Volume (BV)</label>
                        <input type="number" step="0.01" min="1" name="min_matching_volume" value="{{ old('min_matching_volume', $plan->min_matching_volume) }}" required
                               class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Default Daily Cap ({{ $currencySymbol }})</label>
                        <input type="number" step="0.01" min="0" name="daily_cap_amount" value="{{ old('daily_cap_amount', $plan->daily_cap_amount) }}" required
                               class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Weekly Cap ({{ $currencySymbol }})</label>
                        <input type="number" step="0.01" min="0" name="weekly_cap_amount" value="{{ old('weekly_cap_amount', $plan->weekly_cap_amount) }}" required
                               class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">Flush Percentage (%)</label>
                        <input type="number" step="0.01" min="0" max="100" name="flush_percentage" value="{{ old('flush_percentage', $plan->flush_percentage) }}" required
                               class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold outline-none">
                    </div>
                </div>
            </div>

            <!-- Qualification Switches -->
            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-800 space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400">Binary Qualification Rules</h4>

                <label class="flex items-center gap-3 text-xs font-semibold cursor-pointer">
                    <input type="checkbox" name="carry_forward_enabled" value="1" {{ $plan->carry_forward_enabled ? 'checked' : '' }}
                           class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    <span>Enable Carry Forward of Unmatched Volume (Stronger Leg Retains Surplus BV)</span>
                </label>

                <label class="flex items-center gap-3 text-xs font-semibold cursor-pointer">
                    <input type="checkbox" name="require_sponsor_each_leg" value="1" {{ $plan->require_sponsor_each_leg ? 'checked' : '' }}
                           class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    <span>Require at least 1 Active Direct Referral on Left Leg AND 1 on Right Leg to Qualify for Binary Payout</span>
                </label>

                <label class="flex items-center gap-3 text-xs font-semibold cursor-pointer">
                    <input type="checkbox" name="require_active_package" value="1" {{ $plan->require_active_package ? 'checked' : '' }}
                           class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    <span>Require Active Membership Package for Commission Eligibility</span>
                </label>
            </div>

            <button type="submit" class="py-3 px-6 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md">
                Save & Apply Plan Changes
            </button>
        </form>
    </div>

</div>
@endsection
