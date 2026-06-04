@php
    $ensureUrl = function($url) {
        if (!$url) return '#';
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }
        return 'https://' . ltrim($url, '/');
    };
    
    // Only show pages that have 'show_in_footer' enabled
    $pages = $restaurant->pages()
        ->where('is_visible', true)
        ->where('show_in_footer', true)
        ->get();
@endphp

<!-- Strict Horizontal Modern Footer -->
<footer class="bg-white border-t border-slate-100 py-16 px-6">
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col lg:flex-row justify-between items-start gap-12 lg:gap-8">
            
            <!-- Brand Column -->
            <div class="lg:w-1/4">
                <h2 class="font-serif text-2xl font-bold italic text-slate-900 mb-4">{{ $restaurant->settings->site_name ?? $restaurant->name }}</h2>
                <p class="text-slate-500 text-xs leading-relaxed font-light italic">
                    {{ $restaurant->settings->footer_text ?? 'Crafting memorable experiences through culinary excellence.' }}
                </p>
            </div>

            <!-- Quick Links Column -->
            <div class="lg:w-1/5">
                <h3 class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-400 mb-6">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="/#menu" class="text-xs text-slate-500 hover:primary-accent transition-colors">Our Menu</a></li>
                    @foreach($pages as $p)
                        <li>
                            <a href="/{{ $p->slug }}" class="text-xs text-slate-500 hover:primary-accent transition-colors">
                                {{ $p->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Contact Column -->
            <div class="lg:w-1/4">
                <h3 class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-400 mb-6">Contact</h3>
                <p class="text-slate-600 text-xs italic mb-4 leading-relaxed">{{ $restaurant->settings->address }}</p>
                <div class="space-y-1">
                    <p class="text-slate-900 text-xs font-semibold">{{ $restaurant->settings->contact_phone }}</p>
                    <p class="text-slate-400 text-[10px]">{{ $restaurant->settings->contact_email }}</p>
                </div>
            </div>

            <!-- Social Column -->
            <div class="lg:w-1/5 lg:text-right">
                <h3 class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-400 mb-6">Follow Us</h3>
                <div class="flex lg:justify-end gap-6">
                    @if($restaurant->settings->facebook_url)
                        <a href="{{ $ensureUrl($restaurant->settings->facebook_url) }}" target="_blank" class="text-slate-400 hover:text-blue-600 hover:scale-110 transition-all duration-300">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                    @endif
                    @if($restaurant->settings->instagram_url)
                        <a href="{{ $ensureUrl($restaurant->settings->instagram_url) }}" target="_blank" class="text-slate-400 hover:text-pink-600 hover:scale-110 transition-all duration-300">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    @endif
                    @if($restaurant->settings->twitter_url)
                        <a href="{{ $ensureUrl($restaurant->settings->twitter_url) }}" target="_blank" class="text-slate-400 hover:text-black hover:scale-110 transition-all duration-300">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                    @endif
                    @if($restaurant->settings->youtube_url)
                        <a href="{{ $ensureUrl($restaurant->settings->youtube_url) }}" target="_blank" class="text-slate-400 hover:text-red-600 hover:scale-110 transition-all duration-300">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-slate-50 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-slate-400 text-[9px] uppercase tracking-[0.4em]">© {{ date('Y') }} {{ $restaurant->settings->site_name ?? $restaurant->name }}. All Rights Reserved.</p>
            <p class="text-slate-300 text-[9px] uppercase tracking-[0.6em]">Powered by NepCafe</p>
        </div>
    </div>
</footer>
