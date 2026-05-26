<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'inline-flex items-center gap-2']) }}>
    <span class="relative inline-flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-volt-400 to-volt-500 shadow-volt">
        <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5 text-grid-900">
            <path d="M13 2 4 14h7l-1 8 9-12h-7l1-8z" fill="currentColor"/>
        </svg>
    </span>
    <span class="flex flex-col leading-tight">
        <span class="text-base font-extrabold tracking-tight text-grid-900">VoltShare</span>
        <span class="text-[10px] uppercase tracking-[0.2em] text-grid-500">P2P Energy Trading</span>
    </span>
</a>
