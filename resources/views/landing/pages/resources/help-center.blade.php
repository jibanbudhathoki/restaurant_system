<x-layouts.platform>
    <div class="relative overflow-hidden bg-white pt-24 pb-32">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[500px] opacity-20 pointer-events-none">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-200 to-indigo-200 blur-[100px] rounded-full mix-blend-multiply"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-[#D11218] font-bold tracking-wider uppercase text-sm bg-red-50 px-4 py-1.5 rounded-full inline-block mb-6">Support</span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-[900] tracking-tighter text-slate-900 mb-6 leading-tight">
                    Help Center
                </h1>
                <p class="text-xl text-slate-600 leading-relaxed">
                    Find answers fast. Browse our guides, FAQs, and tutorials to get the most out of your platform.
                </p>
            </div>

            {{-- Search --}}
            <div class="max-w-2xl mx-auto mb-20">
                <div class="relative">
                    <x-heroicon-o-magnifying-glass class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" />
                    <input type="text" placeholder="Search for articles, tutorials, FAQs..." class="w-full pl-14 pr-6 py-4 rounded-2xl border border-slate-200 text-lg focus:outline-none focus:ring-2 focus:ring-[#D11218]/20 focus:border-[#D11218] bg-slate-50 transition-all" />
                </div>
            </div>

            {{-- Categories --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $categories = [
                        ['title' => 'Getting Started', 'desc' => 'Set up your account, add your first restaurant, and configure your menu in minutes.', 'icon' => 'rocket-launch', 'articles' => 8],
                        ['title' => 'POS & Orders', 'desc' => 'Learn how to manage orders, tables, and payments from your Cloud POS dashboard.', 'icon' => 'calculator', 'articles' => 12],
                        ['title' => 'Menu Management', 'desc' => 'Add categories, items, modifiers, and pricing. Set up your digital menu.', 'icon' => 'clipboard-document-list', 'articles' => 6],
                        ['title' => 'Staff & Roles', 'desc' => 'Configure permissions, invite team members, and manage access levels.', 'icon' => 'users', 'articles' => 5],
                        ['title' => 'Billing & Plans', 'desc' => 'Understand your subscription, invoices, and how to upgrade or downgrade.', 'icon' => 'credit-card', 'articles' => 4],
                        ['title' => 'Integrations', 'desc' => 'Connect with printers, kitchen displays, payment gateways, and third-party apps.', 'icon' => 'puzzle-piece', 'articles' => 7],
                    ];
                @endphp

                @foreach($categories as $cat)
                <div class="group bg-white rounded-2xl border border-slate-100 p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer">
                    <div class="w-12 h-12 bg-red-50 group-hover:bg-[#D11218] rounded-xl flex items-center justify-center mb-6 transition-colors">
                        <x-dynamic-component :component="'heroicon-o-' . $cat['icon']" class="w-6 h-6 text-[#D11218] group-hover:text-white transition-colors" />
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">{{ $cat['title'] }}</h3>
                    <p class="text-slate-600 mb-4 leading-relaxed">{{ $cat['desc'] }}</p>
                    <span class="text-sm font-semibold text-[#D11218]">{{ $cat['articles'] }} articles →</span>
                </div>
                @endforeach
            </div>

            {{-- Contact Support CTA --}}
            <div class="mt-20 text-center bg-slate-50 rounded-3xl p-12 border border-slate-100">
                <h3 class="text-2xl font-bold text-slate-900 mb-3">Can't find what you're looking for?</h3>
                <p class="text-slate-600 mb-8 text-lg">Our support team typically responds within 2 hours.</p>
                <a href="{{ route('landing.contact') }}" class="bg-[#D11218] text-white px-8 py-4 rounded-xl text-lg font-bold hover:bg-[#b00f14] transition-all shadow-lg shadow-red-100 inline-block">
                    Contact Support
                </a>
            </div>
        </div>
    </div>
</x-layouts.platform>
