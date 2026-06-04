<x-layouts.platform>
    <div class="relative overflow-hidden bg-white pt-24 pb-32">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-[0.02]"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[500px] opacity-20 pointer-events-none">
            <div class="absolute inset-0 bg-gradient-to-r from-red-200 to-rose-200 blur-[100px] rounded-full mix-blend-multiply"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-[#D11218] font-bold tracking-wider uppercase text-sm bg-red-50 px-4 py-1.5 rounded-full inline-block mb-6">Our Blog</span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-[900] tracking-tighter text-slate-900 mb-6 leading-tight">
                    Insights & Updates
                </h1>
                <p class="text-xl text-slate-600 leading-relaxed">
                    Discover the latest trends, tips, and strategies for growing your restaurant business.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($blogs as $slug => $blog)
                <a href="{{ route('landing.blog.detail', $slug) }}" class="group block bg-white rounded-2xl overflow-hidden shadow-lg shadow-slate-100 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-slate-100 flex flex-col h-full">
                    <div class="relative h-60 overflow-hidden">
                        <img src="{{ $blog['image'] }}" alt="{{ $blog['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    </div>
                    <div class="p-8 flex flex-col flex-grow">
                        <div class="flex items-center gap-3 text-sm text-slate-500 mb-4">
                            <span class="font-medium text-[#D11218]">{{ $blog['author'] }}</span>
                            <span>&bull;</span>
                            <span>{{ $blog['date'] }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-[#D11218] transition-colors line-clamp-2">
                            {{ $blog['title'] }}
                        </h3>
                        <p class="text-slate-600 line-clamp-3 mb-6 flex-grow">
                            {{ $blog['excerpt'] }}
                        </p>
                        <div class="flex items-center font-bold text-[#D11218] mt-auto">
                            Read Article <x-heroicon-m-arrow-right class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" />
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.platform>
