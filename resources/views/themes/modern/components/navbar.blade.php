@php
    $siteName = $restaurant->settings->site_name ?? $restaurant->name;
    // Get custom pages with 'show_in_navbar' enabled
    $pages = $restaurant->pages()
        ->where('is_visible', true)
        ->where('show_in_navbar', true)
        ->get();
    
    $settings = $restaurant->settings;
@endphp

<nav class="flex items-center justify-between py-8 px-6 max-w-7xl mx-auto bg-white/80 backdrop-blur-md sticky top-0 z-50">
    <!-- Brand Logo -->
    <a href="/" class="flex items-center gap-2 group">
        @if($settings->logo)
            <img src="{{ Storage::url($settings->logo) }}" alt="{{ $siteName }}" class="h-10 w-auto object-contain">
        @else
            <span class="font-serif text-2xl font-bold tracking-tight text-slate-900 group-hover:text-blue-600 transition-colors">
                {{ $siteName }}
            </span>
        @endif
    </a>

    <!-- Desktop Navigation -->
    <div class="hidden md:flex items-center gap-10">
        <!-- Dynamic Menu Link -->
        @if($settings->show_menu_in_navbar)
            <a href="/#menu" class="text-xs font-bold uppercase tracking-[0.2em] text-slate-500 hover:text-slate-900 transition-colors">
                {{ $settings->menu_title ?? 'Menu' }}
            </a>
        @endif
        
        <!-- Dynamic Custom Pages -->
        @foreach($pages as $p)
            <a href="/{{ $p->slug }}" class="text-xs font-bold uppercase tracking-[0.2em] text-slate-500 hover:text-slate-900 transition-colors">
                {{ $p->title }}
            </a>
        @endforeach

        <!-- Dynamic CTA Button -->
        @if($settings->show_book_in_navbar)
            <a href="/#book" class="bg-slate-900 text-white text-[10px] font-bold uppercase tracking-[0.2em] px-8 py-3 rounded-full hover:bg-blue-600 hover:shadow-lg hover:shadow-blue-200 transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                {{ $settings->book_button_text ?? 'Book Now' }}
            </a>
        @endif
    </div>

    <!-- Mobile Menu Toggle -->
    <button class="md:hidden p-2 text-slate-600" id="mobile-menu-toggle">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>
</nav>
