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
    <div class="relative z-10 w-full max-w-[1000px] bg-white rounded-[2.5rem] shadow-[0_32px_80px_-16px_rgba(0,0,0,0.6)] overflow-hidden flex flex-col md:flex-row min-h-[550px]">
        
        <!-- Left Panel: Information -->
        <div class="hidden md:flex md:w-[42%] bg-zinc-50 p-12 flex-col justify-between border-r border-zinc-100 shrink-0">
            <div>
                <div class="flex items-center gap-3 mb-12">
                    <div class="w-10 h-10 bg-[#D11218] rounded-xl flex items-center justify-center transform rotate-3 shadow-xl shadow-red-600/20">
                        <x-heroicon-s-shield-check class="w-6 h-6 text-white" />
                    </div>
                    <span class="text-2xl font-[800] tracking-tighter text-zinc-900">
                        {{ \Filament\Facades\Filament::getTenant()?->name ?? \App\Models\Restaurant::where('subdomain', explode('.', request()->getHost())[0])->first()?->name ?? 'NepCafe' }}
                    </span>
                </div>

                <h1 class="text-4xl font-serif-premium font-bold text-zinc-900 leading-[1.2] mb-6">
                    Create <br/>
                    New <br/>
                    <span class="text-[#D11218]">Password</span>
                </h1>
                
                <p class="text-zinc-500 text-lg mb-10 font-medium leading-relaxed">Choose a strong, secure password to protect your restaurant's data.</p>
            </div>

            <div class="text-zinc-400 text-[10px] font-black uppercase tracking-[0.2em] pt-8">
                Account Security Finalized
            </div>
        </div>

        <!-- Right Panel: New Password Form -->
        <div class="flex-1 p-8 sm:p-12 lg:p-16 flex flex-col justify-center bg-white">
            <div class="w-full max-w-[380px] mx-auto">
                <div class="mb-10">
                    <h2 class="text-3xl font-serif-premium font-bold text-zinc-900 mb-2">Security Update</h2>
                    <p class="text-zinc-400 text-sm font-medium">Enter your new credentials below.</p>
                </div>

                <form wire:submit.prevent="resetPassword" class="space-y-6">
                    <!-- Email (Hidden/Disabled) -->
                    <div>
                        <label class="block text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-2 ml-1">Email Address</label>
                        <input 
                            type="email" 
                            wire:model="email" 
                            class="w-full bg-zinc-50 border border-zinc-100 text-zinc-400 text-sm rounded-2xl p-4 transition-all duration-200 outline-none cursor-not-allowed"
                            readonly
                        >
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-2 ml-1">New Password</label>
                        <input 
                            type="password" 
                            id="password" 
                            wire:model.defer="password" 
                            class="w-full bg-zinc-50 border border-zinc-100 text-zinc-900 text-sm rounded-2xl focus:ring-4 focus:ring-red-600/5 focus:border-[#D11218] block p-4 transition-all duration-200 outline-none"
                            required
                        >
                        @error('password') <span class="text-xs text-red-600 mt-1 ml-1 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Password Confirmation -->
                    <div>
                        <label for="passwordConfirmation" class="block text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-2 ml-1">Confirm Password</label>
                        <input 
                            type="password" 
                            id="passwordConfirmation" 
                            wire:model.defer="passwordConfirmation" 
                            class="w-full bg-zinc-50 border border-zinc-100 text-zinc-900 text-sm rounded-2xl focus:ring-4 focus:ring-red-600/5 focus:border-[#D11218] block p-4 transition-all duration-200 outline-none"
                            required
                        >
                        @error('passwordConfirmation') <span class="text-xs text-red-600 mt-1 ml-1 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button type="submit" class="w-full bg-[#D11218] hover:bg-[#b00f14] text-white py-4 rounded-2xl text-lg font-bold shadow-2xl shadow-red-600/20 transition-all duration-300 transform hover:-translate-y-1 active:scale-[0.98] flex items-center justify-center gap-2">
                            <span>Update Password</span>
                            <x-heroicon-s-lock-closed class="w-5 h-5" />
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <style>
        .font-serif-premium {
            font-family: "Playfair Display", serif !important;
        }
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
