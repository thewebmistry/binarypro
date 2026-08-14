@extends('layouts.app')

@section('title', 'KYC Verification Desk')
@section('page-title', 'KYC & Compliance Verification')

@section('content')
<div class="space-y-6" x-data="{ rejectModal: false, activeId: null }">

    <!-- Filters -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="font-bold text-base text-slate-900 dark:text-white">KYC Document Queue</h3>
            <p class="text-xs text-slate-400 mt-0.5">Verify member government identity documents</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.kyc.index', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $status === 'pending' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                Pending ({{ $pendingCount }})
            </a>
            <a href="{{ route('admin.kyc.index', ['status' => 'approved']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $status === 'approved' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                Approved ({{ $approvedCount }})
            </a>
            <a href="{{ route('admin.kyc.index', ['status' => 'all']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $status === 'all' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                All
            </a>
        </div>
    </div>

    <!-- KYC Table -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        @if($records->isEmpty())
            <p class="text-xs text-slate-400 py-12 text-center">No KYC submissions found in this queue.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 uppercase font-bold text-slate-400">
                        <tr>
                            <th class="px-4 py-3 rounded-l-xl">Member</th>
                            <th class="px-4 py-3">Document Type / Number</th>
                            <th class="px-4 py-3">Uploaded Files</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Submitted</th>
                            <th class="px-4 py-3 rounded-r-xl text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($records as $rec)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40">
                                <td class="px-4 py-3.5">
                                    <a href="{{ route('admin.members.show', $rec->member_id) }}" class="font-bold text-slate-900 dark:text-white hover:text-brand-600">
                                        {{ $rec->member->user->name }}
                                    </a>
                                    <p class="text-[10px] font-mono text-slate-400">{{ $rec->member->member_code }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="font-bold text-slate-800 dark:text-slate-200 uppercase">{{ str_replace('_', ' ', $rec->document_type) }}</span>
                                    <span class="block text-[11px] font-mono text-slate-400">{{ $rec->document_number }}</span>
                                </td>
                                <td class="px-4 py-3.5 space-x-2">
                                    <a href="{{ asset('storage/' . $rec->front_image) }}" target="_blank" class="text-brand-600 font-bold hover:underline">
                                        <i class="fa-solid fa-file-image"></i> Front
                                    </a>
                                    @if($rec->back_image)
                                        <a href="{{ asset('storage/' . $rec->back_image) }}" target="_blank" class="text-brand-600 font-bold hover:underline">
                                            <i class="fa-solid fa-file-image"></i> Back
                                        </a>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $rec->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($rec->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $rec->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-slate-400 font-mono">
                                    {{ $rec->submitted_at->format('M d, Y H:i') }}
                                </td>
                                <td class="px-4 py-3.5 text-right space-x-1 whitespace-nowrap">
                                    @if($rec->status === 'pending')
                                        <form action="{{ route('admin.kyc.approve', $rec->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px]">
                                                Approve KYC
                                            </button>
                                        </form>
                                        <button @click="activeId = {{ $rec->id }}; rejectModal = true" class="px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold text-[11px]">
                                            Reject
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
                {{ $records->links() }}
            </div>
        @endif
    </div>

    <!-- Reject KYC Modal -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div @click.away="rejectModal = false" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 w-full max-w-md shadow-2xl">
            <h3 class="font-bold text-base text-slate-900 dark:text-white mb-2">Reject KYC Submission</h3>
            <p class="text-xs text-slate-400 mb-4">Provide a clear reason so the member can re-upload proper documents.</p>
            
            <form :action="'/admin/kyc/' + activeId + '/reject'" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Rejection Reason</label>
                    <input type="text" name="reason" required placeholder="e.g. Blurry ID card / expired document"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                </div>
                <div class="flex gap-2">
                    <button type="button" @click="rejectModal = false" class="w-1/2 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold text-xs">
                        Cancel
                    </button>
                    <button type="submit" class="w-1/2 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md">
                        Reject KYC
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
