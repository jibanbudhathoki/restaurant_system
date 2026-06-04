<div class="min-h-screen w-full flex items-center justify-center relative p-4 sm:p-8 bg-zinc-900">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/bg-login.png') }}" class="w-full h-full object-cover opacity-40 grayscale-[0.2]" alt="Background">
        <div class="absolute inset-0 bg-gradient-to-br from-zinc-950/80 via-zinc-950/50 to-zinc-950/80"></div>
    </div>

    <!-- Centered Card -->
    <div class="relative z-10 w-full max-w-xl bg-white rounded-[2.5rem] shadow-[0_32px_64px_-16px_rgba(0,0,0,0.5)] overflow-hidden min-h-[500px] flex flex-col items-center justify-center p-10 lg:p-16">
        
        <!-- Icon & Header -->
        <div class="text-center mb-10">
            <div class="w-20 h-20 bg-red-50 rounded-3xl flex items-center justify-center mx-auto mb-6 transform rotate-3 shadow-sm">
                <x-heroicon-s-envelope-open class="w-10 h-10 text-[#D11218]" />
            </div>
            <h2 class="text-3xl font-serif-premium font-bold text-zinc-900 mb-3">Verify Your Email</h2>
            <p class="text-zinc-500 font-medium">We've sent a 6-digit verification code to <br/> <span class="text-zinc-900 font-bold">{{ auth()->user()->email }}</span></p>
        </div>

        <!-- Verification Form -->
        <form wire:submit.prevent="verify" class="w-full space-y-8">
            @if (session()->has('message'))
                <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 font-bold text-center">
                    {{ session('message') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 font-bold text-center">
                    {{ session('error') }}
                </div>
            @endif

            <div class="relative">
                <label class="block text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-4 text-center">Enter 6-Digit Code</label>
                <input 
                    type="text" 
                    wire:model.live="code" 
                    maxlength="6" 
                    class="w-full bg-zinc-50 border border-zinc-100 text-zinc-900 text-3xl font-black tracking-[0.5em] text-center rounded-2xl focus:ring-4 focus:ring-red-600/5 focus:border-[#D11218] block p-6 transition-all duration-200 outline-none placeholder-zinc-200" 
                    placeholder="000000"
                    required
                >
                @error('code') <span class="text-xs text-red-600 mt-2 block text-center font-semibold">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-4">
                <button type="submit" class="w-full bg-[#D11218] hover:bg-[#b00f14] text-white py-5 rounded-2xl text-lg font-bold shadow-2xl shadow-red-600/20 transition-all duration-300 transform hover:-translate-y-1 active:scale-[0.98] flex items-center justify-center gap-2">
                    <span>Verify Account</span>
                    <x-heroicon-s-shield-check class="w-5 h-5" />
                </button>

                <div class="text-center">
                    <button type="button" wire:click="resend" class="text-sm text-zinc-400 font-medium hover:text-[#D11218] transition-colors">
                        Didn't receive the code? <span class="font-bold underline">Resend Code</span>
                    </button>
                </div>
            </div>
        </form>

        <!-- Footer -->
        <div class="mt-12 pt-8 border-t border-zinc-50 w-full text-center">
            <a href="/" class="text-xs text-zinc-400 font-bold uppercase tracking-widest hover:text-zinc-600 transition-colors">Return to Homepage</a>
        </div>
    </div>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap');
        .font-serif-premium {
            font-family: "Playfair Display", serif;
        }
    </style>
</div>
