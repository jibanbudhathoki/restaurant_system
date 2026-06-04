<footer class="py-32 px-6 border-t border-slate-900 text-center bg-black/40">
    <div class="mb-12">
        <p class="text-[{{ $restaurant->settings->primary_color ?? '#D4AF37' }}] text-2xl italic mb-2">{{ $restaurant->name }}</p>
        <p class="text-slate-500 text-sm max-w-xs mx-auto">{{ $restaurant->settings->address }}</p>
    </div>
    <div class="text-[10px] text-slate-700 uppercase tracking-[0.5em]">
        Exclusively managed by NepCafe Platform
    </div>
</footer>
