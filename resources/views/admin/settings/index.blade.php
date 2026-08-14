@extends('layouts.app')

@section('title', 'System Settings')
@section('page-title', 'Global Platform Settings')

@section('content')
<div class="space-y-6 max-w-4xl">

    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <h3 class="font-bold text-base text-slate-900 dark:text-white mb-6">System Configuration & Limits</h3>

        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            @foreach($settings as $group => $items)
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-800 space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400">
                        {{ strtoupper($group) }} Configuration
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($items as $setting)
                            <div>
                                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">
                                    {{ $setting->description ?? str_replace('_', ' ', $setting->key) }}
                                </label>
                                <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}"
                                       class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-semibold outline-none">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <button type="submit" class="py-3 px-6 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md">
                Save All Global Settings
            </button>
        </form>
    </div>

</div>
@endsection
