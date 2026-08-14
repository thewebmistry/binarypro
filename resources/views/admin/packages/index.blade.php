@extends('layouts.app')

@section('title', 'Package Management')
@section('page-title', 'Packages & BV Settings')

@section('content')
<div class="space-y-6" x-data="{ createModal: false }">

    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="font-bold text-base text-slate-900 dark:text-white">Membership Packages</h3>
            <p class="text-xs text-slate-400 mt-0.5">Manage pricing, BV values, and daily payout caps</p>
        </div>
        <button @click="createModal = true" class="px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md">
            <i class="fa-solid fa-plus mr-1"></i> Add New Package
        </button>
    </div>

    <!-- Packages Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($packages as $pkg)
            <div class="rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 flex flex-col justify-between shadow-sm">
                <div>
                    <div class="flex items-center justify-between">
                        <h4 class="font-bold text-base text-slate-900 dark:text-white">{{ $pkg->name }}</h4>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $pkg->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                            {{ $pkg->status }}
                        </span>
                    </div>
                    <div class="my-4">
                        <span class="text-2xl font-black text-slate-900 dark:text-white">@currency($pkg->price)</span>
                        <span class="text-xs font-bold text-brand-600 block mt-0.5">{{ $pkg->bv }} BV</span>
                    </div>

                    <div class="space-y-2 text-xs text-slate-500 mb-6 border-t border-slate-100 dark:border-slate-800 pt-3">
                        <div class="flex justify-between">
                            <span>Daily Cap:</span>
                            <span class="font-bold text-slate-800 dark:text-slate-200">@currency($pkg->daily_capping)</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Direct Bonus:</span>
                            <span class="font-bold text-slate-800 dark:text-slate-200">{{ $pkg->direct_commission }}%</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Active Members:</span>
                            <span class="font-bold text-slate-800 dark:text-slate-200">{{ $pkg->members_count }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 dark:border-slate-800">
                    <span class="text-[11px] text-slate-400 font-mono">Slug: {{ $pkg->slug }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Create Package Modal -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div @click.away="createModal = false" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 w-full max-w-md shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base text-slate-900 dark:text-white">Create New Package</h3>
                <button @click="createModal = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <form action="{{ route('admin.packages.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Package Name</label>
                    <input type="text" name="name" required placeholder="Platinum VIP"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-bold">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Price ({{ $currencySymbol }})</label>
                        <input type="number" step="0.01" min="0" name="price" required placeholder="750.00"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Business Volume (BV)</label>
                        <input type="number" step="0.01" min="0" name="bv" required placeholder="750.00"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-bold">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Personal Volume (PV)</label>
                        <input type="number" step="0.01" min="0" name="pv" value="0"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Daily Cap ({{ $currencySymbol }})</label>
                        <input type="number" step="0.01" min="0" name="daily_capping" required placeholder="3000.00"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-bold">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Direct Commission</label>
                        <input type="number" step="0.01" min="0" name="direct_commission" value="10" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Commission Type</label>
                        <select name="direct_commission_type" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-bold">
                            <option value="percentage">Percentage (%)</option>
                            <option value="fixed">Fixed Amount ({{ $currencySymbol }})</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Description</label>
                    <input type="text" name="description" placeholder="Optional description"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md">
                        Create Package
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
