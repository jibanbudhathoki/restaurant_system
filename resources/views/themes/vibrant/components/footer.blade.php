<footer class="bg-slate-900 text-white py-16 px-6 text-center rounded-t-[3rem]">
    <h2 class="text-2xl font-black mb-4">{{ $restaurant->name }}</h2>
    <p class="text-slate-400 mb-8 max-w-sm mx-auto">{{ $restaurant->settings->address }}</p>
    <div class="flex justify-center gap-6 opacity-50">
        <x-heroicon-o-globe-alt class="w-6 h-6" />
        <x-heroicon-o-camera class="w-6 h-6" />
    </div>
</footer>
