<x-filament-panels::page>
    <style>
        .pos-grid {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 0.75rem !important;
        }
        @media (min-width: 768px) { .pos-grid { grid-template-columns: repeat(4, minmax(0, 1fr)) !important; } }
        @media (min-width: 1024px) { .pos-grid { grid-template-columns: repeat(5, minmax(0, 1fr)) !important; } }
        @media (min-width: 1280px) { .pos-grid { grid-template-columns: repeat(6, minmax(0, 1fr)) !important; } }
        
        .pos-item-card {
            width: 100% !important;
            max-width: 200px !important;
            aspect-ratio: 1/1.2 !important;
        }
        .pos-image-container {
            width: 100% !important;
            aspect-ratio: 1/1 !important;
            overflow: hidden !important;
            border-radius: 0.5rem !important;
        }
    </style>

    <div class="grid grid-cols-12 gap-4 -mt-10">
        <!-- Left: Menu Section -->
        <div class="col-span-12 lg:col-span-9 space-y-4">
            <!-- Search & Categories -->
            <div class="fi-section rounded-xl bg-white p-2 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                <div class="flex flex-col md:flex-row gap-3 items-center">
                    <div class="w-full md:w-64">
                        <x-filament::input.wrapper prefix-icon="heroicon-m-magnifying-glass" size="sm">
                            <x-filament::input
                                type="text"
                                wire:model.live="search"
                                placeholder="Search..."
                                class="py-1"
                            />
                        </x-filament::input.wrapper>
                    </div>
                    <div class="flex gap-1.5 overflow-x-auto pb-1 scrollbar-hide flex-grow">
                        @foreach($categories as $category)
                            <button 
                                wire:click="setCategory({{ $category->id }})"
                                class="px-3 py-1 rounded-lg text-xs font-bold whitespace-nowrap transition-all {{ $activeCategoryId == $category->id ? 'bg-primary-600 text-white' : 'bg-gray-100 dark:bg-white/5 text-gray-600 dark:text-gray-400 hover:bg-gray-200' }}"
                            >
                                {{ $category->name }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Items Grid (Forced) -->
            <div class="pos-grid">
                @forelse($this->getViewData()['menuItems'] as $item)
                    <button 
                        wire:click="addToCart({{ $item->id }})"
                        class="pos-item-card fi-section rounded-xl bg-white p-2 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 hover:ring-primary-500 transition-all group text-left flex flex-col"
                    >
                        <div class="pos-image-container bg-gray-100 dark:bg-gray-800 mb-2 relative">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <x-heroicon-o-cake class="text-gray-300 dark:text-gray-700" style="width: 1.5rem; height: 1.5rem;" />
                                </div>
                            @endif
                            <div class="absolute bottom-1 right-1">
                                <span class="bg-primary-600 text-white text-[10px] font-black px-1.5 py-0.5 rounded shadow-sm">
                                    {{ number_format($item->price) }}
                                </span>
                            </div>
                        </div>
                        <span class="font-bold text-[11px] text-gray-950 dark:text-white line-clamp-1 leading-tight">{{ $item->name }}</span>
                    </button>
                @empty
                    <div class="col-span-full py-12 text-center w-full">
                        <p class="text-gray-500 text-sm">No items found.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right: Cart Section -->
        <div class="col-span-12 lg:col-span-3">
            <div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 flex flex-col h-[calc(100vh-8rem)] sticky top-20">
                <div class="p-3 border-b border-gray-100 dark:border-white/5 flex items-center justify-between">
                    <h2 class="text-sm font-bold flex items-center gap-2 text-gray-950 dark:text-white">
                        <x-heroicon-o-shopping-bag class="w-4 h-4 text-primary-500" />
                        Ticket
                    </h2>
                </div>

                <!-- Table Selection -->
                <div class="p-2 bg-gray-50/50 dark:bg-white/5 border-b border-gray-100 dark:border-white/5">
                    <x-filament::input.wrapper size="sm">
                        <x-filament::input.select wire:model="selectedTableId" class="text-xs font-bold py-1">
                            <option value="">Table / Guest</option>
                            @foreach($this->getViewData()['tables'] as $table)
                                <option value="{{ $table->id }}">{{ $table->name }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                <!-- Cart Items -->
                <div class="flex-grow overflow-y-auto p-2 space-y-2">
                    @forelse($items as $id => $item)
                        <div class="flex items-center justify-between gap-2 group">
                            <div class="flex-grow">
                                <span class="font-bold text-[12px] text-gray-950 dark:text-white block leading-tight">{{ $item['name'] }}</span>
                                <span class="text-[10px] text-gray-500">NPR {{ number_format($item['price']) }}</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <div class="flex items-center bg-gray-100 dark:bg-white/5 rounded p-0.5">
                                    <button wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] - 1 }})" class="w-5 h-5 flex items-center justify-center text-gray-500">-</button>
                                    <span class="text-[10px] font-bold w-4 text-center dark:text-white">{{ $item['quantity'] }}</span>
                                    <button wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] + 1 }})" class="w-5 h-5 flex items-center justify-center text-gray-500">+</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="h-full flex flex-col items-center justify-center text-gray-400 py-8 text-center">
                            <x-heroicon-o-document-plus class="opacity-20 mb-2" style="width: 2.5rem; height: 2.5rem;" />
                            <p class="text-[10px] uppercase tracking-widest font-bold opacity-50">Empty Ticket</p>
                        </div>
                    @endforelse
                </div>

                <!-- Footer -->
                <div class="p-3 border-t border-gray-100 dark:border-white/5 bg-gray-50/50 dark:bg-white/5 rounded-b-xl space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-medium text-gray-500">Total</span>
                        <span class="text-lg font-black text-primary-600 dark:text-primary-400">NPR {{ number_format($this->total) }}</span>
                    </div>
                    
                    <x-filament::button 
                        wire:click="placeOrder" 
                        size="sm" 
                        class="w-full"
                        icon="heroicon-m-bolt"
                        :disabled="empty($items) || !$selectedTableId"
                    >
                        Checkout
                    </x-filament::button>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
