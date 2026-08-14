@extends('layouts.app')

@section('title', 'Profile & Security')
@section('page-title', 'Security & Profile Settings')

@section('content')
<div class="space-y-6 max-w-4xl">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Sidebar Navigation Card -->
        <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm text-center">
            <div class="w-20 h-20 rounded-3xl bg-brand-100 text-brand-600 font-black text-3xl flex items-center justify-center mx-auto mb-4">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <h3 class="font-bold text-base text-slate-900 dark:text-white">{{ $user->name }}</h3>
            <p class="text-xs font-mono text-slate-400">{{ $member?->member_code }} &bull; {{ $user->username }}</p>
            <p class="text-xs text-brand-600 dark:text-brand-400 font-bold mt-2">{{ $member?->package?->name ?? 'Free Tier' }}</p>
        </div>

        <!-- Forms Container -->
        <div class="md:col-span-2 space-y-6">
            <!-- Profile Details -->
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
                <h3 class="font-bold text-base text-slate-900 dark:text-white mb-4">Personal Details</h3>
                <form action="{{ route('member.profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none font-semibold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Phone Number</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                   class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Country</label>
                            <input type="text" name="country" value="{{ old('country', $member?->country) }}"
                                   class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">City</label>
                            <input type="text" name="city" value="{{ old('city', $member?->city) }}"
                                   class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                        </div>
                    </div>

                    <button type="submit" class="py-2.5 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs">
                        Save Profile Details
                    </button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
                <h3 class="font-bold text-base text-slate-900 dark:text-white mb-4">Update Login Password</h3>
                <form action="{{ route('member.profile.password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Current Password</label>
                        <input type="password" name="current_password" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">New Password</label>
                            <input type="password" name="password" required
                                   class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Confirm New Password</label>
                            <input type="password" name="password_confirmation" required
                                   class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                        </div>
                    </div>

                    <button type="submit" class="py-2.5 px-4 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs">
                        Change Password
                    </button>
                </form>
            </div>

            <!-- Transaction PIN -->
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
                <h3 class="font-bold text-base text-slate-900 dark:text-white mb-4">Security Transaction PIN</h3>
                <p class="text-xs text-slate-400 mb-4">Required for authorizing wallet fund transfers</p>
                <form action="{{ route('member.profile.pin') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">New 4-6 Digit PIN</label>
                            <input type="password" name="transaction_pin" maxlength="6" required placeholder="••••"
                                   class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Confirm PIN</label>
                            <input type="password" name="transaction_pin_confirmation" maxlength="6" required placeholder="••••"
                                   class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs outline-none">
                        </div>
                    </div>

                    <button type="submit" class="py-2.5 px-4 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs">
                        Set Transaction PIN
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
