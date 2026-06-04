<div class="relative z-10 w-full max-w-xl bg-white rounded-[2.5rem] shadow-[0_32px_64px_-16px_rgba(0,0,0,0.5)] p-10 lg:p-16 text-center transition-all duration-500">
    <div class="flex justify-center mb-8">
        <div class="w-16 h-16 bg-[#D11218] rounded-2xl flex items-center justify-center transform rotate-3 shadow-xl shadow-red-600/20">
            @if($mode === 'subdomain')
                <x-heroicon-s-building-storefront class="w-10 h-10 text-white" />
            @else
                <x-heroicon-s-magnifying-glass class="w-10 h-10 text-white" />
            @endif
        </div>
    </div>

    <h1 class="text-4xl font-serif-premium font-bold text-zinc-900 mb-4">
        {{ $mode === 'subdomain' ? 'Restaurant Login' : 'Find Your Restaurant' }}
    </h1>
    <p class="text-zinc-500 font-medium mb-12">
        {{ $mode === 'subdomain' ? 'Enter your restaurant\'s unique name to access your dashboard.' : 'Enter your admin email address to find your restaurant URL.' }}
    </p>

    @if($mode === 'subdomain')
        <!-- Subdomain Login Form -->
        <form wire:submit.prevent="redirectToDashboard" class="space-y-6">
            <div>
                <label class="block text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-3 ml-1 text-left">Your Restaurant ID / URL</label>
                <div class="flex items-stretch shadow-sm rounded-2xl overflow-hidden border {{ $errors->has('subdomain') ? 'border-red-500 ring-4 ring-red-500/5' : 'border-zinc-100 focus-within:ring-4 focus-within:ring-red-600/5 focus-within:border-[#D11218]' }} transition-all duration-200">
                    <input 
                        type="text" 
                        wire:model.live="subdomain"
                        class="w-full bg-zinc-50 text-zinc-900 text-lg p-5 px-7 outline-none placeholder-zinc-300" 
                        placeholder="e.g. mitho-restro" 
                        required
                    >
                    <div class="bg-zinc-50 px-6 flex items-center border-l border-zinc-100">
                        <span class="text-zinc-400 font-bold text-lg tracking-tight">.{{ config('app.domain') }}</span>
                    </div>
                </div>
                @error('subdomain') 
                    <p class="text-xs text-red-600 mt-3 font-semibold flex items-center justify-center gap-1">
                        <x-heroicon-s-exclamation-triangle class="w-4 h-4" />
                        {{ $message }}
                    </p> 
                @enderror
            </div>

            <button type="submit" wire:loading.attr="disabled" class="w-full bg-[#D11218] hover:bg-[#b00f14] text-white py-5 rounded-2xl text-lg font-bold shadow-2xl shadow-red-600/20 transition-all duration-300 transform hover:-translate-y-1 active:scale-[0.98] flex items-center justify-center gap-3 group">
                <span wire:loading.remove>Go to Dashboard</span>
                <span wire:loading>Checking Restaurant...</span>
                <x-heroicon-s-arrow-right class="w-5 h-5 group-hover:translate-x-1 transition-transform" wire:loading.remove />
                <svg wire:loading class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </form>
    @else
        <!-- Email Search Form -->
        <form wire:submit.prevent="findByEmail" class="space-y-6">
            <div>
                <label class="block text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-3 ml-1 text-left">Your Admin Email</label>
                <div class="flex items-stretch shadow-sm rounded-2xl overflow-hidden border {{ $errors->has('email') ? 'border-red-500 ring-4 ring-red-500/5' : 'border-zinc-100 focus-within:ring-4 focus-within:ring-red-600/5 focus-within:border-[#D11218]' }} transition-all duration-200">
                    <input 
                        type="email" 
                        wire:model.live="email"
                        class="w-full bg-zinc-50 text-zinc-900 text-lg p-5 px-7 outline-none placeholder-zinc-300" 
                        placeholder="admin@your-restaurant.com" 
                        required
                    >
                </div>
                @error('email') 
                    <p class="text-xs text-red-600 mt-3 font-semibold flex items-center justify-center gap-1">
                        <x-heroicon-s-exclamation-triangle class="w-4 h-4" />
                        {{ $message }}
                    </p> 
                @enderror
            </div>

            @if(count($found_restaurants) > 0)
                <div class="bg-zinc-50 p-4 rounded-2xl space-y-3 mt-4 text-left">
                    <p class="text-[10px] text-zinc-400 font-black uppercase tracking-widest px-2">We found your restaurant(s):</p>
                    @foreach($found_restaurants as $rest)
                        <a href="http://{{ $rest->subdomain }}.{{ config('app.domain') }}/admin" class="flex items-center justify-between p-4 bg-white border border-zinc-100 rounded-xl hover:border-[#D11218] hover:shadow-lg hover:shadow-red-600/5 transition-all group">
                            <div>
                                <h4 class="font-bold text-zinc-900">{{ $rest->name }}</h4>
                                <p class="text-xs text-zinc-400">{{ $rest->subdomain }}.{{ config('app.domain') }}</p>
                            </div>
                            <x-heroicon-s-chevron-right class="w-5 h-5 text-zinc-300 group-hover:text-[#D11218] transition-colors" />
                        </a>
                    @endforeach
                </div>
            @endif

            <button type="submit" wire:loading.attr="disabled" class="w-full bg-zinc-900 hover:bg-black text-white py-5 rounded-2xl text-lg font-bold shadow-2xl shadow-zinc-600/20 transition-all duration-300 transform hover:-translate-y-1 active:scale-[0.98] flex items-center justify-center gap-3 group">
                <span wire:loading.remove>Search Restaurants</span>
                <span wire:loading>Searching...</span>
                <x-heroicon-s-magnifying-glass class="w-5 h-5 group-hover:scale-110 transition-transform" wire:loading.remove />
            </button>
        </form>
    @endif

    <div class="mt-8 flex flex-col items-center gap-4">
        <button wire:click="toggleMode" class="text-sm font-bold text-[#D11218] hover:underline">
            {{ $mode === 'subdomain' ? 'Forgot your restaurant URL?' : 'Back to Login' }}
        </button>
        
        <p class="text-sm text-zinc-500 font-medium">
            Not registered yet? <a href="/register" class="text-[#D11218] font-bold hover:underline ml-1">Launch your restaurant</a>
        </p>
    </div>
</div>
