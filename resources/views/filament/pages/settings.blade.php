<x-filament-panels::page>
    @if($activeSection === null)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
            <!-- Branding Card -->
            <button wire:click="setActiveSection('branding')" class="flex items-start p-6 bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 hover:border-blue-500 transition-all text-left group">
                <div class="p-4 bg-blue-50 dark:bg-blue-900/30 rounded-lg text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform">
                    <x-heroicon-o-sparkles class="w-8 h-8" />
                </div>
                <div class="ml-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">General Branding</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Logo, Hero image, and site identification.</p>
                    <span class="text-xs font-semibold text-blue-600 mt-4 inline-block">Change Settings →</span>
                </div>
            </button>

            <!-- Content Card -->
            <button wire:click="setActiveSection('content')" class="flex items-start p-6 bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 hover:border-blue-500 transition-all text-left group">
                <div class="p-4 bg-purple-50 dark:bg-purple-900/30 rounded-lg text-purple-600 dark:text-purple-400 group-hover:scale-110 transition-transform">
                    <x-heroicon-o-document-text class="w-8 h-8" />
                </div>
                <div class="ml-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Homepage Content</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Navbar toggles, button labels, and section titles.</p>
                    <span class="text-xs font-semibold text-blue-600 mt-4 inline-block">Change Settings →</span>
                </div>
            </button>

            <!-- Contact Card -->
            <button wire:click="setActiveSection('contact')" class="flex items-start p-6 bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 hover:border-blue-500 transition-all text-left group">
                <div class="p-4 bg-green-50 dark:bg-green-900/30 rounded-lg text-green-600 dark:text-green-400 group-hover:scale-110 transition-transform">
                    <x-heroicon-o-map-pin class="w-8 h-8" />
                </div>
                <div class="ml-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Contact Information</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Address, Phone numbers, and Email details.</p>
                    <span class="text-xs font-semibold text-blue-600 mt-4 inline-block">Change Settings →</span>
                </div>
            </button>

            <!-- Social Card -->
            <button wire:click="setActiveSection('social')" class="flex items-start p-6 bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 hover:border-blue-500 transition-all text-left group">
                <div class="p-4 bg-pink-50 dark:bg-pink-900/30 rounded-lg text-pink-600 dark:text-pink-400 group-hover:scale-110 transition-transform">
                    <x-heroicon-o-share class="w-8 h-8" />
                </div>
                <div class="ml-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Social Networks</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage links to Facebook, Instagram, and more.</p>
                    <span class="text-xs font-semibold text-blue-600 mt-4 inline-block">Change Settings →</span>
                </div>
            </button>

            <!-- SEO Card -->
            <button wire:click="setActiveSection('seo')" class="flex items-start p-6 bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 hover:border-blue-500 transition-all text-left group">
                <div class="p-4 bg-orange-50 dark:bg-orange-900/30 rounded-lg text-orange-600 dark:text-orange-400 group-hover:scale-110 transition-transform">
                    <x-heroicon-o-magnifying-glass class="w-8 h-8" />
                </div>
                <div class="ml-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">SEO & Metadata</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Titles, descriptions, and sharing images for Google.</p>
                    <span class="text-xs font-semibold text-blue-600 mt-4 inline-block">Change Settings →</span>
                </div>
            </button>

            <!-- Localization Card -->
            <button wire:click="setActiveSection('localization')" class="flex items-start p-6 bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 hover:border-blue-500 transition-all text-left group">
                <div class="p-4 bg-teal-50 dark:bg-teal-900/30 rounded-lg text-teal-600 dark:text-teal-400 group-hover:scale-110 transition-transform">
                    <x-heroicon-o-globe-asia-australia class="w-8 h-8" />
                </div>
                <div class="ml-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Localization & Finance</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Currency, Taxes, and Timezone settings.</p>
                    <span class="text-xs font-semibold text-blue-600 mt-4 inline-block">Change Settings →</span>
                </div>
            </button>

            <!-- Advanced Card -->
            <button wire:click="setActiveSection('advanced')" class="flex items-start p-6 bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 hover:border-blue-500 transition-all text-left group">
                <div class="p-4 bg-slate-50 dark:bg-slate-900/30 rounded-lg text-slate-600 dark:text-slate-400 group-hover:scale-110 transition-transform">
                    <x-heroicon-o-code-bracket class="w-8 h-8" />
                </div>
                <div class="ml-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Advanced Settings</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Custom Header/Footer scripts and Analytics.</p>
                    <span class="text-xs font-semibold text-blue-600 mt-4 inline-block">Change Settings →</span>
                </div>
            </button>

            <!-- Preferences Card -->
            <button wire:click="setActiveSection('preferences')" class="flex items-start p-6 bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 hover:border-blue-500 transition-all text-left group">
                <div class="p-4 bg-yellow-50 dark:bg-yellow-900/30 rounded-lg text-yellow-600 dark:text-yellow-400 group-hover:scale-110 transition-transform">
                    <x-heroicon-o-paint-brush class="w-8 h-8" />
                </div>
                <div class="ml-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Storefront Preferences</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Change your site theme and visual style.</p>
                    <span class="text-xs font-semibold text-blue-600 mt-4 inline-block">Change Settings →</span>
                </div>
            </button>

            <!-- Domain Card -->
            <button wire:click="setActiveSection('domain')" class="flex items-start p-6 bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 hover:border-blue-500 transition-all text-left group">
                <div class="p-4 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform">
                    <x-heroicon-o-globe-alt class="w-8 h-8" />
                </div>
                <div class="ml-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Domain & URL</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage your custom domain and system subdomain.</p>
                    <span class="text-xs font-semibold text-blue-600 mt-4 inline-block">Change Settings →</span>
                </div>
            </button>

            <!-- Security Card -->
            <button wire:click="setActiveSection('security')" class="flex items-start p-6 bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 hover:border-blue-500 transition-all text-left group">
                <div class="p-4 bg-red-50 dark:bg-red-900/30 rounded-lg text-red-600 dark:text-red-400 group-hover:scale-110 transition-transform">
                    <x-heroicon-o-lock-closed class="w-8 h-8" />
                </div>
                <div class="ml-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Security</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Change your login email and password.</p>
                    <span class="text-xs font-semibold text-blue-600 mt-4 inline-block">Change Settings →</span>
                </div>
            </button>
        </div>
    @else
        <x-filament-panels::form wire:submit="save">
            {{ $this->form }}

            <div class="mt-6 flex items-center gap-4">
                <button type="submit" class="fi-btn relative grid-flow-col items-center justify-center font-semibold outline-none transition duration-75 focus-visible:ring-2 rounded-lg fi-btn-color-primary fi-color-primary fi-size-md fi-btn-size-md gap-1.5 px-3 py-2 text-sm inline-grid shadow-sm bg-custom-600 text-white hover:bg-custom-500 focus-visible:ring-custom-500/50 dark:bg-custom-500 dark:hover:bg-custom-400 dark:focus-visible:ring-custom-400/50" style="--c-400:var(--primary-400);--c-500:var(--primary-500);--c-600:var(--primary-600);">
                    Save Changes
                </button>

                <button type="button" wire:click="setActiveSection(null)" class="fi-btn relative grid-flow-col items-center justify-center font-semibold outline-none transition duration-75 focus-visible:ring-2 rounded-lg fi-btn-color-gray fi-color-gray fi-size-md fi-btn-size-md gap-1.5 px-3 py-2 text-sm inline-grid shadow-sm bg-white text-gray-950 hover:bg-gray-50 focus-visible:ring-primary-500/50 dark:bg-white/5 dark:text-white dark:hover:bg-white/10 ring-1 ring-gray-950/10 dark:ring-white/20">
                    Back to Hub
                </button>
            </div>
        </x-filament-panels::form>
    @endif
</x-filament-panels::page>
