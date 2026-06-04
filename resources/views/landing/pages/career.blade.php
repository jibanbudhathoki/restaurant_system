<x-layouts.platform>
    <section class="pt-32 pb-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-bold text-slate-900 mb-4">Join Our Team</h1>
            <p class="text-slate-600 max-w-2xl mx-auto">Help us build the future of restaurant technology in Nepal.</p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            <div class="bg-white border border-gray-100 rounded-2xl p-8 text-center shadow-sm">
                <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-heroicon-o-briefcase class="w-8 h-8 text-[#D11218]" />
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">No Open Roles Right Now</h3>
                <p class="text-slate-600">We aren't actively hiring at the moment, but we are always looking to connect with talented people. Feel free to send your resume to <a href="mailto:careers@{{ config('app.domain') }}" class="text-[#D11218] font-semibold hover:underline">careers@{{ config('app.domain') }}</a>.</p>
            </div>
        </div>
    </section>
</x-layouts.platform>
