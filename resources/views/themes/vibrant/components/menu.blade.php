<main class="max-w-5xl mx-auto px-6 pb-24 space-y-20">
    @foreach($categories as $category)
        <div>
            <h2 class="text-3xl font-extrabold mb-8 flex items-center gap-4">
                {{ $category->name }}
                <div class="h-[2px] flex-grow bg-amber-100"></div>
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($category->menuItems as $item)
                    <div class="bg-white p-6 rounded-[2rem] border border-amber-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all group">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-xl font-bold group-hover:text-[{{ $restaurant->settings->primary_color ?? '#D11218' }}] transition-colors">{{ $item->name }}</h3>
                            <span class="bg-[{{ $restaurant->settings->primary_color ?? '#D11218' }}] text-white px-4 py-1 rounded-full text-sm font-bold">
                                {{ $restaurant->settings->currency ?? 'NPR' }} {{ number_format($item->price, 0) }}
                            </span>
                        </div>
                        <p class="text-slate-500 text-sm leading-relaxed">{{ $item->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</main>
