<div class="flex min-h-screen bg-zinc-950 relative overflow-hidden items-center justify-center p-6">
    <!-- Fonts & CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    
    <!-- Background Elements -->
    <div class="absolute inset-0 z-0">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-red-900/20 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-zinc-900/40 rounded-full blur-[120px]"></div>
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-[0.03]"></div>
    </div>

    <div class="relative z-10 w-full max-w-[440px] animate-in fade-in zoom-in duration-700">
        
        <!-- Logo/Header -->
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-red-600 rounded-2xl shadow-2xl shadow-red-600/30 mb-6 transform rotate-3">
                <x-heroicon-s-shield-check class="w-10 h-10 text-white" />
            </div>
            <h1 class="text-3xl font-bold tracking-tight text-white mb-2 font-outfit">Control Center</h1>
            <p class="text-zinc-500 font-medium font-outfit">Secure Authorization Required</p>
        </div>

        <!-- Login Card -->
        <div class="bg-zinc-900/50 backdrop-blur-xl border border-white/5 rounded-[2rem] p-10 shadow-[0_32px_64px_-16px_rgba(0,0,0,0.5)]">
            <form wire:submit.prevent="authenticate" class="space-y-6">
                {{ $this->form }}

                <button type="submit" class="w-full bg-red-600 hover:bg-red-500 text-white font-bold py-4 rounded-xl shadow-lg shadow-red-600/20 transition-all duration-300 transform active:scale-[0.98] flex items-center justify-center gap-2 font-outfit">
                    <span>Access Platform</span>
                    <x-heroicon-m-arrow-right class="w-4 h-4" />
                </button>
            </form>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center">
            <p class="text-zinc-600 text-xs font-bold uppercase tracking-[0.2em] font-outfit">
                &copy; {{ date('Y') }} NepCafe Global Systems
            </p>
        </div>
    </div>

    <style>
        .font-outfit {
            font-family: 'Outfit', sans-serif !important;
        }
        /* Custom styles to force dark mode look for the form */
        .fi-input-wrapper {
            background-color: rgba(39, 39, 42, 0.5) !important;
            border-color: rgba(255, 255, 255, 0.05) !important;
            border-radius: 0.75rem !important;
            color: white !important;
        }
        .fi-input-wrapper input {
            color: white !important;
        }
        .fi-fo-field-wrp-label label {
            color: #71717a !important;
            text-transform: uppercase !important;
            letter-spacing: 0.1em !important;
            font-size: 0.7rem !important;
            font-weight: 800 !important;
        }
        /* Completely clear Filament simple layout containers */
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
