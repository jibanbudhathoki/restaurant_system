<div class="min-h-screen w-full flex items-center justify-center relative bg-zinc-950 p-4 sm:p-8 overflow-hidden">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])

    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/bg-login.png') }}" class="w-full h-full object-cover opacity-50 grayscale-[0.2]" alt="Background">
        <div class="absolute inset-0 bg-gradient-to-br from-zinc-950/90 via-zinc-950/60 to-zinc-950/90"></div>
    </div>

    <!-- Centered Card -->
    <div class="relative z-10 w-full max-w-[1000px] bg-white rounded-[2.5rem] shadow-[0_32px_80px_-16px_rgba(0,0,0,0.6)] overflow-hidden flex flex-col md:flex-row min-h-[600px]">
        
        <!-- Left Panel: Information & Branding -->
        <div class="hidden md:flex md:w-[42%] bg-zinc-50 p-12 flex-col justify-between border-r border-zinc-100 shrink-0">
            <div>
                <a href="/" class="flex items-center gap-3 mb-12 group">
                    <div class="w-10 h-10 bg-[#D11218] rounded-xl flex items-center justify-center transform rotate-3 shadow-xl shadow-red-600/20 transition-transform group-hover:rotate-6">
                        <x-heroicon-s-rocket-launch class="w-6 h-6 text-white" />
                    </div>
                    <span class="text-2xl font-[800] tracking-tighter text-zinc-900">
                        My Restaurant
                    </span>
                </a>

                <h1 class="text-4xl font-serif-premium font-bold text-zinc-900 leading-[1.2] mb-6">
                    Welcome <br/>
                    Back to <br/>
                    <span class="text-[#D11218]">My Restaurant</span>.
                </h1>
                
                <p class="text-zinc-500 text-lg mb-10 font-medium">Access your restaurant dashboard.</p>

                <ul class="space-y-5">
                    <li class="flex items-start gap-3">
                        <div class="mt-1 w-5 h-5 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                            <x-heroicon-s-chevron-double-right class="w-3 h-3 text-[#D11218]" />
                        </div>
                        <span class="text-zinc-600 font-semibold text-sm">Manage your daily orders</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="mt-1 w-5 h-5 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                            <x-heroicon-s-chevron-double-right class="w-3 h-3 text-[#D11218]" />
                        </div>
                        <span class="text-zinc-600 font-semibold text-sm">Check real-time sales reports</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="mt-1 w-5 h-5 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                            <x-heroicon-s-chevron-double-right class="w-3 h-3 text-[#D11218]" />
                        </div>
                        <span class="text-zinc-600 font-semibold text-sm">Update your digital menu</span>
                    </li>
                </ul>
            </div>

            <div class="text-zinc-400 text-[10px] font-black uppercase tracking-[0.2em] pt-8">
                Powered by Jiban Dev Nepal
            </div>
        </div>

        <!-- Right Panel: Login Form -->
        <div class="flex-1 p-8 sm:p-12 lg:p-16 flex flex-col justify-center bg-white">
            <div class="w-full max-w-[380px] mx-auto">
                <div class="mb-10">
                    <h2 class="text-3xl font-serif-premium font-bold text-zinc-900 mb-2">Login</h2>
                    <p class="text-zinc-400 text-sm font-medium">Enter your credentials to continue.</p>
                </div>

                <form wire:submit.prevent="authenticate" class="space-y-6">
                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-2 ml-1">Email Address</label>
                        <div class="relative">
                            <input 
                                type="email" 
                                id="email" 
                                wire:model.defer="data.email" 
                                class="w-full bg-zinc-50 border border-zinc-100 text-zinc-900 text-sm rounded-2xl focus:ring-4 focus:ring-red-600/5 focus:border-[#D11218] block p-4 transition-all duration-200 outline-none placeholder-zinc-300"
                                placeholder="name@restaurant.com"
                                required
                            >
                        </div>
                        @error('data.email') <span class="text-xs text-red-600 mt-1 ml-1 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Password Field -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="password" class="block text-[11px] font-black uppercase tracking-widest text-zinc-400 ml-1">Password</label>
                            <a href="{{ route('filament.admin.auth.password-reset.request') }}" class="text-[11px] font-bold text-[#D11218] hover:underline uppercase tracking-tight">Forgot?</a>
                        </div>
                        <div class="relative flex items-center" x-data="{ show: false }">
                            <input 
                                :type="show ? 'text' : 'password'" 
                                id="password" 
                                wire:model.defer="data.password" 
                                class="w-full bg-zinc-50 border border-zinc-100 text-zinc-900 text-sm rounded-2xl focus:ring-4 focus:ring-red-600/5 focus:border-[#D11218] block p-4 pr-12 transition-all duration-200 outline-none"
                                required
                            >
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                                <button type="button" @click="show = !show" class="text-zinc-400 hover:text-zinc-600 focus:outline-none transition-colors">
                                    <x-heroicon-o-eye class="w-5 h-5" x-show="!show" />
                                    <x-heroicon-o-eye-slash class="w-5 h-5" x-show="show" style="display: none;" />
                                </button>
                            </div>
                        </div>
                        @error('data.password') <span class="text-xs text-red-600 mt-1 ml-1 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center gap-2 ml-1">
                        <input type="checkbox" id="remember" wire:model.defer="data.remember" class="w-4 h-4 rounded text-[#D11218] focus:ring-[#D11218] border-zinc-200">
                        <label for="remember" class="text-xs text-zinc-500 font-medium cursor-pointer">Remember this device</label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" class="w-full bg-[#D11218] hover:bg-[#b00f14] text-white py-4 rounded-2xl text-lg font-bold shadow-2xl shadow-red-600/20 transition-all duration-300 transform hover:-translate-y-1 active:scale-[0.98] flex items-center justify-center gap-2">
                            <span>Sign In</span>
                            <x-heroicon-s-arrow-right class="w-5 h-5" />
                        </button>
                    </div>
                </form>

                @if(request()->getHost() === parse_url(config('app.url'), PHP_URL_HOST))
                <div class="mt-12 text-center border-t border-zinc-50 pt-8">
                    <p class="text-sm text-zinc-500 font-medium">
                        New here? <a href="{{ route('saas.register') }}" class="text-[#D11218] font-bold hover:underline ml-1">Deploy your restaurant</a>
                    </p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <style>
        .font-serif-premium {
            font-family: "Playfair Display", serif !important;
        }
        /* Completely clear Filament simple layout containers if they exist */
        .fi-simple-main-ctn, .fi-simple-main {
            padding: 0 !important;
            margin: 0 !important;
            max-width: none !important;
            background: none !important;
            border: none !important;
            box-shadow: none !important;
            backdrop-filter: none !important;
        }
    </style>
</div>
