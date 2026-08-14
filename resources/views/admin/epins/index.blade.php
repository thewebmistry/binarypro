@extends('layouts.app')

@section('title', 'E-PIN Management')
@section('page-title', 'E-PIN Generator & Inventory')

@section('content')
<div class="space-y-6" x-data="{ generateModal: false }">

    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="font-bold text-base text-slate-900 dark:text-white">Admin E-PIN Inventory</h3>
            <p class="text-xs text-slate-400 mt-0.5">Generate batch E-PINs and assign directly to members</p>
        </div>
        <button @click="generateModal = true" class="px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md">
            <i class="fa-solid fa-plus mr-1"></i> Generate Batch E-PINs
        </button>
    </div>

    <!-- Quick Count Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
            <span class="text-xs font-bold uppercase text-slate-400">Total Generated</span>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ number_format($totalEpins) }}</div>
        </div>
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
            <span class="text-xs font-bold uppercase text-slate-400">Available Pins</span>
            <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1">{{ number_format($availableEpins) }}</div>
        </div>
        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
            <span class="text-xs font-bold uppercase text-slate-400">Used / Redeemed</span>
            <div class="text-2xl font-black text-slate-400 mt-1">{{ number_format($usedEpins) }}</div>
        </div>
    </div>

    <!-- Table -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/60 uppercase font-bold text-slate-400">
                    <tr>
                        <th class="px-4 py-3 rounded-l-xl">E-PIN Code</th>
                        <th class="px-4 py-3">Package / BV</th>
                        <th class="px-4 py-3">Owner / Member</th>
                        <th class="px-4 py-3">Redeemed By</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 rounded-r-xl">Created Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($epins as $epin)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40">
                            <td class="px-4 py-3.5 font-mono font-bold text-slate-800 dark:text-slate-200">
                                {{ $epin->code }}
                            </td>
                            <td class="px-4 py-3.5 font-bold">
                                {{ $epin->package->name }} <span class="text-slate-400 text-[10px]">(@currency($epin->value))</span>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-slate-600 dark:text-slate-400">
                                {{ $epin->owner ? $epin->owner->member_code . ' (' . $epin->owner->user->name . ')' : 'Admin Pool' }}
                            </td>
                            <td class="px-4 py-3.5 font-mono text-slate-600 dark:text-slate-400">
                                {{ $epin->usedBy ? $epin->usedBy->member_code : '—' }}
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $epin->status === 'available' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $epin->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-slate-400 font-mono">
                                {{ $epin->created_at->format('M d, Y') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $epins->links() }}
        </div>
    </div>

    <!-- Generate Modal -->
    <div x-show="generateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div @click.away="generateModal = false" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 w-full max-w-md shadow-2xl">
            <h3 class="font-bold text-base text-slate-900 dark:text-white mb-4">Generate Admin Batch E-PINs</h3>
            
            <form action="{{ route('admin.epins.generate') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Target Package</label>
                    <select name="package_id" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-bold">
                        @foreach($packages as $pkg)
                            <option value="{{ $pkg->id }}">{{ $pkg->name }} — {{ format_currency($pkg->price) }} ({{ $pkg->bv }} BV)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Quantity (1 - 500)</label>
                    <input type="number" min="1" max="500" name="quantity" value="10" required
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-bold outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Assign to Member (Optional)</label>
                    <input type="text" name="owner_code" placeholder="Leave empty for Admin inventory or enter BP-100001"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                </div>
                <div class="pt-2 flex gap-2">
                    <button type="button" @click="generateModal = false" class="w-1/2 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold text-xs">
                        Cancel
                    </button>
                    <button type="submit" class="w-1/2 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md">
                        Generate Now
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
