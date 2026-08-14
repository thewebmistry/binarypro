@extends('layouts.app')

@section('title', 'Binary Genealogy Tree')
@section('page-title', 'Binary Genealogy Visualizer')

@section('content')
<div class="space-y-6">

    <!-- Controls Bar -->
    <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Search form -->
        <form action="{{ route('member.genealogy.binary') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto">
            <input type="text" name="root" value="{{ request('root') }}" placeholder="Search username or member code..."
                   class="px-4 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs w-full md:w-64 outline-none">
            <button type="submit" class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs">
                <i class="fa-solid fa-search"></i>
            </button>
            @if(request('root'))
                <a href="{{ route('member.genealogy.binary') }}" class="px-3 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-bold">
                    Reset Root
                </a>
            @endif
        </form>

        <!-- Leg Placement Legend -->
        <div class="flex items-center gap-4 text-xs font-semibold">
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500"></span> Active</span>
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-500"></span> Pending</span>
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-slate-300 dark:bg-slate-700 border border-dashed border-slate-400"></span> Available Spot</span>
        </div>
    </div>

    <!-- Tree Canvas Container -->
    <div class="p-8 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm overflow-x-auto min-h-[600px] flex justify-center items-start">
        <div class="min-w-[850px] text-center">

            @if(!$treeData)
                <p class="text-slate-400 py-12">No binary tree data found for this member.</p>
            @else
                <!-- Level 1: Root Node -->
                <div class="inline-block">
                    @include('member.genealogy.partials.node', ['node' => $treeData, 'side' => 'Root'])

                    <!-- Branching Connectors to Level 2 -->
                    @if($treeData)
                        <div class="w-full flex justify-center py-3 relative">
                            <div class="h-6 w-0.5 bg-slate-300 dark:bg-slate-700"></div>
                        </div>

                        <!-- Level 2 Grid (Left & Right Branches) -->
                        <div class="grid grid-cols-2 gap-12 relative">
                            <!-- Horizontal cross connector -->
                            <div class="absolute top-0 left-1/4 right-1/4 h-0.5 bg-slate-300 dark:bg-slate-700"></div>

                            <!-- Left Child Subtree -->
                            <div class="flex flex-col items-center">
                                <div class="h-4 w-0.5 bg-slate-300 dark:bg-slate-700 mb-2"></div>
                                @if($treeData['left'])
                                    @include('member.genealogy.partials.node', ['node' => $treeData['left'], 'side' => 'Left Leg'])

                                    <!-- Branch to Level 3 (Left-Left, Left-Right) -->
                                    <div class="w-full flex justify-center py-2">
                                        <div class="h-4 w-0.5 bg-slate-300 dark:bg-slate-700"></div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4 relative w-full">
                                        <div class="absolute top-0 left-1/4 right-1/4 h-0.5 bg-slate-300 dark:bg-slate-700"></div>

                                        <!-- LL -->
                                        <div class="flex flex-col items-center">
                                            <div class="h-3 w-0.5 bg-slate-300 dark:bg-slate-700 mb-1"></div>
                                            @if($treeData['left']['left'])
                                                @include('member.genealogy.partials.node', ['node' => $treeData['left']['left'], 'side' => 'Left'])
                                            @else
                                                @include('member.genealogy.partials.empty_slot', ['parent' => $treeData['left'], 'side' => 'left'])
                                            @endif
                                        </div>

                                        <!-- LR -->
                                        <div class="flex flex-col items-center">
                                            <div class="h-3 w-0.5 bg-slate-300 dark:bg-slate-700 mb-1"></div>
                                            @if($treeData['left']['right'])
                                                @include('member.genealogy.partials.node', ['node' => $treeData['left']['right'], 'side' => 'Right'])
                                            @else
                                                @include('member.genealogy.partials.empty_slot', ['parent' => $treeData['left'], 'side' => 'right'])
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    @include('member.genealogy.partials.empty_slot', ['parent' => $treeData, 'side' => 'left'])
                                @endif
                            </div>

                            <!-- Right Child Subtree -->
                            <div class="flex flex-col items-center">
                                <div class="h-4 w-0.5 bg-slate-300 dark:bg-slate-700 mb-2"></div>
                                @if($treeData['right'])
                                    @include('member.genealogy.partials.node', ['node' => $treeData['right'], 'side' => 'Right Leg'])

                                    <!-- Branch to Level 3 (Right-Left, Right-Right) -->
                                    <div class="w-full flex justify-center py-2">
                                        <div class="h-4 w-0.5 bg-slate-300 dark:bg-slate-700"></div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4 relative w-full">
                                        <div class="absolute top-0 left-1/4 right-1/4 h-0.5 bg-slate-300 dark:bg-slate-700"></div>

                                        <!-- RL -->
                                        <div class="flex flex-col items-center">
                                            <div class="h-3 w-0.5 bg-slate-300 dark:bg-slate-700 mb-1"></div>
                                            @if($treeData['right']['left'])
                                                @include('member.genealogy.partials.node', ['node' => $treeData['right']['left'], 'side' => 'Left'])
                                            @else
                                                @include('member.genealogy.partials.empty_slot', ['parent' => $treeData['right'], 'side' => 'left'])
                                            @endif
                                        </div>

                                        <!-- RR -->
                                        <div class="flex flex-col items-center">
                                            <div class="h-3 w-0.5 bg-slate-300 dark:bg-slate-700 mb-1"></div>
                                            @if($treeData['right']['right'])
                                                @include('member.genealogy.partials.node', ['node' => $treeData['right']['right'], 'side' => 'Right'])
                                            @else
                                                @include('member.genealogy.partials.empty_slot', ['parent' => $treeData['right'], 'side' => 'right'])
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    @include('member.genealogy.partials.empty_slot', ['parent' => $treeData, 'side' => 'right'])
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
