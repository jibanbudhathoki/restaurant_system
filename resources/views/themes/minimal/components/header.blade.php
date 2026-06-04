<!-- Minimal Header -->
<header class="py-12 border-b border-gray-50 text-center">
    <h1 class="text-4xl font-light tracking-widest uppercase mb-2">{{ $restaurant->name }}</h1>
    <p class="text-slate-400 text-sm uppercase tracking-widest">{{ $restaurant->settings->site_description ?? 'Fine Dining Experience' }}</p>
</header>
