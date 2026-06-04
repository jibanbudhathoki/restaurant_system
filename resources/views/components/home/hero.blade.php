<section class="relative h-screen flex items-center overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        @if(\App\Models\Setting::s()->hero_image)
            <img src="{{ Storage::url(\App\Models\Setting::s()->hero_image) }}" alt="{{ \App\Models\Setting::s()->site_name }}" class="w-full h-full object-cover scale-105 animate-slow-zoom">
        @else
            <img src="{{ asset('images/hero.png') }}" alt="Gourmet Haven" class="w-full h-full object-cover scale-105 animate-slow-zoom">
        @endif
        <div class="absolute inset-0 bg-gradient-to-r from-zinc-950 via-zinc-950/80 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent to-transparent"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-12 lg:px-24 w-full">
        <div class="max-w-2xl">
            @if(\App\Models\Setting::s()->established_year)
                <span class="inline-block px-4 py-1.5 mb-6 text-xs font-bold tracking-[0.2em] text-orange-500 uppercase border border-orange-500/30 rounded-full bg-orange-500/10 backdrop-blur-sm">
                    Established {{ \App\Models\Setting::s()->established_year }}
                </span>
            @endif
            <h1 class="text-6xl md:text-8xl font-serif font-bold text-zinc-100 mb-8 leading-[1.1]">
                {!! \App\Models\Setting::s()->home_page_title ?? 'Culinary Art <br> <span class="text-orange-600">Redefined</span>' !!}
            </h1>
            <p class="text-xl text-zinc-400 mb-12 leading-relaxed max-w-lg">
                {{ \App\Models\Setting::s()->hero_subtitle ?? 'Discover a world where traditional flavors meet modern innovation. Join us for an extraordinary dining experience.' }}
            </p>
            <div class="flex flex-col sm:flex-row items-start gap-6">
                <x-ui.button variant="primary" size="lg" href="#menu">
                    {{ \App\Models\Setting::s()->explore_button_text ?? 'Explore Our Menu' }}
                </x-ui.button>
                <x-ui.button variant="outline" size="lg" href="#contact">
                    {{ \App\Models\Setting::s()->book_button_text ?? 'Book A Table' }}
                </x-ui.button>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-12 left-1/2 -translate-x-1/2 flex flex-col items-center gap-4 animate-bounce opacity-50">
        <span class="text-[10px] font-bold tracking-[0.3em] uppercase text-zinc-500 vertical-text">Scroll</span>
        <div class="w-px h-12 bg-gradient-to-b from-orange-600 to-transparent"></div>
    </div>
</section>

<style>
    @keyframes slow-zoom {
        0% { transform: scale(1); }
        100% { transform: scale(1.1); }
    }
    .animate-slow-zoom {
        animation: slow-zoom 20s infinite alternate ease-in-out;
    }
    .vertical-text {
        writing-mode: vertical-rl;
    }
</style>
