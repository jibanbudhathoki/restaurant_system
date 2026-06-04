<!-- Professional Modern Header -->
<header class="relative bg-white pt-32 pb-24 px-6 overflow-hidden">
    <!-- Subtle Background Element -->
    <div class="absolute top-0 right-0 w-1/3 h-full bg-slate-50 -skew-x-12 translate-x-1/2 z-0"></div>

    <div class="max-w-6xl mx-auto relative z-10">
        <div class="flex flex-col md:flex-row items-center gap-16">
            <div class="md:w-1/2 text-left">
                <p class="text-xs font-bold tracking-[0.4em] uppercase primary-accent mb-6">
                    @if($restaurant->settings->established_year)
                        Established {{ $restaurant->settings->established_year }}
                    @endif
                </p>
                <h1 class="font-serif text-5xl md:text-7xl font-bold text-slate-900 mb-8 leading-tight">
                    @php
                        $title = $restaurant->settings->home_page_title ?? 'A Legacy of Fine Dining.';
                        $parts = explode(' ', $title);
                        $last = array_pop($parts);
                        $first = implode(' ', $parts);
                    @endphp
                    {!! $first !!} <br/>
                    <span class="italic font-normal">{!! $last !!}</span>
                </h1>
                <p class="text-lg text-slate-500 max-w-md leading-relaxed font-light mb-10">
                    {{ $restaurant->settings->hero_subtitle ?? 'Dedicated to providing a unique culinary journey through authentic flavors and modern techniques.' }}
                </p>
                <div class="flex gap-4">
                    <a href="#menu" class="px-8 py-4 bg-slate-900 text-white rounded-full font-medium hover:bg-slate-800 transition-colors shadow-lg">
                        {{ $restaurant->settings->explore_button_text ?? 'Explore Menu' }}
                    </a>
                </div>
            </div>
            
            <div class="md:w-1/2">
                <div class="relative w-full max-w-lg mx-auto">
                    <div class="absolute -inset-4 bg-slate-100 rounded-[2rem] rotate-3"></div>
                    
                    <div class="relative z-10 w-full aspect-[4/3] rounded-[2rem] overflow-hidden shadow-2xl">
                        @if($restaurant->settings->hero_image)
                            <img src="{{ Storage::url($restaurant->settings->hero_image) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover hover:scale-110 transition-all duration-700">
                        @else
                            <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?q=80&w=2070&auto=format&fit=crop" alt="Dining Experience" class="w-full h-full object-cover grayscale-[20%] hover:grayscale-0 transition-all duration-700">
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
