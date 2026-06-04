<x-layouts.platform>
    <div class="relative overflow-hidden bg-white pt-24 pb-32">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[500px] opacity-20 pointer-events-none">
            <div class="absolute inset-0 bg-gradient-to-r from-amber-200 to-orange-200 blur-[100px] rounded-full mix-blend-multiply"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-[#D11218] font-bold tracking-wider uppercase text-sm bg-red-50 px-4 py-1.5 rounded-full inline-block mb-6">Partners</span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-[900] tracking-tighter text-slate-900 mb-6 leading-tight">
                    Partner With Us
                </h1>
                <p class="text-xl text-slate-600 leading-relaxed">
                    Grow together. Join our partner ecosystem and unlock new opportunities for your business.
                </p>
            </div>

            {{-- Partner Types --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-20">
                <div class="bg-gradient-to-br from-slate-50 to-white rounded-3xl border border-slate-100 p-10 hover:shadow-xl transition-all duration-300">
                    <div class="w-14 h-14 bg-[#D11218]/10 rounded-2xl flex items-center justify-center mb-6">
                        <x-heroicon-s-building-storefront class="w-7 h-7 text-[#D11218]" />
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-3">Reseller Partner</h3>
                    <p class="text-slate-600 leading-relaxed mb-6">Sell our platform to restaurants in your region. Get dedicated support, training materials, and competitive revenue sharing.</p>
                    <ul class="space-y-3 text-slate-700 mb-8">
                        <li class="flex items-center gap-3">
                            <x-heroicon-s-check-circle class="w-5 h-5 text-emerald-500 shrink-0" />
                            <span>Up to 30% recurring commission</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <x-heroicon-s-check-circle class="w-5 h-5 text-emerald-500 shrink-0" />
                            <span>White-label options available</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <x-heroicon-s-check-circle class="w-5 h-5 text-emerald-500 shrink-0" />
                            <span>Dedicated partner manager</span>
                        </li>
                    </ul>
                    <a href="{{ route('landing.contact') }}" class="inline-block bg-[#D11218] text-white px-6 py-3 rounded-xl font-bold hover:bg-[#b00f14] transition-colors">Apply Now</a>
                </div>

                <div class="bg-gradient-to-br from-slate-50 to-white rounded-3xl border border-slate-100 p-10 hover:shadow-xl transition-all duration-300">
                    <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center mb-6">
                        <x-heroicon-s-code-bracket class="w-7 h-7 text-indigo-600" />
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-3">Integration Partner</h3>
                    <p class="text-slate-600 leading-relaxed mb-6">Build integrations with our open API. Connect your product to thousands of active restaurants worldwide.</p>
                    <ul class="space-y-3 text-slate-700 mb-8">
                        <li class="flex items-center gap-3">
                            <x-heroicon-s-check-circle class="w-5 h-5 text-emerald-500 shrink-0" />
                            <span>Full REST API access</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <x-heroicon-s-check-circle class="w-5 h-5 text-emerald-500 shrink-0" />
                            <span>Listed in our marketplace</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <x-heroicon-s-check-circle class="w-5 h-5 text-emerald-500 shrink-0" />
                            <span>Co-marketing opportunities</span>
                        </li>
                    </ul>
                    <a href="{{ route('landing.contact') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-700 transition-colors">Apply Now</a>
                </div>
            </div>

            {{-- Trusted By --}}
            <div class="text-center mb-20">
                <h3 class="text-lg font-bold text-slate-400 uppercase tracking-wider mb-10">Trusted by leading brands</h3>
                <div class="flex flex-wrap items-center justify-center gap-12 opacity-40">
                    @foreach(['Foodpanda', 'DoorDash', 'Square', 'Stripe', 'Toast'] as $brand)
                    <span class="text-2xl font-[900] text-slate-900 tracking-tight">{{ $brand }}</span>
                    @endforeach
                </div>
            </div>

            {{-- CTA --}}
            <div class="text-center bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl p-12 text-white">
                <h3 class="text-3xl font-[900] mb-3">Let's grow together</h3>
                <p class="text-slate-300 mb-8 text-lg max-w-xl mx-auto">Whether you're a reseller, agency, or developer — there's a partnership model that fits your business.</p>
                <a href="{{ route('landing.contact') }}" class="bg-[#D11218] text-white px-8 py-4 rounded-xl text-lg font-bold hover:bg-[#b00f14] transition-all shadow-lg inline-block">
                    Become a Partner
                </a>
            </div>
        </div>
    </div>
</x-layouts.platform>
