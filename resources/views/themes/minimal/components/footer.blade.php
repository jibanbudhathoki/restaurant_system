<footer class="py-20 bg-slate-50 text-center border-t border-gray-100">
    <p class="text-slate-400 text-xs tracking-widest uppercase mb-4">&copy; {{ date('Y') }} {{ $restaurant->name }}</p>
    <p class="text-slate-500 text-sm">{{ $restaurant->settings->address }}</p>
</footer>
