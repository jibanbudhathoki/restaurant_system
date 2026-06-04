<section id="pricing" class="py-24 bg-white relative overflow-hidden">
    @php
        $plans = \App\Models\Plan::where('is_active', true)->orderBy('sort_order')->get();
    @endphp

    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-20">
            <h2 class="text-[#D11218] font-bold tracking-wider uppercase text-sm mb-4">Pricing Plans</h2>
            <p class="text-4xl md:text-5xl font-[900] tracking-tight text-slate-900 mb-6">
                Simple, <span class="text-[#D11218]">Transparent</span> Pricing
            </p>
            <p class="text-lg text-slate-600">
                Choose the perfect plan for your restaurant. No hidden fees, cancel anytime.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($plans as $plan)
                <div class="relative group">
                    @if($plan->is_popular)
                        <div class="absolute -top-4 left-1/2 -translate-x-1/2 z-20">
                            <span class="bg-[#D11218] text-white text-[11px] font-bold uppercase tracking-widest px-4 py-1 rounded-full shadow-lg">Most Popular</span>
                        </div>
                    @endif

                    <div class="h-full bg-white border {{ $plan->is_popular ? 'border-[#D11218] shadow-2xl scale-105' : 'border-slate-100 shadow-xl shadow-slate-200/50' }} rounded-3xl p-8 flex flex-col transition-all duration-300 hover:-translate-y-2">
                        <div class="mb-8">
                            <h3 class="text-xl font-bold text-slate-900 mb-2">{{ $plan->name }}</h3>
                            <p class="text-slate-500 text-sm leading-relaxed">{{ $plan->description }}</p>
                        </div>

                        <div class="mb-8">
                            <div class="flex items-baseline gap-1">
                                <span class="text-4xl font-[900] text-slate-900">रू {{ number_format($plan->price_monthly) }}</span>
                                <span class="text-slate-500 text-sm">/month</span>
                            </div>
                            @if($plan->price_yearly)
                                <p class="text-[#D11218] text-[12px] font-bold mt-2">रू {{ number_format($plan->price_yearly / 12) }} /mo if billed yearly</p>
                            @endif
                        </div>

                        <div class="flex-grow">
                            <p class="text-slate-900 font-bold text-sm mb-6 uppercase tracking-wider">What's Included:</p>
                            <ul class="space-y-4 mb-10">
                                @foreach($plan->features as $item)
                                    <li class="flex items-start gap-3">
                                        <div class="mt-1 w-5 h-5 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                                            <x-heroicon-s-check class="w-3 h-3 text-[#D11218]" />
                                        </div>
                                        <span class="text-slate-600 text-[15px]">{{ $item['feature'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <a href="{{ route('saas.register', ['plan' => $plan->slug]) }}" 
                           class="w-full py-4 px-6 rounded-xl font-bold text-center transition-all duration-300 {{ $plan->is_popular ? 'bg-[#D11218] text-white hover:bg-slate-900' : 'bg-slate-50 text-slate-900 hover:bg-slate-900 hover:text-white' }}">
                            Get Started with {{ $plan->name }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Decorative Elements -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-0 opacity-[0.03] pointer-events-none">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
            <defs>
                <pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
                    <path d="M 10 0 L 0 0 0 10" fill="none" stroke="currentColor" stroke-width="0.5"/>
                </pattern>
            </defs>
            <rect width="100" height="100" fill="url(#grid)" />
        </svg>
    </div>
</section>
