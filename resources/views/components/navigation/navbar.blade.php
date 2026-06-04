<nav x-data="{ mobileOpen: false }" class="sticky top-0 z-[100] bg-white/95 backdrop-blur-md border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 h-20 flex items-center justify-between">

        <!-- Left: Hamburger + Logo -->
        <div class="flex items-center gap-2">
            <!-- Mobile: Hamburger -->
            <button @click="mobileOpen = !mobileOpen" class="lg:hidden flex items-center justify-center w-10 h-10 rounded-lg hover:bg-slate-100 transition-colors focus:outline-none">
                <x-heroicon-o-bars-3 x-show="!mobileOpen" class="w-6 h-6 text-slate-700" />
                <x-heroicon-o-x-mark x-show="mobileOpen" x-cloak class="w-6 h-6 text-slate-700" />
            </button>

            <!-- Logo -->
            <a href="/" class="flex items-center gap-2">
                @php
                    $platformSettings = \App\Models\PlatformSetting::get();
                @endphp
                @if($platformSettings->logo)
                    <img src="{{ Storage::url($platformSettings->logo) }}" alt="{{ $platformSettings->site_name }}" class="h-10 w-auto">
                @else
                    <div class="w-8 h-8 bg-[#D11218] rounded-md flex items-center justify-center transform rotate-3">
                        <x-heroicon-s-rocket-launch class="w-5 h-5 text-white" />
                    </div>
                @endif
                <span class="text-2xl font-[800] tracking-tighter text-slate-900">
                    {{ $platformSettings->site_name }}
                </span>
            </a>
        </div>
        
        <!-- Desktop Navigation Links -->
        <div class="hidden lg:flex items-center gap-8 text-[15px] font-semibold text-slate-600">
            <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative py-6">
                <button @click="open = !open" class="flex items-center gap-1 hover:text-[#D11218] transition-colors cursor-pointer focus:outline-none">
                    Features <x-heroicon-m-chevron-down class="w-4 h-4 opacity-50 transition-transform duration-200" x-bind:class="open ? 'rotate-180' : ''" />
                </button>
                <div x-show="open" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-2"
                     @click.away="open = false"
                     style="display: none;"
                     class="absolute top-full -left-4 w-[400px] bg-white rounded-xl shadow-lg border border-gray-100 p-2 grid grid-cols-2 gap-1 z-50">
                    <a href="{{ route('landing.feature', 'cloud-pos') }}" class="group/item flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="w-8 h-8 bg-red-50 group-hover/item:bg-[#D11218] rounded-md flex items-center justify-center shrink-0 transition-colors">
                            <x-heroicon-o-calculator class="w-4 h-4 text-[#D11218] group-hover/item:text-white transition-colors" />
                        </div>
                        <span class="text-[14px] font-semibold text-gray-700 group-hover/item:text-gray-900 transition-colors whitespace-nowrap">Cloud POS</span>
                    </a>
                    <a href="{{ route('landing.feature', 'branded-invoices') }}" class="group/item flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="w-8 h-8 bg-red-50 group-hover/item:bg-[#D11218] rounded-md flex items-center justify-center shrink-0 transition-colors">
                            <x-heroicon-o-document-text class="w-4 h-4 text-[#D11218] group-hover/item:text-white transition-colors" />
                        </div>
                        <span class="text-[14px] font-semibold text-gray-700 group-hover/item:text-gray-900 transition-colors whitespace-nowrap">Invoices</span>
                    </a>
                    <a href="{{ route('landing.feature', 'digital-menu') }}" class="group/item flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="w-8 h-8 bg-red-50 group-hover/item:bg-[#D11218] rounded-md flex items-center justify-center shrink-0 transition-colors">
                            <x-heroicon-o-globe-alt class="w-4 h-4 text-[#D11218] group-hover/item:text-white transition-colors" />
                        </div>
                        <span class="text-[14px] font-semibold text-gray-700 group-hover/item:text-gray-900 transition-colors whitespace-nowrap">Digital Menu</span>
                    </a>
                    <a href="{{ route('landing.feature', 'staff-roles') }}" class="group/item flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="w-8 h-8 bg-red-50 group-hover/item:bg-[#D11218] rounded-md flex items-center justify-center shrink-0 transition-colors">
                            <x-heroicon-o-user class="w-4 h-4 text-[#D11218] group-hover/item:text-white transition-colors" />
                        </div>
                        <span class="text-[14px] font-semibold text-gray-700 group-hover/item:text-gray-900 transition-colors whitespace-nowrap">Staff Roles</span>
                    </a>
                    <a href="{{ route('landing.feature', 'live-analytics') }}" class="group/item flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="w-8 h-8 bg-red-50 group-hover/item:bg-[#D11218] rounded-md flex items-center justify-center shrink-0 transition-colors">
                            <x-heroicon-o-presentation-chart-bar class="w-4 h-4 text-[#D11218] group-hover/item:text-white transition-colors" />
                        </div>
                        <span class="text-[14px] font-semibold text-gray-700 group-hover/item:text-gray-900 transition-colors whitespace-nowrap">Analytics</span>
                    </a>
                    <a href="{{ route('landing.feature', 'kitchen-display') }}" class="group/item flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="w-8 h-8 bg-red-50 group-hover/item:bg-[#D11218] rounded-md flex items-center justify-center shrink-0 transition-colors">
                            <x-heroicon-o-clipboard-document-list class="w-4 h-4 text-[#D11218] group-hover/item:text-white transition-colors" />
                        </div>
                        <span class="text-[14px] font-semibold text-gray-700 group-hover/item:text-gray-900 transition-colors whitespace-nowrap">Kitchen Display</span>
                    </a>
                </div>
            </div>
            <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative py-6">
                <button @click="open = !open" class="flex items-center gap-1 hover:text-[#D11218] transition-colors cursor-pointer focus:outline-none">
                    Resources <x-heroicon-m-chevron-down class="w-4 h-4 opacity-50 transition-transform duration-200" x-bind:class="open ? 'rotate-180' : ''" />
                </button>
                <div x-show="open" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-2"
                     @click.away="open = false"
                     style="display: none;"
                     class="absolute top-full -left-4 w-52 bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 py-3 z-50 flex flex-col">
                    <a href="{{ route('landing.blog') }}" class="px-6 py-3.5 text-[16px] font-medium text-slate-700 hover:text-[#D11218] hover:bg-slate-50 transition-colors">Blog</a>
                    <a href="{{ route('landing.help') }}" class="px-6 py-3.5 text-[16px] font-medium text-slate-700 hover:text-[#D11218] hover:bg-slate-50 transition-colors">Help Center</a>
                    <a href="{{ route('landing.community') }}" class="px-6 py-3.5 text-[16px] font-medium text-slate-700 hover:text-[#D11218] hover:bg-slate-50 transition-colors">Community</a>
                    <a href="{{ route('landing.partners') }}" class="px-6 py-3.5 text-[16px] font-medium text-slate-700 hover:text-[#D11218] hover:bg-slate-50 transition-colors">Partners</a>
                </div>
            </div>
            <a href="{{ route('landing.pricing') }}" class="hover:text-[#D11218] transition-colors">Pricing</a>
            <a href="{{ route('landing.career') }}" class="hover:text-[#D11218] transition-colors">Career</a>
            <a href="{{ route('landing.contact') }}" class="hover:text-[#D11218] transition-colors">Contact</a>
        </div>

        <!-- Desktop Auth Buttons -->
        <div class="hidden lg:flex items-center gap-6">
            <a href="{{ route('saas.register') }}" class="bg-[#D11218] text-white px-7 py-3 rounded-lg text-[15px] font-bold hover:bg-[#b00f14] transition-all shadow-lg shadow-red-100">
                Start For Free
            </a>
        </div>

        <!-- Mobile: Auth Buttons (Right) -->
        <div class="flex lg:hidden items-center gap-2">
            <a href="{{ route('saas.register') }}" class="bg-[#D11218] text-white px-4 py-2 rounded-lg text-[13px] font-bold hover:bg-[#b00f14] transition-all">
                Start Free
            </a>
        </div>
    </div>

    <!-- Mobile Overlay -->
    <div x-show="mobileOpen" 
         x-transition.opacity.duration.300ms
         @click="mobileOpen = false"
         x-cloak
         style="position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:200;">
    </div>

    <!-- Mobile Drawer (Left Side) -->
    <div x-show="mobileOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full"
         x-cloak
         style="position:fixed;top:0;left:0;bottom:0;width:20rem;z-index:300;display:flex;flex-direction:column;height:100vh;"
         class="bg-white shadow-2xl">

        <!-- Drawer Header -->
        <div style="flex-shrink:0;" class="flex items-center justify-between px-6 h-20 border-b border-gray-100">
            <a href="/" class="flex items-center gap-2">
                @php
                    $platformSettings = \App\Models\PlatformSetting::get();
                @endphp
                @if($platformSettings->logo)
                    <img src="{{ Storage::url($platformSettings->logo) }}" alt="{{ $platformSettings->site_name }}" class="h-8 w-auto">
                @else
                    <div class="w-7 h-7 bg-[#D11218] rounded-md flex items-center justify-center transform rotate-3">
                        <x-heroicon-s-rocket-launch class="w-4 h-4 text-white" />
                    </div>
                @endif
                <span class="text-lg font-[800] tracking-tighter text-slate-900">
                    {{ $platformSettings->site_name }}
                </span>
            </a>
            <button @click="mobileOpen = false" class="w-10 h-10 flex items-center justify-center rounded-lg hover:bg-slate-100 transition-colors focus:outline-none">
                <x-heroicon-o-x-mark class="w-5 h-5 text-slate-500" />
            </button>
        </div>

        <!-- Drawer Body -->
        <div style="flex:1;overflow-y:auto;" class="px-4 py-4 space-y-1">

            <!-- Features Accordion -->
            <div x-data="{ featuresOpen: false }">
                <button @click="featuresOpen = !featuresOpen" class="w-full flex items-center justify-between py-3 px-3 rounded-lg text-[15px] font-semibold text-slate-700 hover:bg-slate-50 transition-colors focus:outline-none">
                    Features
                    <x-heroicon-m-chevron-down class="w-4 h-4 text-slate-400 transition-transform duration-200" x-bind:class="featuresOpen ? 'rotate-180' : ''" />
                </button>
                <div x-show="featuresOpen" x-collapse class="space-y-0.5 pb-1">
                    <a href="{{ route('landing.feature', 'cloud-pos') }}" class="flex items-center gap-3 py-2.5 px-4 ml-2 rounded-lg text-[14px] text-slate-600 hover:bg-red-50 hover:text-[#D11218] transition-colors">
                        <div class="w-7 h-7 bg-red-50 rounded-md flex items-center justify-center shrink-0">
                            <x-heroicon-o-calculator class="w-3.5 h-3.5 text-[#D11218]" />
                        </div>
                        Cloud POS
                    </a>
                    <a href="{{ route('landing.feature', 'branded-invoices') }}" class="flex items-center gap-3 py-2.5 px-4 ml-2 rounded-lg text-[14px] text-slate-600 hover:bg-red-50 hover:text-[#D11218] transition-colors">
                        <div class="w-7 h-7 bg-red-50 rounded-md flex items-center justify-center shrink-0">
                            <x-heroicon-o-document-text class="w-3.5 h-3.5 text-[#D11218]" />
                        </div>
                        Invoices
                    </a>
                    <a href="{{ route('landing.feature', 'digital-menu') }}" class="flex items-center gap-3 py-2.5 px-4 ml-2 rounded-lg text-[14px] text-slate-600 hover:bg-red-50 hover:text-[#D11218] transition-colors">
                        <div class="w-7 h-7 bg-red-50 rounded-md flex items-center justify-center shrink-0">
                            <x-heroicon-o-globe-alt class="w-3.5 h-3.5 text-[#D11218]" />
                        </div>
                        Digital Menu
                    </a>
                    <a href="{{ route('landing.feature', 'staff-roles') }}" class="flex items-center gap-3 py-2.5 px-4 ml-2 rounded-lg text-[14px] text-slate-600 hover:bg-red-50 hover:text-[#D11218] transition-colors">
                        <div class="w-7 h-7 bg-red-50 rounded-md flex items-center justify-center shrink-0">
                            <x-heroicon-o-user class="w-3.5 h-3.5 text-[#D11218]" />
                        </div>
                        Staff Roles
                    </a>
                    <a href="{{ route('landing.feature', 'live-analytics') }}" class="flex items-center gap-3 py-2.5 px-4 ml-2 rounded-lg text-[14px] text-slate-600 hover:bg-red-50 hover:text-[#D11218] transition-colors">
                        <div class="w-7 h-7 bg-red-50 rounded-md flex items-center justify-center shrink-0">
                            <x-heroicon-o-presentation-chart-bar class="w-3.5 h-3.5 text-[#D11218]" />
                        </div>
                        Analytics
                    </a>
                    <a href="{{ route('landing.feature', 'kitchen-display') }}" class="flex items-center gap-3 py-2.5 px-4 ml-2 rounded-lg text-[14px] text-slate-600 hover:bg-red-50 hover:text-[#D11218] transition-colors">
                        <div class="w-7 h-7 bg-red-50 rounded-md flex items-center justify-center shrink-0">
                            <x-heroicon-o-clipboard-document-list class="w-3.5 h-3.5 text-[#D11218]" />
                        </div>
                        Kitchen Display
                    </a>
                </div>
            </div>

            <!-- Resources Accordion -->
            <div x-data="{ resourcesOpen: false }">
                <button @click="resourcesOpen = !resourcesOpen" class="w-full flex items-center justify-between py-3 px-3 rounded-lg text-[15px] font-semibold text-slate-700 hover:bg-slate-50 transition-colors focus:outline-none">
                    Resources
                    <x-heroicon-m-chevron-down class="w-4 h-4 text-slate-400 transition-transform duration-200" x-bind:class="resourcesOpen ? 'rotate-180' : ''" />
                </button>
                <div x-show="resourcesOpen" x-collapse class="space-y-0.5 pb-1">
                    <a href="{{ route('landing.blog') }}" class="block py-2.5 px-4 ml-2 rounded-lg text-[14px] text-slate-600 hover:bg-red-50 hover:text-[#D11218] transition-colors">Blog</a>
                    <a href="{{ route('landing.help') }}" class="block py-2.5 px-4 ml-2 rounded-lg text-[14px] text-slate-600 hover:bg-red-50 hover:text-[#D11218] transition-colors">Help Center</a>
                    <a href="{{ route('landing.community') }}" class="block py-2.5 px-4 ml-2 rounded-lg text-[14px] text-slate-600 hover:bg-red-50 hover:text-[#D11218] transition-colors">Community</a>
                    <a href="{{ route('landing.partners') }}" class="block py-2.5 px-4 ml-2 rounded-lg text-[14px] text-slate-600 hover:bg-red-50 hover:text-[#D11218] transition-colors">Partners</a>
                </div>
            </div>

            <!-- Direct Links -->
            <a href="{{ route('landing.pricing') }}" class="block py-3 px-3 rounded-lg text-[15px] font-semibold text-slate-700 hover:bg-slate-50 hover:text-[#D11218] transition-colors">Pricing</a>
            <a href="{{ route('landing.career') }}" class="block py-3 px-3 rounded-lg text-[15px] font-semibold text-slate-700 hover:bg-slate-50 hover:text-[#D11218] transition-colors">Career</a>
            <a href="{{ route('landing.contact') }}" class="block py-3 px-3 rounded-lg text-[15px] font-semibold text-slate-700 hover:bg-slate-50 hover:text-[#D11218] transition-colors">Contact</a>
        </div>

        <!-- Drawer Footer -->
        <div style="flex-shrink:0;" class="px-5 py-5 border-t border-gray-100 space-y-3">
            <a href="{{ route('saas.register') }}" class="block text-center bg-[#D11218] text-white py-3 rounded-xl text-[15px] font-bold hover:bg-[#b00f14] transition-all shadow-lg shadow-red-100">
                Start For Free
            </a>
        </div>
    </div>
</nav>
