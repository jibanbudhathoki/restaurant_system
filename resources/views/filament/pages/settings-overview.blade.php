<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Site Settings -->
        <div wire:click="openTab('site-settings')" class="cursor-pointer group">
            <x-filament::section class="hover:ring-2 hover:ring-primary-500 transition-all pointer-events-none">
                <div class="flex items-center gap-4">
                    <div class="p-3 rounded-xl bg-primary-500/10 text-primary-600">
                        <x-heroicon-o-globe-alt class="w-8 h-8" />
                    </div>
                    <div>
                        <h3 class="text-lg font-bold">General Settings</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Branding, logo, and contact info</p>
                    </div>
                </div>
            </x-filament::section>
        </div>

        <!-- Preferences -->
        <div wire:click="openTab('preferences')" class="cursor-pointer group">
            <x-filament::section class="hover:ring-2 hover:ring-primary-500 transition-all pointer-events-none">
                <div class="flex items-center gap-4">
                    <div class="p-3 rounded-xl bg-primary-500/10 text-primary-600">
                        <x-heroicon-o-adjustments-horizontal class="w-8 h-8" />
                    </div>
                    <div>
                        <h3 class="text-lg font-bold">Preferences</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Regional and language settings</p>
                    </div>
                </div>
            </x-filament::section>
        </div>

        <!-- Homepage Content -->
        <div wire:click="openTab('content')" class="cursor-pointer group">
            <x-filament::section class="hover:ring-2 hover:ring-primary-500 transition-all pointer-events-none">
                <div class="flex items-center gap-4">
                    <div class="p-3 rounded-xl bg-primary-500/10 text-primary-600">
                        <x-heroicon-o-pencil-square class="w-8 h-8" />
                    </div>
                    <div>
                        <h3 class="text-lg font-bold">Homepage Content</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Edit hero titles and images</p>
                    </div>
                </div>
            </x-filament::section>
        </div>

        <!-- Theme Settings -->
        <div wire:click="openTab('theme')" class="cursor-pointer group">
            <x-filament::section class="hover:ring-2 hover:ring-primary-500 transition-all pointer-events-none">
                <div class="flex items-center gap-4">
                    <div class="p-3 rounded-xl bg-primary-500/10 text-primary-600">
                        <x-heroicon-o-swatch class="w-8 h-8" />
                    </div>
                    <div>
                        <h3 class="text-lg font-bold">Theme Settings</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Switch themes and colors</p>
                    </div>
                </div>
            </x-filament::section>
        </div>

        <!-- Payments -->
        <x-filament::section class="opacity-50 grayscale cursor-not-allowed">
            <div class="flex items-center gap-4">
                <div class="p-3 rounded-xl bg-gray-500/10 text-gray-600">
                    <x-heroicon-o-credit-card class="w-8 h-8" />
                </div>
                <div>
                    <h3 class="text-lg font-bold">Payments</h3>
                    <p class="text-sm text-gray-500">Coming soon</p>
                </div>
            </div>
        </x-filament::section>
    </div>

    <!-- The Slide-over for editing -->
    <x-filament::modal id="edit-settings" width="3xl" slide-over>
        <x-slot name="header">
            <h2 class="text-xl font-bold">{{ $this->activeTabTitle }}</h2>
        </x-slot>

        <x-filament-panels::form wire:submit="save" wire:key="form-{{ $activeTab }}">
            {{ $this->form }}

            <div class="mt-8 flex justify-end gap-3">
                <x-filament::button color="gray" x-on:click="close()">
                    Cancel
                </x-filament::button>
                <x-filament::button type="submit">
                    Save Changes
                </x-filament::button>
            </div>
        </x-filament-panels::form>
    </x-filament::modal>
</x-filament-panels::page>
