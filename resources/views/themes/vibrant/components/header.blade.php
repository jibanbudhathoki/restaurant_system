<!-- Vibrant Navbar -->
<nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-amber-100 px-6 py-4 flex justify-between items-center">
    <span class="text-2xl font-black italic tracking-tighter text-[{{ $restaurant->settings->primary_color ?? '#D11218' }}]">{{ $restaurant->name }}</span>
    <div class="w-10 h-10 bg-[{{ $restaurant->settings->primary_color ?? '#D11218' }}] rounded-full flex items-center justify-center text-white shadow-lg">
        <x-heroicon-s-shopping-bag class="w-5 h-5" />
    </div>
</nav>

<!-- Hero -->
<section class="px-6 py-16 text-center">
    <h1 class="text-5xl font-extrabold tracking-tight mb-4">Deliciously <span class="text-[{{ $restaurant->settings->primary_color ?? '#D11218' }}]">Different.</span></h1>
    <p class="text-slate-500 max-w-md mx-auto">{{ $restaurant->settings->site_description }}</p>
</section>
