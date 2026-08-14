@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
<div class="bg-slate-900/90 border border-slate-800/80 rounded-3xl p-8 shadow-2xl backdrop-blur-2xl">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-white">Welcome Back to Tohila</h2>
        <p class="text-xs text-slate-400 mt-1">Sign in to manage your network and financial earnings</p>
    </div>

    @if($errors->any())
        <div class="mb-5 p-3.5 rounded-xl bg-rose-950/60 border border-rose-800 text-rose-300 text-xs">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="space-y-4" id="loginForm">
        @csrf
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Email or Username</label>
            <div class="relative">
                <i class="fa-solid fa-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" name="login" id="loginInput" value="{{ old('login') }}" required autofocus
                       class="w-full pl-11 pr-4 py-3 rounded-xl bg-slate-800/80 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all outline-none"
                       placeholder="admin or member username">
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Password</label>
            </div>
            <div class="relative">
                <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="password" name="password" id="passwordInput" required
                       class="w-full pl-11 pr-4 py-3 rounded-xl bg-slate-800/80 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all outline-none"
                       placeholder="••••••••">
            </div>
        </div>

        <div class="flex items-center justify-between text-xs pt-1">
            <label class="flex items-center gap-2 text-slate-400 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-slate-700 text-emerald-600 focus:ring-emerald-500 bg-slate-800">
                <span>Remember me</span>
            </label>
        </div>

        <button type="submit" class="w-full py-3.5 px-4 rounded-xl green-gradient-bg hover:opacity-95 text-white font-bold text-sm green-gradient-glow transition-all transform active:scale-95">
            Sign In to Dashboard
        </button>
    </form>

    <!-- Quick Demo Logins -->
    <div class="mt-8 pt-6 border-t border-slate-800">
        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-400/80 mb-3 text-center">Quick Demo Access (1-Click)</p>
        <div class="grid grid-cols-2 gap-2">
            <button onclick="fillAndSubmit('admin', 'password123')" class="py-2 px-3 rounded-xl bg-emerald-950/60 hover:bg-emerald-900/60 text-emerald-300 text-xs font-semibold flex items-center justify-center gap-2 border border-emerald-800/60 transition-all">
                <i class="fa-solid fa-shield-halved"></i> Master Admin
            </button>
            <button onclick="fillAndSubmit('root', 'password123')" class="py-2 px-3 rounded-xl bg-emerald-950/60 hover:bg-emerald-900/60 text-emerald-300 text-xs font-semibold flex items-center justify-center gap-2 border border-emerald-800/60 transition-all">
                <i class="fa-solid fa-crown"></i> Corporate Root
            </button>
            <button onclick="fillAndSubmit('alex_left', 'password123')" class="py-2 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold flex items-center justify-center gap-2 border border-slate-700 transition-all">
                <i class="fa-solid fa-user"></i> Left Node (Alex)
            </button>
            <button onclick="fillAndSubmit('sarah_right', 'password123')" class="py-2 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold flex items-center justify-center gap-2 border border-slate-700 transition-all">
                <i class="fa-solid fa-user"></i> Right Node (Sarah)
            </button>
        </div>
    </div>

    <div class="mt-6 text-center text-xs text-slate-400">
        Don't have an account? <a href="{{ route('register') }}" class="text-emerald-400 font-bold hover:underline">Register New Member</a>
    </div>
</div>

<script>
    function fillAndSubmit(login, password) {
        document.getElementById('loginInput').value = login;
        document.getElementById('passwordInput').value = password;
        document.getElementById('loginForm').submit();
    }
</script>
@endsection
