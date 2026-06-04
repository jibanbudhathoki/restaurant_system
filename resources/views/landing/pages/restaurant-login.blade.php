<x-layouts.platform>
<div class="min-h-screen w-full flex items-center justify-center relative p-4 sm:p-8 bg-zinc-900">
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/bg-login.png') }}" class="w-full h-full object-cover opacity-40 grayscale-[0.2]" alt="Background">
        <div class="absolute inset-0 bg-gradient-to-br from-zinc-950/80 via-zinc-950/50 to-zinc-950/80"></div>
    </div>

    @livewire('saa-s.restaurant-login')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap');
        .font-serif-premium { font-family: "Playfair Display", serif; }
    </style>
</div>
</x-layouts.platform>
