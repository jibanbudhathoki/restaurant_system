<main class="max-w-4xl mx-auto px-6 py-20">
    @foreach($categories as $category)
        <div class="mb-24">
            <h2 class="text-xs font-bold uppercase tracking-[0.3em] text-slate-400 border-b border-slate-100 pb-4 mb-10 text-center">
                {{ $category->name }}
            </h2>
            
            <div class="space-y-12">
                @foreach($category->menuItems as $item)
                    <div class="flex flex-col items-center text-center">
                        <h3 class="text-xl font-medium text-slate-900 mb-2">{{ $item->name }}</h3>
                        <p class="text-slate-500 text-sm leading-relaxed max-w-lg mb-4">{{ $item->description }}</p>
                        <span class="text-lg font-semibold text-[{{ $restaurant->settings->primary_color ?? '#000000' }}]">
                            {{ $restaurant->settings->currency ?? 'NPR' }} {{ number_format($item->price, 2) }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</main>
