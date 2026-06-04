<!-- Professional Modern Menu -->
<div id="menu" class="bg-slate-50 py-32 px-6">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-24">
            <h2 class="font-serif text-4xl md:text-5xl font-bold mb-4">
                {{ $restaurant->settings->menu_title ?? 'Our Menu' }}
            </h2>
            <div class="h-1 w-20 bg-primary-accent mx-auto"></div>
        </div>

        @foreach($categories as $category)
            <section class="mb-32">
                <div class="flex items-baseline gap-4 mb-16">
                    <h3 class="font-serif text-3xl font-bold italic">{{ $category->name }}</h3>
                    <div class="flex-grow h-[1px] bg-slate-200"></div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-20 gap-y-12">
                    @foreach($category->menuItems as $item)
                        <div class="group">
                            <div class="flex justify-between items-baseline mb-2">
                                <h4 class="text-lg font-semibold text-slate-800 group-hover:primary-accent transition-colors">
                                    {{ $item->name }}
                                </h4>
                                <div class="flex-grow mx-4 border-b border-dotted border-slate-300"></div>
                                <span class="font-bold text-slate-900">
                                    {{ $restaurant->settings->currency ?? 'NPR' }} {{ number_format($item->price, 0) }}
                                </span>
                            </div>
                            <p class="text-slate-500 text-sm leading-relaxed font-light italic">
                                {{ $item->description }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
</div>
