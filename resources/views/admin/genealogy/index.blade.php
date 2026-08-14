@extends('layouts.app')

@section('title', 'Admin Tree Explorer')
@section('page-title', 'Corporate Binary Tree Explorer')

@section('content')
<div class="space-y-6">

    <!-- Search & Navigation Controls -->
    <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex flex-col md:flex-row items-center justify-between gap-4">
        <form action="{{ route('admin.genealogy.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto">
            <input type="text" name="root" value="{{ $rootCode }}" placeholder="Enter username or member code..."
                   class="px-4 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs w-full md:w-64 outline-none">
            <button type="submit" class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs">
                <i class="fa-solid fa-search"></i> Inspect Subtree
            </button>
            @if($rootCode)
                <a href="{{ route('admin.genealogy.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-bold">
                    Reset Root
                </a>
            @endif
        </form>

        <div class="text-xs text-slate-400">
            Current Node: <span class="font-bold text-slate-800 dark:text-slate-200">{{ $rootMember?->user?->name }} ({{ $rootMember?->member_code }})</span>
        </div>
    </div>

    <!-- Tree Visualizer Canvas -->
    <div class="p-8 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm overflow-x-auto min-h-[600px] flex justify-center items-start">
        <div class="min-w-[850px] text-center">

            @if(!$treeData)
                <p class="text-slate-400 py-12">No binary tree found for this node.</p>
            @else
                <div class="inline-block">
                    @include('member.genealogy.partials.node', ['node' => $treeData, 'side' => 'Root'])

                    <div class="w-full flex justify-center py-3 relative">
                        <div class="h-6 w-0.5 bg-slate-300 dark:bg-slate-700"></div>
                    </div>

                    <div class="grid grid-cols-2 gap-12 relative">
                        <div class="absolute top-0 left-1/4 right-1/4 h-0.5 bg-slate-300 dark:bg-slate-700"></div>

                        <!-- Left Branch -->
                        <div class="flex flex-col items-center">
                            <div class="h-4 w-0.5 bg-slate-300 dark:bg-slate-700 mb-2"></div>
                            @if($treeData['left'])
                                @include('member.genealogy.partials.node', ['node' => $treeData['left'], 'side' => 'Left Leg'])

                                <div class="w-full flex justify-center py-2">
                                    <div class="h-4 w-0.5 bg-slate-300 dark:bg-slate-700"></div>
                                </div>
                                <div class="grid grid-cols-2 gap-4 relative w-full">
                                    <div class="absolute top-0 left-1/4 right-1/4 h-0.5 bg-slate-300 dark:bg-slate-700"></div>

                                    <div class="flex flex-col items-center">
                                        <div class="h-3 w-0.5 bg-slate-300 dark:bg-slate-700 mb-1"></div>
                                        @if($treeData['left']['left'])
                                            @include('member.genealogy.partials.node', ['node' => $treeData['left']['left'], 'side' => 'Left'])
                                        @else
                                            <div class="p-3 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-800 text-slate-400 text-xs w-36 h-24 flex items-center justify-center">Empty Spot</div>
                                        @endif
                                    </div>

                                    <div class="flex flex-col items-center">
                                        <div class="h-3 w-0.5 bg-slate-300 dark:bg-slate-700 mb-1"></div>
                                        @if($treeData['left']['right'])
                                            @include('member.genealogy.partials.node', ['node' => $treeData['left']['right'], 'side' => 'Right'])
                                        @else
                                            <div class="p-3 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-800 text-slate-400 text-xs w-36 h-24 flex items-center justify-center">Empty Spot</div>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="p-3 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-800 text-slate-400 text-xs w-36 h-24 flex items-center justify-center">Empty Spot</div>
                            @endif
                        </div>

                        <!-- Right Branch -->
                        <div class="flex flex-col items-center">
                            <div class="h-4 w-0.5 bg-slate-300 dark:bg-slate-700 mb-2"></div>
                            @if($treeData['right'])
                                @include('member.genealogy.partials.node', ['node' => $treeData['right'], 'side' => 'Right Leg'])

                                <div class="w-full flex justify-center py-2">
                                    <div class="h-4 w-0.5 bg-slate-300 dark:bg-slate-700"></div>
                                </div>
                                <div class="grid grid-cols-2 gap-4 relative w-full">
                                    <div class="absolute top-0 left-1/4 right-1/4 h-0.5 bg-slate-300 dark:bg-slate-700"></div>

                                    <div class="flex flex-col items-center">
                                        <div class="h-3 w-0.5 bg-slate-300 dark:bg-slate-700 mb-1"></div>
                                        @if($treeData['right']['left'])
                                            @include('member.genealogy.partials.node', ['node' => $treeData['right']['left'], 'side' => 'Left'])
                                        @else
                                            <div class="p-3 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-800 text-slate-400 text-xs w-36 h-24 flex items-center justify-center">Empty Spot</div>
                                        @endif
                                    </div>

                                    <div class="flex flex-col items-center">
                                        <div class="h-3 w-0.5 bg-slate-300 dark:bg-slate-700 mb-1"></div>
                                        @if($treeData['right']['right'])
                                            @include('member.genealogy.partials.node', ['node' => $treeData['right']['right'], 'side' => 'Right'])
                                        @else
                                            <div class="p-3 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-800 text-slate-400 text-xs w-36 h-24 flex items-center justify-center">Empty Spot</div>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="p-3 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-800 text-slate-400 text-xs w-36 h-24 flex items-center justify-center">Empty Spot</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
