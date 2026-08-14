<div x-data="{ popover: false }" class="relative inline-block" @mouseenter="popover = true" @mouseleave="popover = false">
    <!-- Node Avatar & Badge Card -->
    <a href="{{ route('member.genealogy.binary', ['root' => $node['member_code']]) }}"
       class="flex flex-col items-center p-3 rounded-2xl bg-white dark:bg-slate-800 border-2 {{ $node['status'] === 'active' ? 'border-emerald-500 shadow-emerald-500/10' : 'border-amber-400 shadow-amber-400/10' }} shadow-lg hover:scale-105 transition-all w-36 cursor-pointer">
        
        <!-- Side Tag -->
        @if(isset($side))
            <span class="text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-500 mb-1.5">{{ $side }}</span>
        @endif

        <!-- Avatar -->
        <div class="w-12 h-12 rounded-full {{ $node['status'] === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }} flex items-center justify-center font-bold text-lg mb-1.5">
            {{ strtoupper(substr($node['name'], 0, 1)) }}
        </div>

        <p class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate w-full text-center">{{ $node['name'] }}</p>
        <p class="text-[10px] font-mono text-slate-400">{{ $node['member_code'] }}</p>
        
        <div class="mt-1 flex items-center gap-1">
            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-brand-50 dark:bg-brand-950/50 text-brand-600 dark:text-brand-400 border border-brand-200 dark:border-brand-800">{{ $node['package'] }}</span>
        </div>
    </a>

    <!-- Hover Volume Popover -->
    <div x-show="popover" x-cloak x-transition
         class="absolute z-50 bottom-full left-1/2 -translate-x-1/2 mb-2 w-56 p-4 rounded-2xl bg-slate-900 text-white shadow-2xl text-left border border-slate-700 pointer-events-none">
        <div class="flex items-center justify-between border-b border-slate-800 pb-2 mb-2">
            <div>
                <p class="font-bold text-xs">{{ $node['name'] }}</p>
                <p class="text-[10px] font-mono text-slate-400">{{ $node['member_code'] }}</p>
            </div>
            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $node['status'] === 'active' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-amber-500/20 text-amber-400' }}">
                {{ strtoupper($node['status']) }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-2 text-[11px]">
            <div>
                <p class="text-slate-400">Left Count:</p>
                <p class="font-bold">{{ $node['stats']['left_count'] }}</p>
            </div>
            <div>
                <p class="text-slate-400">Right Count:</p>
                <p class="font-bold">{{ $node['stats']['right_count'] }}</p>
            </div>
            <div>
                <p class="text-slate-400">Left BV:</p>
                <p class="font-bold text-emerald-400">{{ number_format($node['stats']['total_left_bv'], 1) }}</p>
            </div>
            <div>
                <p class="text-slate-400">Right BV:</p>
                <p class="font-bold text-cyan-400">{{ number_format($node['stats']['total_right_bv'], 1) }}</p>
            </div>
            <div>
                <p class="text-slate-400">Carry Left:</p>
                <p class="font-bold text-amber-400">{{ number_format($node['stats']['carry_forward_left'], 1) }}</p>
            </div>
            <div>
                <p class="text-slate-400">Carry Right:</p>
                <p class="font-bold text-amber-400">{{ number_format($node['stats']['carry_forward_right'], 1) }}</p>
            </div>
        </div>
    </div>
</div>
