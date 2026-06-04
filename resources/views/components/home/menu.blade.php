@props(['categories' => []])

<x-ui.section id="menu" title="Our Signature Menu" subtitle="Chef's Selection">
    <div x-data="{ activeCategory: {{ $categories->first()?->id ?? 0 }} }" class="mt-12">
        <!-- Category Tabs -->
        <div class="flex flex-wrap justify-center gap-4 mb-16">
            @foreach($categories as $category)
                <button 
                    @click="activeCategory = {{ $category->id }}"
                    :class="activeCategory === {{ $category->id }} ? 'bg-orange-600 text-white' : 'bg-zinc-800/50 text-zinc-400 hover:text-zinc-100'"
                    class="px-8 py-3 rounded-full text-sm font-bold uppercase tracking-widest transition-all duration-300"
                >
                    {{ $category->name }}
                </button>
            @endforeach
        </div>

        <!-- Menu Grid -->
        @foreach($categories as $category)
            <div 
                x-show="activeCategory === {{ $category->id }}" 
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 translate-y-8"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="grid grid-cols-1 md:grid-cols-2 gap-12"
            >
                @foreach($category->menuItems as $item)
                    <div class="flex gap-6 group">
                        <div class="w-24 h-24 flex-shrink-0 overflow-hidden rounded-2xl bg-zinc-800">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-zinc-600">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow">
                            <div class="flex items-baseline justify-between mb-2">
                                <h3 class="text-xl font-serif font-bold text-zinc-100 group-hover:text-orange-500 transition-colors">
                                    {{ $item->name }}
                                </h3>
                                <div class="flex-grow border-b border-zinc-800 border-dotted mx-4 h-4"></div>
                                <span class="text-lg font-bold text-orange-500">NPR {{ number_format($item->price) }}</span>
                            </div>
                            <p class="text-zinc-500 text-sm italic">
                                {{ $item->description }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</x-ui.section>
