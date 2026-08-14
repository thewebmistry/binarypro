@extends('layouts.app')

@section('title', 'E-PIN Management')
@section('page-title', 'My E-PIN Inventory')

@section('content')
<div class="space-y-6" x-data="{ generateModal: false, transferModal: false, selectedEpin: '' }">

    <!-- Top Action Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Generate E-PINs with Fund Balance -->
        <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between">
            <div>
                <h3 class="font-bold text-base text-slate-900 dark:text-white">Purchase E-PINs</h3>
                <p class="text-xs text-slate-400 mt-1">Generate activation pins using your Fund Wallet ({{ format_currency($fundWallet->balance) }})</p>
            </div>
            <button @click="generateModal = true" class="px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md">
                <i class="fa-solid fa-plus mr-1"></i> Generate Pins
            </button>
        </div>

        <!-- E-PIN Stats -->
        <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between">
            <div>
                <h3 class="font-bold text-base text-slate-900 dark:text-white">Active Inventory</h3>
                <p class="text-xs text-slate-400 mt-1">Unused E-PINs ready for team activation</p>
            </div>
            <span class="text-2xl font-black text-emerald-600 dark:text-emerald-400">
                {{ $epins->where('status', 'available')->count() }} Active
            </span>
        </div>
    </div>

    <!-- E-PINs Table -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <h3 class="font-bold text-base text-slate-900 dark:text-white mb-4">My E-PINs List</h3>

        @if($epins->isEmpty())
            <div class="py-12 text-center text-slate-400">
                <i class="fa-solid fa-key text-4xl mb-3"></i>
                <p class="text-sm">You do not have any E-PINs in your inventory.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 uppercase font-bold text-slate-400">
                        <tr>
                            <th class="px-4 py-3 rounded-l-xl">E-PIN Code</th>
                            <th class="px-4 py-3">Package / BV</th>
                            <th class="px-4 py-3">Value</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Expires</th>
                            <th class="px-4 py-3 rounded-r-xl">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($epins as $epin)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40">
                                <td class="px-4 py-3.5 font-mono font-bold text-slate-800 dark:text-slate-200">
                                    {{ $epin->code }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ $epin->package->name }}</span>
                                    <span class="text-slate-400 block text-[10px]">({{ $epin->package->bv }} BV)</span>
                                </td>
                                <td class="px-4 py-3.5 font-extrabold text-slate-900 dark:text-white">
                                    @currency($epin->value)
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $epin->status === 'available' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                        {{ $epin->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-slate-400 font-mono">
                                    {{ $epin->expires_at ? $epin->expires_at->format('M d, Y') : 'Never' }}
                                </td>
                                <td class="px-4 py-3.5">
                                    @if($epin->status === 'available')
                                        <button @click="selectedEpin = '{{ $epin->code }}'; transferModal = true"
                                                class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold text-[11px]">
                                            <i class="fa-solid fa-paper-plane mr-1"></i> Transfer
                                        </button>
                                    @else
                                        <span class="text-slate-400 text-[11px]">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $epins->links() }}
            </div>
        @endif
    </div>

    <!-- Purchase Epin Modal -->
    <div x-show="generateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div @click.away="generateModal = false" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 w-full max-w-md shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base text-slate-900 dark:text-white">Purchase New E-PIN</h3>
                <button @click="generateModal = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <form action="{{ route('member.epins.generate') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Select Package</label>
                    <select name="package_id" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm outline-none">
                        @foreach($packages as $pkg)
                            <option value="{{ $pkg->id }}">{{ $pkg->name }} — {{ format_currency($pkg->price) }} ({{ $pkg->bv }} BV)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Quantity</label>
                    <input type="number" min="1" max="50" name="quantity" value="1" required
                           class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm outline-none">
                </div>
                <div class="pt-2">
                    <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm">
                        Confirm Purchase & Deduct Fund Wallet
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Transfer Epin Modal -->
    <div x-show="transferModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div @click.away="transferModal = false" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 w-full max-w-md shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-base text-slate-900 dark:text-white">Transfer E-PIN to Downline</h3>
                <button @click="transferModal = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <form action="{{ route('member.epins.transfer') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">E-PIN Code</label>
                    <input type="text" name="epin_code" x-model="selectedEpin" readonly required
                           class="w-full px-3 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 font-mono text-sm outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Recipient Member Code / Username</label>
                    <input type="text" name="recipient_code" required placeholder="e.g. BP-100002"
                           class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Remarks</label>
                    <input type="text" name="remarks" placeholder="Optional notes"
                           class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm outline-none">
                </div>
                <div class="pt-2">
                    <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm">
                        Transfer E-PIN
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
