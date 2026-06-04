@php
    $settings = \App\Models\PlatformSetting::get();
@endphp
<section class="relative pt-20 pb-20 overflow-hidden bg-white">
    <!-- Background Gradients -->
    <div class="absolute top-0 right-0 w-[50%] h-[50%] bg-[#D11218]/5 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute top-[20%] left-0 w-[40%] h-[40%] bg-indigo-600/5 blur-[120px] rounded-full pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
        <div class="flex flex-col items-center lg:items-start text-center lg:text-left">
            <!-- Tagline -->
            <p class="text-[#8B5CF6] font-semibold text-[15px] mb-6 flex items-center justify-center lg:justify-start gap-2">
                {{ $settings->hero_badge ?? "Nepal's Trusted Restaurant POS 🇳🇵" }}
            </p>
            
            <!-- Headline -->
            <h1 class="text-[44px] sm:text-[56px] lg:text-[72px] font-serif-premium font-black text-slate-900 leading-[1.1] tracking-tight mb-8 max-w-4xl">
                {!! str_replace(['Restaurant', 'Software'], ['<span class="text-[#D11218]">Restaurant</span>', '<span class="text-[#D11218]">Software</span>'], $settings->hero_title ?? 'Best Restaurant Management Software in Nepal') !!}
            </h1>
            
            <!-- Subtitle -->
            <p class="text-[16px] sm:text-[18px] text-slate-600 leading-relaxed mb-10 max-w-2xl font-normal">
                {{ $settings->hero_subtitle ?? 'With NepCafe, manage all your restaurant operations, orders, menu, inventory, finance and more, all from one system.' }}
            </p>
            
            <!-- CTA -->
            <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto mb-20">
                <a href="{{ route('saas.register') }}" class="bg-[#D11218] text-white px-8 py-4 rounded-lg text-[16px] font-semibold hover:bg-[#b00f14] transition-all flex items-center justify-center gap-2 group">
                    {{ $settings->hero_cta_text ?? 'Start a 14-day Free Trial' }}
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 transition-transform group-hover:translate-x-1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <!-- Mockup Image -->
            <div class="w-full max-w-5xl mx-auto lg:mx-0 bg-white rounded-[2rem] shadow-[0_20px_50px_rgba(0,0,0,0.1)] border border-gray-100 overflow-hidden relative">
                <img src="{{ asset('images/mockup.png') }}" alt="NepCafe POS Mockup" class="w-full h-auto object-cover">
                <!-- Overlay Gradient for Depth -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent pointer-events-none"></div>
            </div>
        </div>
    </div>
</section>
