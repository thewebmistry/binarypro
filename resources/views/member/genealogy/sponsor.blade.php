@extends('layouts.app')

@section('title', 'Direct Referrals')
@section('page-title', 'My Personally Sponsored Team')

@section('content')
<div class="space-y-6">

    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-bold text-lg text-slate-900 dark:text-white">Direct Referrals (Unilevel Team)</h3>
                <p class="text-xs text-slate-400 mt-0.5">Members registered directly through your sponsor link</p>
            </div>
            <span class="px-3 py-1.5 rounded-xl bg-brand-50 dark:bg-brand-950/40 text-brand-600 font-bold text-xs">
                Total Direct: {{ $directReferrals->total() }}
            </span>
        </div>

        @if($directReferrals->isEmpty())
            <div class="py-12 text-center text-slate-400">
                <i class="fa-solid fa-users-slash text-4xl mb-3"></i>
                <p class="text-sm">You have not sponsored any members yet.</p>
                <a href="{{ route('member.dashboard') }}" class="text-brand-600 text-xs font-bold mt-2 inline-block hover:underline">Copy your referral link on Dashboard</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 uppercase font-bold text-slate-400">
                        <tr>
                            <th class="px-4 py-3 rounded-l-xl">Member</th>
                            <th class="px-4 py-3">Placement Leg</th>
                            <th class="px-4 py-3">Package / BV</th>
                            <th class="px-4 py-3">Rank</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 rounded-r-xl">Joined Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($directReferrals as $ref)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="px-4 py-3.5 flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-brand-100 dark:bg-brand-950/80 text-brand-600 font-bold flex items-center justify-center text-xs">
                                        {{ strtoupper(substr($ref->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 dark:text-slate-200">{{ $ref->user->name }}</p>
                                        <p class="text-[10px] font-mono text-slate-400">{{ $ref->member_code }} &bull; {{ $ref->user->username }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $ref->placement_side === 'left' ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300' : 'bg-cyan-50 text-cyan-700 dark:bg-cyan-950/40 dark:text-cyan-300' }}">
                                        {{ $ref->placement_side }} Leg
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $ref->package?->name ?? 'Free Tier' }}</span>
                                    <span class="text-slate-400 block text-[10px]">({{ $ref->personal_bv }} BV)</span>
                                </td>
                                <td class="px-4 py-3.5 font-bold text-amber-500">
                                    {{ $ref->rank?->name ?? 'Member' }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $ref->status === 'active' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $ref->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-slate-400 font-mono">
                                    {{ $ref->joining_date->format('M d, Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $directReferrals->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
