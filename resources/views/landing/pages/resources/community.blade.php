<x-layouts.platform>
    <div class="relative overflow-hidden bg-white pt-24 pb-32">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[500px] opacity-20 pointer-events-none">
            <div class="absolute inset-0 bg-gradient-to-r from-emerald-200 to-teal-200 blur-[100px] rounded-full mix-blend-multiply"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-[#D11218] font-bold tracking-wider uppercase text-sm bg-red-50 px-4 py-1.5 rounded-full inline-block mb-6">Community</span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-[900] tracking-tighter text-slate-900 mb-6 leading-tight">
                    Join Our Community
                </h1>
                <p class="text-xl text-slate-600 leading-relaxed">
                    Connect with thousands of restaurant owners, share ideas, and learn from the best in the industry.
                </p>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-20">
                @php
                    $stats = [
                        ['value' => '12K+', 'label' => 'Members'],
                        ['value' => '3.5K+', 'label' => 'Discussions'],
                        ['value' => '850+', 'label' => 'Restaurants'],
                        ['value' => '24/7', 'label' => 'Active Support'],
                    ];
                @endphp
                @foreach($stats as $stat)
                <div class="text-center bg-slate-50 rounded-2xl p-8 border border-slate-100">
                    <div class="text-3xl md:text-4xl font-[900] text-[#D11218] mb-1">{{ $stat['value'] }}</div>
                    <div class="text-slate-500 font-medium">{{ $stat['label'] }}</div>
                </div>
                @endforeach
            </div>

            {{-- Community Channels --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-20">
                <div class="group bg-white rounded-2xl border border-slate-100 p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 text-center">
                    <div class="w-16 h-16 bg-[#5865F2]/10 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-[#5865F2]" viewBox="0 0 24 24" fill="currentColor"><path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994a.076.076 0 0 0-.041-.106 13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Discord Server</h3>
                    <p class="text-slate-600 mb-6">Real-time conversations, troubleshooting, and weekly AMA sessions with our team.</p>
                    <a href="#" class="inline-block bg-[#5865F2] text-white px-6 py-3 rounded-xl font-bold hover:bg-[#4752C4] transition-colors">Join Discord</a>
                </div>

                <div class="group bg-white rounded-2xl border border-slate-100 p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 text-center">
                    <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <x-heroicon-s-chat-bubble-left-right class="w-8 h-8 text-slate-700" />
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Discussion Forum</h3>
                    <p class="text-slate-600 mb-6">Ask questions, share feedback, and exchange tips with fellow restaurant owners.</p>
                    <a href="#" class="inline-block bg-slate-900 text-white px-6 py-3 rounded-xl font-bold hover:bg-slate-800 transition-colors">Browse Forum</a>
                </div>

                <div class="group bg-white rounded-2xl border border-slate-100 p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 text-center">
                    <div class="w-16 h-16 bg-[#D11218]/10 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <x-heroicon-s-video-camera class="w-8 h-8 text-[#D11218]" />
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Live Webinars</h3>
                    <p class="text-slate-600 mb-6">Monthly live sessions on restaurant growth, menu strategy, and platform deep-dives.</p>
                    <a href="#" class="inline-block bg-[#D11218] text-white px-6 py-3 rounded-xl font-bold hover:bg-[#b00f14] transition-colors">View Schedule</a>
                </div>
            </div>

            {{-- CTA --}}
            <div class="text-center bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl p-12 text-white">
                <h3 class="text-3xl font-[900] mb-3">Ready to connect?</h3>
                <p class="text-slate-300 mb-8 text-lg max-w-xl mx-auto">Join a growing network of restaurant owners who are transforming the way they do business.</p>
                <a href="{{ route('saas.register') }}" class="bg-[#D11218] text-white px-8 py-4 rounded-xl text-lg font-bold hover:bg-[#b00f14] transition-all shadow-lg inline-block">
                    Get Started Free
                </a>
            </div>
        </div>
    </div>
</x-layouts.platform>
