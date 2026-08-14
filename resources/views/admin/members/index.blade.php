@extends('layouts.app')

@section('title', 'Member Network Management')
@section('page-title', 'Member Directory')

@section('content')
<div class="space-y-6">

    <!-- Search & Filter Bar -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <form action="{{ route('admin.members.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Search Keyword</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Name, code, email, username..."
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Status</label>
                <select name="status" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                    <option value="">All Statuses</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    <option value="blocked" {{ $status === 'blocked' ? 'selected' : '' }}>Blocked</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Package</label>
                <select name="package_id" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                    <option value="">All Packages</option>
                    @foreach($packages as $pkg)
                        <option value="{{ $pkg->id }}" {{ $packageId == $pkg->id ? 'selected' : '' }}>{{ $pkg->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md">
                    Filter Network
                </button>
                <a href="{{ route('admin.members.index') }}" class="px-3 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold text-xs">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Members Table -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-base text-slate-900 dark:text-white">Registered Network ({{ $members->total() }})</h3>
        </div>

        @if($members->isEmpty())
            <p class="text-xs text-slate-400 py-12 text-center">No members found matching the filters.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 uppercase font-bold text-slate-400">
                        <tr>
                            <th class="px-4 py-3 rounded-l-xl">Member</th>
                            <th class="px-4 py-3">Sponsor / Parent</th>
                            <th class="px-4 py-3">Side</th>
                            <th class="px-4 py-3">Package / BV</th>
                            <th class="px-4 py-3">Left / Right BV</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 rounded-r-xl text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($members as $m)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40">
                                <td class="px-4 py-3.5 flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-brand-50 dark:bg-brand-950/80 text-brand-600 font-bold flex items-center justify-center text-xs">
                                        {{ strtoupper(substr($m->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.members.show', $m->id) }}" class="font-bold text-slate-900 dark:text-white hover:text-brand-600">
                                            {{ $m->user->name }}
                                        </a>
                                        <p class="text-[10px] font-mono text-slate-400">{{ $m->member_code }} &bull; {{ $m->user->username }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-bold text-slate-700 dark:text-slate-300">Sp: {{ $m->sponsor?->member_code ?? 'None' }}</p>
                                    <p class="text-[10px] text-slate-400">Par: {{ $m->placementParent?->member_code ?? 'Root' }}</p>
                                </td>
                                <td class="px-4 py-3.5 uppercase font-mono font-bold text-slate-600 dark:text-slate-300">
                                    {{ $m->placement_side ?? 'Root' }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ $m->package?->name ?? 'Free Tier' }}</span>
                                    <span class="text-slate-400 block text-[10px]">Personal: {{ $m->personal_bv }} BV</span>
                                </td>
                                <td class="px-4 py-3.5 font-mono text-[11px]">
                                    <span class="text-emerald-600 font-bold">L: {{ number_format($m->binaryPosition?->total_left_bv ?? 0, 0) }}</span> /
                                    <span class="text-cyan-600 font-bold">R: {{ number_format($m->binaryPosition?->total_right_bv ?? 0, 0) }}</span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $m->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $m->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <a href="{{ route('admin.members.show', $m->id) }}" class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 font-bold text-slate-700 dark:text-slate-200 text-xs">
                                        Inspect
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $members->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
