<a href="{{ route('register', ['ref' => auth()->user()->member?->member_code, 'parent' => $parent['member_code'], 'side' => $side]) }}"
   class="flex flex-col items-center justify-center p-3 rounded-2xl bg-slate-50/50 dark:bg-slate-800/30 border-2 border-dashed border-slate-300 dark:border-slate-700 hover:border-brand-500 dark:hover:border-brand-400 hover:bg-brand-50/30 transition-all w-36 h-28 group cursor-pointer"
   title="Click to register new member on {{ ucfirst($side) }} leg of {{ $parent['member_code'] }}">
    
    <div class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 group-hover:bg-brand-100 dark:group-hover:bg-brand-950/60 text-slate-400 group-hover:text-brand-600 flex items-center justify-center mb-1.5 transition-colors">
        <i class="fa-solid fa-user-plus text-sm"></i>
    </div>

    <span class="text-xs font-bold text-slate-500 group-hover:text-brand-600 dark:group-hover:text-brand-400">Available</span>
    <span class="text-[10px] text-slate-400 font-medium">{{ ucfirst($side) }} Spot</span>
</a>
