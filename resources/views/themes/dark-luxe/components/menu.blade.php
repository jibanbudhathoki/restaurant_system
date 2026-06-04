<main class="max-w-4xl mx-auto px-6 py-24 space-y-32">
    @foreach($categories as $category)
        <section>
            <div class="text-center mb-16">
                <h2 class="text-4xl italic text-[{{ $restaurant->settings->primary_color ?? '#D4AF37' }}] mb-2">{{ $category->name }}</h2>
                <p class="text-[10px] uppercase tracking-[0.6em] text-slate-600">Curated Selection</p>
            </div>
            
            <div class="grid grid-cols-1 gap-12">
                @foreach($category->menuItems as $item)
                    <div class="flex flex-col md:flex-row md:items-baseline gap-4 group">
                        <h3 class="text-2xl group-hover:text-[{{ $restaurant->settings->primary_color ?? '#D4AF37' }}] transition-colors">{{ $item->name }}</h3>
                        <div class="hidden md:block flex-grow border-b border-dashed border-slate-800"></div>
                        <span class="text-xl font-medium text-[{{ $restaurant->settings->primary_color ?? '#D4AF37' }}]">
                            {{ $restaurant->settings->currency ?? 'NPR' }} {{ number_format($item->price, 0) }}
                        </span>
                        <p class="w-full text-slate-500 text-sm italic font-light">{{ $item->description }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach
</main>
