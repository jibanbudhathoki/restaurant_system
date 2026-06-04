<x-layouts.platform>
    <section class="pt-32 pb-20 overflow-hidden relative">
        <div class="absolute top-0 right-0 w-[50%] h-[50%] bg-[#D11218]/5 blur-[120px] rounded-full pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center mb-6">
                        @svg('heroicon-o-' . $feature['icon'], 'w-8 h-8 text-[#D11218]')
                    </div>
                    <span class="inline-block px-4 py-1.5 mb-6 text-sm font-bold tracking-widest text-[#D11218] uppercase bg-red-50 rounded-full">
                        Feature Spotlight
                    </span>
                    <h1 class="text-4xl md:text-5xl font-black text-slate-900 mb-6 leading-tight">
                        {{ $feature['title'] }}
                    </h1>
                    <p class="text-xl text-slate-600 mb-8 leading-relaxed font-medium">
                        {{ $feature['subtitle'] }}
                    </p>
                    <p class="text-lg text-slate-500 mb-10 leading-relaxed">
                        {{ $feature['description'] }}
                    </p>
                    <div class="flex items-center gap-4">
                        <x-ui.button variant="primary" size="lg" href="{{ route('saas.register') }}" class="bg-[#D11218] hover:bg-[#b00f14] text-white">
                            Try It Free
                        </x-ui.button>
                        <a href="{{ route('landing.pricing') }}" class="text-slate-600 font-semibold hover:text-[#D11218] transition-colors px-6 py-3">
                            View Pricing
                        </a>
                    </div>
                </div>
                <div class="relative">
                    <div class="aspect-square bg-slate-50 rounded-[3rem] border border-gray-100 shadow-2xl overflow-hidden relative group">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#D11218]/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <!-- Placeholder for feature screenshot -->
                        <div class="absolute inset-8 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center">
                            @svg('heroicon-o-' . $feature['icon'], 'w-24 h-24 text-gray-200')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('landing.sections.cta')
</x-layouts.platform>
