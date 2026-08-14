<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tohila — Professional Web Installer</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">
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
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col justify-center items-center p-6 relative overflow-x-hidden">

    <!-- Ambient Green Blur Glow -->
    <div class="fixed top-10 left-1/4 w-96 h-96 bg-emerald-500/15 rounded-full filter blur-3xl pointer-events-none -z-10 animate-pulse"></div>
    <div class="fixed bottom-10 right-1/4 w-96 h-96 bg-teal-500/15 rounded-full filter blur-3xl pointer-events-none -z-10"></div>

    <div class="w-full max-w-xl bg-slate-900/90 border border-slate-800 rounded-3xl p-8 shadow-2xl backdrop-blur-2xl">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="w-12 h-12 rounded-2xl green-gradient-bg text-white flex items-center justify-center green-gradient-glow mx-auto mb-3">
                <i class="fa-solid fa-leaf text-2xl"></i>
            </div>
            <h1 class="text-2xl font-black tracking-tight text-white">Tohila Installer</h1>
            <p class="text-xs text-slate-400 mt-1">Automated Commercial MLM Setup Wizard</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-950/50 border border-rose-800 text-rose-300 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Requirements Check Table -->
        <div class="mb-6 p-4 rounded-2xl bg-slate-800/50 border border-slate-800">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">System Pre-requisites</h3>
            <div class="space-y-2 text-xs">
                @foreach($requirements as $label => $passed)
                    <div class="flex items-center justify-between">
                        <span class="text-slate-300">{{ $label }}</span>
                        @if($passed)
                            <span class="text-emerald-400 font-bold flex items-center gap-1"><i class="fa-solid fa-check"></i> Passed</span>
                        @else
                            <span class="text-rose-400 font-bold flex items-center gap-1"><i class="fa-solid fa-xmark"></i> Failed</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        @if($allPassed)
            <form action="{{ route('installer.setup') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Company / Platform Name</label>
                        <input type="text" name="company_name" value="Tohila Technologies" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Admin Username</label>
                        <input type="text" name="admin_username" value="admin" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Master Admin Name</label>
                    <input type="text" name="admin_name" value="Tohila Master Admin" required
                           class="w-full px-3 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Admin Email</label>
                        <input type="email" name="admin_email" value="admin@tohila.test" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Admin Password</label>
                        <input type="password" name="admin_password" value="password123" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white outline-none">
                    </div>
                </div>

                <div class="pt-3">
                    <button type="submit" class="w-full py-3.5 rounded-xl green-gradient-bg hover:opacity-95 text-white font-bold text-sm green-gradient-glow transition-all">
                        Execute Installation & Initialize Database
                    </button>
                </div>
            </form>
        @else
            <div class="p-4 rounded-xl bg-rose-900/30 border border-rose-800 text-rose-200 text-xs text-center">
                Please resolve the failed system requirements before continuing.
            </div>
        @endif
    </div>

</body>
</html>
