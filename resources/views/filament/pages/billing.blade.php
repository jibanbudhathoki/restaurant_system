<x-filament-panels::page>
    <x-filament::grid columns="1" lg="3" gap="8">
        <!-- Main Content -->
        <x-filament::grid.column span="1" lg="2">
            <div class="space-y-8">
                <x-filament::section>
                    <x-slot name="heading">
                        <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                            <div>
                                <h2 class="text-2xl font-black tracking-tight">Subscription Center</h2>
                                <p class="text-zinc-500 text-sm mt-1">Powering your restaurant's digital presence.</p>
                            </div>
                            @if($plan)
                                <x-filament::badge color="primary" size="lg" class="font-black uppercase tracking-widest px-4 py-2">
                                    {{ $plan->name }} Plan
                                </x-filament::badge>
                            @endif
                        </div>
                    </x-slot>

                    @if($plan)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 my-8">
                            <div class="p-6 rounded-2xl bg-zinc-50 dark:bg-white/5 border border-zinc-100 dark:border-white/10">
                                <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1">Billing Cycle</p>
                                <p class="text-lg font-bold">Monthly Billing</p>
                            </div>
                            <div class="p-6 rounded-2xl bg-zinc-50 dark:bg-white/5 border border-zinc-100 dark:border-white/10">
                                <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1">Next Renewal</p>
                                <p class="text-lg font-bold">
                                    {{ $restaurant->trial_ends_at ? $restaurant->trial_ends_at->format('M d, Y') : 'Active' }}
                                </p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <h3 class="text-xs font-black text-zinc-400 uppercase tracking-widest">Premium Features Included</h3>
                            <x-filament::grid columns="1" sm="2" gap="4">
                                @foreach($plan->features as $feature)
                                    <div class="flex items-center gap-3 p-3 rounded-xl bg-zinc-50/50 dark:bg-white/5 border border-zinc-100 dark:border-white/5">
                                        <x-heroicon-s-check-circle class="w-5 h-5 text-primary-600" />
                                        <span class="text-sm font-medium">{{ $feature['feature'] }}</span>
                                    </div>
                                @endforeach
                            </x-filament::grid>
                        </div>
                    @else
                        <div class="p-10 text-center">
                            <x-heroicon-o-exclamation-triangle class="text-danger-500 mx-auto mb-4" style="width: 3rem; height: 3rem;" />
                            <h3 class="text-xl font-black mb-2">No Active Plan</h3>
                            <p class="text-zinc-500 mb-8 max-w-sm mx-auto">
                                Unlock your restaurant's full potential by selecting a plan that fits your growth.
                            </p>
                            <x-filament::button color="danger" size="lg" icon="heroicon-m-sparkles">
                                Explore Premium Plans
                            </x-filament::button>
                        </div>
                    @endif

                    <x-slot name="footer">
                        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                            <p class="text-xs text-zinc-500 italic">Ready to scale up? Compare all plans anytime.</p>
                            <x-filament::button color="gray" outlined size="sm" icon="heroicon-m-arrows-right-left">
                                Upgrade or Change
                            </x-filament::button>
                        </div>
                    </x-slot>
                </x-filament::section>

                <x-filament::section icon="heroicon-o-document-text" heading="Payment Ledger">
                    <div class="text-center py-12">
                        <x-heroicon-o-document-text class="text-zinc-200 dark:text-zinc-800 mx-auto mb-4" style="width: 3rem; height: 3rem;" />
                        <p class="text-zinc-500 font-medium text-sm">Your digital paper trail will appear here.</p>
                    </div>
                </x-filament::section>
            </div>
        </x-filament::grid.column>

        <!-- Sidebar -->
        <x-filament::grid.column span="1">
            <div class="space-y-8">
                @if($trialDaysRemaining !== null)
                    <x-filament::section class="bg-zinc-950 dark:bg-zinc-900 border-primary-500/20">
                        <x-slot name="heading">
                            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-500">Trial Intelligence</p>
                        </x-slot>

                        <div class="mb-8 mt-2">
                            <div class="flex items-baseline gap-2 mb-4">
                                <span class="text-6xl font-black tracking-tighter">{{ round(max(0, $trialDaysRemaining)) }}</span>
                                <span class="text-[10px] font-black uppercase tracking-widest text-zinc-500">Days Left</span>
                            </div>
                            
                            <div class="w-full bg-zinc-100 dark:bg-white/10 h-2.5 rounded-full overflow-hidden p-0.5 border border-zinc-200 dark:border-white/5">
                                <div class="bg-primary-600 h-full rounded-full transition-all duration-1000 shadow-lg shadow-primary-500/40" 
                                     style="width: {{ ($trialDaysRemaining / 14) * 100 }}%"></div>
                            </div>
                        </div>

                        <p class="text-xs text-zinc-500 leading-relaxed mb-8">
                            Experience ends on <span class="font-bold text-zinc-700 dark:text-zinc-300">{{ $restaurant->trial_ends_at->format('M d, Y') }}</span>. 
                            Keep your services running by linking a payment method.
                        </p>

                        <x-filament::button color="primary" size="lg" icon="heroicon-m-credit-card" class="w-full shadow-xl shadow-primary-600/20">
                            Secure Access Now
                        </x-filament::button>
                    </x-filament::section>
                @endif

                <x-filament::section heading="Linked Wallets" icon="heroicon-o-wallet">
                    <div class="flex items-center gap-4 p-4 rounded-xl bg-zinc-50 dark:bg-white/5 border border-zinc-100 dark:border-white/10 mb-6">
                        <div class="w-12 h-12 rounded-lg bg-white dark:bg-zinc-900 flex items-center justify-center border border-zinc-100 dark:border-white/5 shadow-sm">
                            <x-heroicon-o-credit-card class="text-zinc-400" style="width: 1.5rem; height: 1.5rem;" />
                        </div>
                        <div>
                            <p class="font-black text-sm">None Linked</p>
                            <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Ready for setup</p>
                        </div>
                    </div>
                    
                    <div class="p-4 rounded-xl bg-primary-50/30 dark:bg-primary-500/5 border border-primary-100 dark:border-primary-500/10">
                        <p class="text-[10px] text-zinc-500 leading-relaxed text-center font-medium italic">
                            Secured gateway for <span class="font-bold">Khalti, eSewa</span>, and <span class="font-bold">Stripe</span>.
                        </p>
                    </div>
                </x-filament::section>
            </div>
        </x-filament::grid.column>
    </x-filament::grid>
</x-filament-panels::page>
