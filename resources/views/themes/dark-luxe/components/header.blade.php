<!-- Dark Luxe Header -->
<header class="h-[60vh] flex flex-col items-center justify-center relative overflow-hidden text-center px-6">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent to-[#0a0a0a] z-10"></div>
    <div class="relative z-20">
        <h1 class="text-6xl md:text-8xl font-black mb-4 italic text-[{{ $restaurant->settings->primary_color ?? '#D4AF37' }}]">{{ $restaurant->name }}</h1>
        <div class="h-1 w-24 bg-[{{ $restaurant->settings->primary_color ?? '#D4AF37' }}] mx-auto mb-6"></div>
        <p class="text-lg uppercase tracking-[0.5em] text-slate-400">{{ $restaurant->settings->site_description }}</p>
    </div>
</header>
