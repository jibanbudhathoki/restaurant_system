<x-layouts.platform>
    <div class="bg-slate-50 pt-16 pb-32">
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            <a href="{{ route('landing.blog') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-[#D11218] transition-colors mb-10">
                <x-heroicon-m-arrow-left class="w-4 h-4 mr-2" /> Back to Blog
            </a>
            
            <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
                <img src="{{ $blog['image'] }}" alt="{{ $blog['title'] }}" class="w-full h-80 object-cover">
                
                <div class="p-10 lg:p-16">
                    <div class="flex items-center gap-4 text-sm font-medium text-slate-500 mb-6">
                        <span class="bg-red-50 text-[#D11218] px-3 py-1 rounded-full">{{ $blog['author'] }}</span>
                        <span>{{ $blog['date'] }}</span>
                    </div>
                    
                    <h1 class="text-3xl md:text-5xl font-[900] tracking-tight text-slate-900 mb-10 leading-tight">
                        {{ $blog['title'] }}
                    </h1>
                    
                    <div class="prose prose-lg prose-slate max-w-none prose-headings:font-bold prose-a:text-[#D11218] hover:prose-a:text-[#b00f14]">
                        {!! $blog['content'] !!}
                    </div>
                </div>
            </div>
            
            <div class="mt-16 text-center">
                <h3 class="text-2xl font-bold text-slate-900 mb-6">Ready to upgrade your restaurant?</h3>
                <a href="{{ route('saas.register') }}" class="bg-[#D11218] text-white px-8 py-4 rounded-xl text-lg font-bold hover:bg-[#b00f14] transition-all shadow-xl shadow-red-100 inline-block">
                    Start Your Free Trial
                </a>
            </div>
        </div>
    </div>
</x-layouts.platform>
