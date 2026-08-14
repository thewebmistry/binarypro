<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('theme') === 'dark', sidebarOpen: false }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ site_name() }} — @yield('title', 'Professional Binary MLM')</title>

    <!-- Tailwind CSS 4 & AlpineJS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                            950: '#022c22',
                        },
                        accent: {
                            emerald: '#10b981',
                            amber: '#f59e0b',
                            rose: '#f43f5e',
                            cyan: '#06b6d4',
                            teal: '#14b8a6',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Google Fonts & FontAwesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }
        .dark .glass-card {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }
        .green-gradient-bg {
            background: linear-gradient(135deg, #059669 0%, #10b981 50%, #0d9488 100%);
        }
        .green-gradient-glow {
            box-shadow: 0 10px 30px -5px rgba(16, 185, 129, 0.35);
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 min-h-screen flex flex-col transition-colors duration-200 relative overflow-x-hidden">

    <!-- Ambient Green Blur Glow Background Decorations -->
    <div class="fixed top-0 -left-20 w-96 h-96 bg-emerald-500/10 dark:bg-emerald-500/15 rounded-full filter blur-3xl pointer-events-none -z-10 animate-pulse"></div>
    <div class="fixed top-1/3 -right-20 w-96 h-96 bg-teal-500/10 dark:bg-teal-500/15 rounded-full filter blur-3xl pointer-events-none -z-10"></div>
    <div class="fixed bottom-0 left-1/3 w-96 h-96 bg-emerald-600/10 dark:bg-emerald-600/10 rounded-full filter blur-3xl pointer-events-none -z-10"></div>

    <div class="flex flex-1 min-h-screen">
        <!-- Sidebar Navigation -->
        <aside class="fixed inset-y-0 left-0 z-40 w-64 bg-white/90 dark:bg-slate-900/90 backdrop-blur-xl border-r border-slate-200/80 dark:border-slate-800/80 transform lg:transform-none lg:static transition-transform duration-200 flex flex-col"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            
            <!-- Brand Logo -->
            <div class="h-16 flex items-center justify-between px-6 border-b border-slate-100 dark:border-slate-800/60">
                <a href="{{ auth()->user()?->isAdmin() ? route('admin.dashboard') : route('member.dashboard') }}" class="flex items-center gap-3 font-extrabold text-xl tracking-tight text-emerald-600 dark:text-emerald-400">
                    <div class="w-10 h-10 rounded-2xl green-gradient-bg text-white flex items-center justify-center green-gradient-glow">
                        <i class="fa-solid fa-leaf text-lg"></i>
                    </div>
                    <span class="text-slate-900 dark:text-white font-black tracking-tight text-2xl">Tohila</span>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <div class="flex-1 overflow-y-auto px-4 py-6 space-y-1">
                @if(auth()->user()?->isAdmin())
                    <!-- Admin Navigation -->
                    <div class="px-3 py-2 text-[11px] font-extrabold uppercase tracking-wider text-emerald-600/80 dark:text-emerald-400/80">Master Control</div>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('admin.dashboard') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-chart-pie w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.members.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('admin.members*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-users w-5"></i>
                        <span>Members Network</span>
                    </a>
                    <a href="{{ route('admin.genealogy.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('admin.genealogy*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-sitemap w-5"></i>
                        <span>Genealogy Tree</span>
                    </a>
                    <a href="{{ route('admin.commissions.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('admin.commissions*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-calculator w-5"></i>
                        <span>Matching & Cycles</span>
                    </a>
                    <a href="{{ route('admin.withdrawals.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('admin.withdrawals*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-hand-holding-dollar w-5"></i>
                        <span>Payouts Desk</span>
                    </a>
                    <a href="{{ route('admin.kyc.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('admin.kyc*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-id-card w-5"></i>
                        <span>KYC Verification</span>
                    </a>
                    <a href="{{ route('admin.epins.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('admin.epins*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-key w-5"></i>
                        <span>E-PIN Manager</span>
                    </a>

                    <div class="px-3 py-2 mt-4 text-[11px] font-extrabold uppercase tracking-wider text-emerald-600/80 dark:text-emerald-400/80">Configuration</div>
                    <a href="{{ route('admin.compensation.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('admin.compensation*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-sliders w-5"></i>
                        <span>MLM Plan Engine</span>
                    </a>
                    <a href="{{ route('admin.packages.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('admin.packages*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-box-open w-5"></i>
                        <span>Packages & BV</span>
                    </a>
                    <a href="{{ route('admin.ranks.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('admin.ranks*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-award w-5"></i>
                        <span>Ranks & Rewards</span>
                    </a>
                    <a href="{{ route('admin.audit.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('admin.audit*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-shield-halved w-5"></i>
                        <span>Audit Trails</span>
                    </a>
                    <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('admin.settings*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-gear w-5"></i>
                        <span>Settings</span>
                    </a>
                @else
                    <!-- Member Navigation -->
                    <div class="px-3 py-2 text-[11px] font-extrabold uppercase tracking-wider text-emerald-600/80 dark:text-emerald-400/80">Member Portal</div>
                    <a href="{{ route('member.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('member.dashboard') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-gauge-high w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('member.genealogy.binary') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('member.genealogy.binary') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-sitemap w-5"></i>
                        <span>Binary Tree</span>
                    </a>
                    <a href="{{ route('member.genealogy.sponsor') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('member.genealogy.sponsor') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-users-line w-5"></i>
                        <span>Direct Referrals</span>
                    </a>
                    <a href="{{ route('member.wallets.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('member.wallets*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-wallet w-5"></i>
                        <span>Wallets & Transfer</span>
                    </a>
                    <a href="{{ route('member.epins.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('member.epins*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-key w-5"></i>
                        <span>E-PINs</span>
                    </a>
                    <a href="{{ route('member.packages.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('member.packages*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-cubes w-5"></i>
                        <span>Packages & Upgrade</span>
                    </a>
                    <a href="{{ route('member.withdrawals.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('member.withdrawals*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-money-bill-transfer w-5"></i>
                        <span>Withdraw Payout</span>
                    </a>
                    <a href="{{ route('member.kyc.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('member.kyc*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-id-card-clip w-5"></i>
                        <span>KYC Compliance</span>
                    </a>
                    <a href="{{ route('member.profile.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-sm transition-all {{ request()->routeIs('member.profile*') ? 'green-gradient-bg text-white green-gradient-glow' : 'text-slate-600 dark:text-slate-400 hover:bg-emerald-50/80 dark:hover:bg-emerald-950/30 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <i class="fa-solid fa-user-shield w-5"></i>
                        <span>Profile & Security</span>
                    </a>
                @endif
            </div>

            <!-- User Brief Footer -->
            <div class="p-4 border-t border-slate-100 dark:border-slate-800/60 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl green-gradient-bg flex items-center justify-center font-extrabold text-white text-sm shadow-md shadow-emerald-500/20">
                        {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="truncate">
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-200 truncate">{{ auth()->user()?->name }}</p>
                        <p class="text-xs text-slate-400">{{ auth()->user()?->member?->member_code ?? auth()->user()?->role }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-slate-400 hover:text-rose-500 transition-colors p-2" title="Logout">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Navbar -->
            <header class="h-16 bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl border-b border-slate-200/80 dark:border-slate-800/80 flex items-center justify-between px-4 sm:px-6 lg:px-8 z-20">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 text-slate-500 hover:text-slate-700">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <h1 class="text-lg font-extrabold text-slate-800 dark:text-white">@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Referral Link Quick Copy (for Members) -->
                    @if(auth()->user()?->member)
                        <div x-data="{ copied: false }" class="hidden md:flex items-center gap-2 bg-emerald-50/60 dark:bg-emerald-950/30 border border-emerald-200/60 dark:border-emerald-800/40 px-3 py-1.5 rounded-xl text-xs font-mono text-emerald-800 dark:text-emerald-300">
                            <span>Ref: {{ auth()->user()->member->member_code }}</span>
                            <button @click="navigator.clipboard.writeText('{{ url('/register?ref=' . auth()->user()->member->member_code) }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                    class="text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 font-bold ml-1">
                                <span x-show="!copied"><i class="fa-regular fa-copy"></i></span>
                                <span x-show="copied" x-cloak class="text-emerald-500"><i class="fa-solid fa-check"></i></span>
                            </button>
                        </div>
                    @endif

                    <!-- Theme Toggle -->
                    <button @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')" 
                            class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center justify-center hover:bg-slate-200 transition-colors">
                        <i x-show="!darkMode" class="fa-solid fa-moon"></i>
                        <i x-show="darkMode" x-cloak class="fa-solid fa-sun text-amber-400"></i>
                    </button>
                </div>
            </header>

            <!-- Alerts / Notifications -->
            <div class="px-4 sm:px-6 lg:px-8 pt-4">
                @if(session('success'))
                    <div class="mb-4 p-4 rounded-2xl bg-emerald-50/90 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 flex items-center gap-3 shadow-sm">
                        <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
                        <span class="font-semibold text-sm">{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-4 rounded-2xl bg-rose-50/90 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 shadow-sm">
                        <div class="flex items-center gap-2 font-bold mb-1">
                            <i class="fa-solid fa-triangle-exclamation text-rose-500"></i>
                            <span>Please fix the following issues:</span>
                        </div>
                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Page Body Content -->
            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6">
                @yield('content')
            </main>

            <!-- App Footer -->
            <footer class="py-4 px-8 border-t border-slate-200/80 dark:border-slate-800/80 text-center text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} {{ company_name() }}. All Rights Reserved.</p>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
