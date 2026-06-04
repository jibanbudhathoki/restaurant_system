<x-layouts.platform>
    @include('landing.sections.pricing')

    <!-- Comparison Table Section -->
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-[900] text-slate-900 mb-4">Compare <span class="text-[#D11218]">All</span> Features</h2>
                <p class="text-slate-600">A detailed breakdown of everything you get with each plan.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-0">
                    <thead>
                        <tr>
                            <th class="py-6 px-4 bg-white border-b border-slate-200 rounded-tl-2xl text-slate-900 font-bold uppercase tracking-wider text-[12px]">Feature</th>
                            <th class="py-6 px-4 bg-white border-b border-slate-200 text-center text-slate-900 font-bold uppercase tracking-wider text-[12px]">Starter</th>
                            <th class="py-6 px-4 bg-red-50 border-b border-red-100 text-center text-[#D11218] font-bold uppercase tracking-wider text-[12px]">Professional</th>
                            <th class="py-6 px-4 bg-white border-b border-slate-200 rounded-tr-2xl text-center text-slate-900 font-bold uppercase tracking-wider text-[12px]">Enterprise</th>
                        </tr>
                    </thead>
                    <tbody class="text-[14px]">
                        <!-- core features -->
                        <tr>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white font-medium text-slate-700">Digital QR Menu</td>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white text-center"><x-heroicon-s-check class="w-5 h-5 text-green-500 mx-auto" /></td>
                            <td class="py-4 px-4 border-b border-red-50 bg-red-50/50 text-center"><x-heroicon-s-check class="w-5 h-5 text-green-500 mx-auto" /></td>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white text-center"><x-heroicon-s-check class="w-5 h-5 text-green-500 mx-auto" /></td>
                        </tr>
                        <tr>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white font-medium text-slate-700">Order Management</td>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white text-center"><x-heroicon-s-check class="w-5 h-5 text-green-500 mx-auto" /></td>
                            <td class="py-4 px-4 border-b border-red-50 bg-red-50/50 text-center"><x-heroicon-s-check class="w-5 h-5 text-green-500 mx-auto" /></td>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white text-center"><x-heroicon-s-check class="w-5 h-5 text-green-500 mx-auto" /></td>
                        </tr>
                        <tr>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white font-medium text-slate-700">Custom Subdomain</td>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white text-center"><x-heroicon-s-minus class="w-5 h-5 text-slate-300 mx-auto" /></td>
                            <td class="py-4 px-4 border-b border-red-50 bg-red-50/50 text-center"><x-heroicon-s-check class="w-5 h-5 text-green-500 mx-auto" /></td>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white text-center"><x-heroicon-s-check class="w-5 h-5 text-green-500 mx-auto" /></td>
                        </tr>
                        <tr>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white font-medium text-slate-700">Inventory Management</td>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white text-center"><x-heroicon-s-minus class="w-5 h-5 text-slate-300 mx-auto" /></td>
                            <td class="py-4 px-4 border-b border-red-50 bg-red-50/50 text-center"><x-heroicon-s-check class="w-5 h-5 text-green-500 mx-auto" /></td>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white text-center"><x-heroicon-s-check class="w-5 h-5 text-green-500 mx-auto" /></td>
                        </tr>
                        <tr>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white font-medium text-slate-700">Multi-Outlet Management</td>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white text-center"><x-heroicon-s-minus class="w-5 h-5 text-slate-300 mx-auto" /></td>
                            <td class="py-4 px-4 border-b border-red-50 bg-red-50/50 text-center"><x-heroicon-s-minus class="w-5 h-5 text-slate-300 mx-auto" /></td>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white text-center"><x-heroicon-s-check class="w-5 h-5 text-green-500 mx-auto" /></td>
                        </tr>
                        <tr>
                            <td class="py-4 px-4 border-b border-slate-100 rounded-bl-2xl bg-white font-medium text-slate-700">Priority 24/7 Phone Support</td>
                            <td class="py-4 px-4 border-b border-slate-100 bg-white text-center"><x-heroicon-s-minus class="w-5 h-5 text-slate-300 mx-auto" /></td>
                            <td class="py-4 px-4 border-b border-red-50 bg-red-50/50 text-center"><x-heroicon-s-minus class="w-5 h-5 text-slate-300 mx-auto" /></td>
                            <td class="py-4 px-4 border-b border-slate-100 rounded-br-2xl bg-white text-center"><x-heroicon-s-check class="w-5 h-5 text-green-500 mx-auto" /></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-24 bg-white">
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-[900] text-slate-900 mb-4">Frequently Asked <span class="text-[#D11218]">Questions</span></h2>
                <p class="text-slate-600">Everything you need to know about our plans and billing.</p>
            </div>

            <div class="space-y-4">
                <div class="border border-slate-100 rounded-2xl p-6 hover:border-[#D11218]/30 transition-all cursor-pointer group">
                    <div class="flex justify-between items-center">
                        <h4 class="font-bold text-slate-900 group-hover:text-[#D11218] transition-colors">Can I change my plan later?</h4>
                        <x-heroicon-o-chevron-down class="w-5 h-5 text-slate-400 group-hover:text-[#D11218]" />
                    </div>
                    <p class="mt-4 text-slate-500 text-sm leading-relaxed">Yes! You can upgrade or downgrade your plan at any time from your account settings. If you upgrade, the price difference will be prorated.</p>
                </div>
                <div class="border border-slate-100 rounded-2xl p-6 hover:border-[#D11218]/30 transition-all cursor-pointer group">
                    <div class="flex justify-between items-center">
                        <h4 class="font-bold text-slate-900 group-hover:text-[#D11218] transition-colors">Do you offer a free trial?</h4>
                        <x-heroicon-o-chevron-down class="w-5 h-5 text-slate-400 group-hover:text-[#D11218]" />
                    </div>
                    <p class="mt-4 text-slate-500 text-sm leading-relaxed">Absolutely! We offer a 14-day full-featured free trial for all our plans. No credit card is required to start your trial.</p>
                </div>
                <div class="border border-slate-100 rounded-2xl p-6 hover:border-[#D11218]/30 transition-all cursor-pointer group">
                    <div class="flex justify-between items-center">
                        <h4 class="font-bold text-slate-900 group-hover:text-[#D11218] transition-colors">What happens after my trial ends?</h4>
                        <x-heroicon-o-chevron-down class="w-5 h-5 text-slate-400 group-hover:text-[#D11218]" />
                    </div>
                    <p class="mt-4 text-slate-500 text-sm leading-relaxed">After your 14-day trial, you can choose a plan that fits your needs and provide payment details to continue using our services. Your data will remain safe.</p>
                </div>
            </div>
        </div>
    </section>

    @include('landing.sections.cta')
</x-layouts.platform>
