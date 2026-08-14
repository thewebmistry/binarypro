@extends('layouts.auth')

@section('title', 'Member Registration')

@section('content')
<div class="bg-slate-900/90 border border-slate-800/80 rounded-3xl p-8 shadow-2xl backdrop-blur-2xl w-full max-w-lg"
     x-data="{ 
        sponsorCode: '{{ old('sponsor_code', $sponsorCode ?? 'root') }}', 
        sponsorName: '{{ $sponsor?->user?->name ?? 'Tohila Root' }}',
        sponsorValid: true,
        checking: false,
        paymentMethod: 'none',
        checkSponsor() {
            if (!this.sponsorCode) return;
            this.checking = true;
            fetch('{{ route('ajax.check-sponsor') }}?code=' + encodeURIComponent(this.sponsorCode))
                .then(res => res.json())
                .then(data => {
                    this.checking = false;
                    if (data.valid) {
                        this.sponsorValid = true;
                        this.sponsorName = data.name + ' (' + data.member_code + ')';
                    } else {
                        this.sponsorValid = false;
                        this.sponsorName = 'Invalid Sponsor';
                    }
                })
                .catch(() => {
                    this.checking = false;
                    this.sponsorValid = false;
                    this.sponsorName = 'Error checking sponsor';
                });
        }
     }" x-init="checkSponsor()">

    <div class="mb-6">
        <h2 class="text-xl font-bold text-white">Create Member Account</h2>
        <p class="text-xs text-slate-400 mt-1">Join the global Tohila network and start building your team</p>
    </div>

    @if($errors->any())
        <div class="mb-5 p-3.5 rounded-xl bg-rose-950/60 border border-rose-800 text-rose-300 text-xs">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Sponsor & Placement Info -->
        <div class="p-4 rounded-2xl bg-slate-800/50 border border-slate-700 space-y-3">
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Sponsor Code / Username</label>
                <div class="relative">
                    <input type="text" name="sponsor_code" x-model="sponsorCode" @blur="checkSponsor()" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                    <span x-show="checking" class="absolute right-3 top-2.5 text-xs text-slate-400"><i class="fa-solid fa-spinner fa-spin"></i></span>
                </div>
                <p class="text-xs mt-1 font-medium" :class="sponsorValid ? 'text-emerald-400' : 'text-rose-400'">
                    <i class="fa-solid" :class="sponsorValid ? 'fa-circle-check' : 'fa-circle-xmark'"></i>
                    <span x-text="sponsorName"></span>
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Binary Leg Placement</label>
                    <select name="placement_side" class="w-full px-3 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="left" {{ old('placement_side') === 'left' ? 'selected' : '' }}>Left Leg</option>
                        <option value="right" {{ old('placement_side') === 'right' ? 'selected' : '' }}>Right Leg</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Placement Parent (Opt)</label>
                    <input type="text" name="placement_parent_code" value="{{ old('placement_parent_code') }}" placeholder="Auto Spillover"
                           class="w-full px-3 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>
            </div>
        </div>

        <!-- Personal Info -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="John Doe"
                       class="w-full px-3 py-2.5 rounded-xl bg-slate-800/80 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required placeholder="johndoe12"
                       class="w-full px-3 py-2.5 rounded-xl bg-slate-800/80 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="john@example.com"
                       class="w-full px-3 py-2.5 rounded-xl bg-slate-800/80 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+1234567890"
                       class="w-full px-3 py-2.5 rounded-xl bg-slate-800/80 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full px-3 py-2.5 rounded-xl bg-slate-800/80 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required placeholder="••••••••"
                       class="w-full px-3 py-2.5 rounded-xl bg-slate-800/80 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>
        </div>

        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Security Transaction PIN (4-6 digits)</label>
            <input type="password" name="transaction_pin" maxlength="6" placeholder="e.g. 1234"
                   class="w-full px-3 py-2.5 rounded-xl bg-slate-800/80 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
        </div>

        <!-- Optional Starter Package -->
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Initial Membership Tier (Optional)</label>
            <select name="package_id" class="w-full px-3 py-2.5 rounded-xl bg-slate-800/80 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                <option value="">Free Member (Activate Package Later)</option>
                @foreach($packages as $pkg)
                    <option value="{{ $pkg->id }}" {{ old('package_id') == $pkg->id ? 'selected' : '' }}>
                        {{ $pkg->name }} — {{ format_currency($pkg->price) }} ({{ $pkg->bv }} BV)
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Terms -->
        <div class="pt-1">
            <label class="flex items-center gap-2 text-xs text-slate-400 cursor-pointer">
                <input type="checkbox" name="terms" required class="rounded border-slate-700 text-emerald-600 focus:ring-emerald-500 bg-slate-800">
                <span>I agree to the <a href="#" class="text-emerald-400 underline">Terms of Service</a> & <a href="#" class="text-emerald-400 underline">Compensation Policy</a>.</span>
            </label>
        </div>

        <button type="submit" class="w-full py-3.5 px-4 rounded-xl green-gradient-bg hover:opacity-95 text-white font-bold text-sm green-gradient-glow transition-all transform active:scale-95">
            Complete Registration
        </button>
    </form>

    <div class="mt-6 text-center text-xs text-slate-400">
        Already have an account? <a href="{{ route('login') }}" class="text-emerald-400 font-bold hover:underline">Sign In</a>
    </div>
</div>
@endsection
