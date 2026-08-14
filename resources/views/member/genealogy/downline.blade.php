@extends('layouts.app')

@section('title', 'Downline Directory')
@section('page-title', 'Full Binary Downline')

@section('content')
<div class="space-y-6">

    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h3 class="font-bold text-lg text-slate-900 dark:text-white">Binary Downline Directory</h3>
                <p class="text-xs text-slate-400 mt-0.5">Explore all descendants in your left and right binary branches</p>
            </div>
            
            <!-- Side filter buttons -->
            <div class="flex items-center gap-2">
                <a href="{{ route('member.genealogy.downline') }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ !$side ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                    All Legs
                </a>
                <a href="{{ route('member.genealogy.downline', ['side' => 'left']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $side === 'left' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                    Left Leg Only
                </a>
                <a href="{{ route('member.genealogy.downline', ['side' => 'right']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $side === 'right' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                    Right Leg Only
                </a>
            </div>
        </div>

        @if($closures->isEmpty())
            <div class="py-12 text-center text-slate-400">
                <i class="fa-solid fa-network-wired text-4xl mb-3"></i>
                <p class="text-sm">No downline members found in this selection.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 uppercase font-bold text-slate-400">
                        <tr>
                            <th class="px-4 py-3 rounded-l-xl">Descendant Member</th>
                            <th class="px-4 py-3">Branch Side</th>
                            <th class="px-4 py-3">Tree Depth</th>
                            <th class="px-4 py-3">Package / BV</th>
                            <th class="px-4 py-3">Rank</th>
                            <th class="px-4 py-3 rounded-r-xl">Joined</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($closures as $closure)
                            @php $desc = $closure->descendant; @endphp
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="px-4 py-3.5 flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 text-brand-600 font-bold flex items-center justify-center text-xs">
                                        {{ strtoupper(substr($desc->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 dark:text-slate-200">{{ $desc->user->name }}</p>
                                        <p class="text-[10px] font-mono text-slate-400">{{ $desc->member_code }} &bull; {{ $desc->user->username }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $closure->side === 'left' ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300' : 'bg-cyan-50 text-cyan-700 dark:bg-cyan-950/40 dark:text-cyan-300' }}">
                                        {{ $closure->side }} Branch
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 font-mono text-slate-500">
                                    Level {{ $closure->depth }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $desc->package?->name ?? 'Free' }}</span>
                                    <span class="text-slate-400 block text-[10px]">({{ $desc->personal_bv }} BV)</span>
                                </td>
                                <td class="px-4 py-3.5 font-bold text-amber-500">
                                    {{ $desc->rank?->name ?? 'Member' }}
                                </td>
                                <td class="px-4 py-3.5 text-slate-400 font-mono">
                                    {{ $desc->joining_date->format('M d, Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $closures->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
