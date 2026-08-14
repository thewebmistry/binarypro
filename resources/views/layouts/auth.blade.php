<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('theme') === 'dark' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ site_name() }} — @yield('title', 'Authentication')</title>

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
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .green-gradient-bg {
            background: linear-gradient(135deg, #059669 0%, #10b981 50%, #0d9488 100%);
        }
        .green-gradient-glow {
            box-shadow: 0 10px 30px -5px rgba(16, 185, 129, 0.35);
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col justify-center items-center p-4 relative overflow-x-hidden">

    <!-- Ambient Green Blur Glow -->
    <div class="fixed top-10 left-1/4 w-96 h-96 bg-emerald-500/15 rounded-full filter blur-3xl pointer-events-none -z-10 animate-pulse"></div>
    <div class="fixed bottom-10 right-1/4 w-96 h-96 bg-teal-500/15 rounded-full filter blur-3xl pointer-events-none -z-10"></div>

    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center gap-3 font-black text-3xl tracking-tight text-white">
                <div class="w-12 h-12 rounded-2xl green-gradient-bg text-white flex items-center justify-center green-gradient-glow">
                    <i class="fa-solid fa-leaf text-2xl"></i>
                </div>
                <span>Tohila</span>
            </a>
            <p class="text-xs text-emerald-400/80 mt-2 font-bold tracking-widest uppercase">ENTERPRISE BINARY MLM PLATFORM</p>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-950/80 border border-emerald-800 text-emerald-200 text-sm flex items-center gap-3 shadow-lg">
                <i class="fa-solid fa-circle-check text-emerald-400"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </div>

</body>
</html>
