<div class="min-h-screen w-full flex items-center justify-center relative p-4 sm:p-8 bg-zinc-900">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/bg-login.png') }}" class="w-full h-full object-cover opacity-40 grayscale-[0.2]" alt="Background">
        <div class="absolute inset-0 bg-gradient-to-br from-zinc-950/80 via-zinc-950/50 to-zinc-950/80"></div>
    </div>

    <!-- Centered Card -->
    <div class="relative z-10 w-full max-w-5xl bg-white rounded-[2.5rem] shadow-[0_32px_64px_-16px_rgba(0,0,0,0.5)] overflow-hidden flex flex-col md:flex-row min-h-[700px]">
        
        <!-- Left Panel: Information & Branding -->
        <div class="w-full md:w-[45%] bg-zinc-50 p-10 lg:p-16 flex flex-col justify-between border-r border-zinc-100 shrink-0">
            <div>
                <a href="/" class="flex items-center gap-3 mb-16 group">
                    <div class="w-10 h-10 bg-[#D11218] rounded-xl flex items-center justify-center transform rotate-3 shadow-xl shadow-red-600/20 transition-transform group-hover:rotate-6">
                        <x-heroicon-s-rocket-launch class="w-6 h-6 text-white" />
                    </div>
                    <span class="text-2xl font-[800] tracking-tighter text-zinc-900">
                        NepCafe
                    </span>
                </a>

                <h1 class="text-4xl lg:text-5xl font-serif-premium font-bold text-zinc-900 leading-[1.2] mb-8">
                    Launch Your <br/>
                    Digital <br/>
                    <span class="text-[#D11218]">Restaurant</span>.
                </h1>
                
                <p class="text-zinc-500 text-lg mb-12 font-medium">Join 850+ restaurants scaling with NepCafe.</p>

                <ul class="space-y-6">
                    <li class="flex items-start gap-4">
                        <div class="mt-1 w-5 h-5 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                            <x-heroicon-s-chevron-double-right class="w-3 h-3 text-[#D11218]" />
                        </div>
                        <span class="text-zinc-600 font-semibold">Instant Cloud POS Deployment</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="mt-1 w-5 h-5 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                            <x-heroicon-s-chevron-double-right class="w-3 h-3 text-[#D11218]" />
                        </div>
                        <span class="text-zinc-600 font-semibold">QR Digital Menu Generator</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="mt-1 w-5 h-5 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                            <x-heroicon-s-chevron-double-right class="w-3 h-3 text-[#D11218]" />
                        </div>
                        <span class="text-zinc-600 font-semibold">Real-time Kitchen Display</span>
                    </li>
                </ul>
            </div>

            <div class="text-zinc-400 text-[11px] font-black uppercase tracking-[0.2em] pt-8">
                Powered by AB Group Nepal
            </div>
        </div>

        <!-- Right Panel: Registration Form -->
        <div class="flex-1 p-10 lg:p-16 flex flex-col justify-center bg-white min-w-0">
            <div class="max-w-md mx-auto w-full">
                <div class="mb-10">
                    <h2 class="text-3xl font-serif-premium font-bold text-zinc-900 mb-2">Create Account</h2>
                    <p class="text-zinc-400 text-sm font-medium">Join the premium network today.</p>
                </div>

                @if($selected_plan)
                    <div class="mb-8 p-6 bg-red-50/50 border border-[#D11218]/10 rounded-3xl flex items-center justify-between group transition-all hover:bg-red-50">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-[#D11218] rounded-2xl flex items-center justify-center text-white shadow-lg shadow-red-600/10">
                                <x-heroicon-s-star class="w-6 h-6" />
                            </div>
                            <div>
                                <p class="text-[10px] text-[#D11218] font-black uppercase tracking-widest mb-1">Selected Plan</p>
                                <h3 class="text-xl font-bold text-zinc-900 leading-none">{{ $selected_plan->name }}</h3>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-black text-zinc-900 leading-none">रू {{ number_format($selected_plan->price_monthly) }}</p>
                            <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider mt-1">per month</p>
                        </div>
                    </div>
                @endif

                <form wire:submit.prevent="register" class="space-y-6">
                    <!-- Name -->
                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-2 ml-1">Your Full Name</label>
                        <input type="text" wire:model.live="name" class="w-full bg-zinc-50 border border-zinc-100 text-zinc-900 text-sm rounded-2xl focus:ring-4 focus:ring-red-600/5 focus:border-[#D11218] block p-4 transition-all duration-200 outline-none placeholder-zinc-300" placeholder="John Doe" required>
                        @error('name') <span class="text-xs text-red-600 mt-1 ml-1 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Restaurant Name -->
                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-2 ml-1">Restaurant Name</label>
                        <input type="text" wire:model.live="restaurant_name" class="w-full bg-zinc-50 border border-zinc-100 text-zinc-900 text-sm rounded-2xl focus:ring-4 focus:ring-red-600/5 focus:border-[#D11218] block p-4 transition-all duration-200 outline-none placeholder-zinc-300" placeholder="e.g. My Awesome Cafe" required>
                        @error('restaurant_name') <span class="text-xs text-red-600 mt-1 ml-1 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-2 ml-1">Admin Email</label>
                        <input type="email" wire:model.live="email" class="w-full bg-zinc-50 border border-zinc-100 text-zinc-900 text-sm rounded-2xl focus:ring-4 focus:ring-red-600/5 focus:border-[#D11218] block p-4 transition-all duration-200 outline-none placeholder-zinc-300" placeholder="admin@email.com" required>
                        @error('email') <span class="text-xs text-red-600 mt-1 ml-1 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-2 ml-1">Secure Password</label>
                        <input 
                            type="password" 
                            wire:model.live="password" 
                            autocomplete="new-password"
                            class="w-full bg-zinc-50 border border-zinc-100 text-zinc-900 text-sm rounded-2xl focus:ring-4 focus:ring-red-600/5 focus:border-[#D11218] block p-4 transition-all duration-200 outline-none" 
                            required
                        >
                        @error('password') <span class="text-xs text-red-600 mt-1 ml-1 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Your Live URL -->
                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-2 ml-1">Your Live URL</label>
                        <div class="flex items-stretch shadow-sm rounded-2xl overflow-hidden border border-zinc-100 focus-within:ring-4 focus-within:ring-red-600/5 focus-within:border-[#D11218] transition-all duration-200">
                            <div class="bg-white flex-1 relative">
                                <input 
                                    type="text" 
                                    wire:model.live="subdomain" 
                                    class="w-full h-full bg-transparent text-zinc-900 text-sm p-4 outline-none placeholder-zinc-300" 
                                    placeholder="restaurant-name" 
                                    required
                                >
                            </div>
                            <div class="bg-zinc-50 px-5 flex items-center border-l border-zinc-100">
                                <span class="text-zinc-400 font-bold text-sm tracking-tight">.{{ config('app.domain') }}</span>
                            </div>
                        </div>
                        <p class="text-[10px] text-zinc-400 mt-2 ml-1 font-medium italic">This will be your permanent restaurant website address.</p>
                        @error('subdomain') <span class="text-xs text-red-600 mt-1 ml-1 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" wire:loading.attr="disabled" class="w-full bg-[#D11218] hover:bg-[#b00f14] text-white py-5 rounded-2xl text-lg font-bold shadow-2xl shadow-red-600/20 transition-all duration-300 transform hover:-translate-y-1 active:scale-[0.98] flex items-center justify-center gap-3 group">
                        <span wire:loading.remove>Register & Deploy</span>
                        <span wire:loading>Deploying System...</span>
                        <x-heroicon-s-rocket-launch class="w-5 h-5 group-hover:translate-x-1 transition-transform" wire:loading.remove />
                        <svg wire:loading class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </form>

                <div class="mt-12 text-center">
                    <p class="text-sm text-zinc-500 font-medium">
                        Already registered? <a href="/tenants/login" class="text-[#D11218] font-bold hover:underline ml-1">Admin Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap');
        .font-serif-premium {
            font-family: "Playfair Display", serif;
        }
    </style>
</div>
