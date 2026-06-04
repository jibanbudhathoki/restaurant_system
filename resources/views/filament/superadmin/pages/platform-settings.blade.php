<x-filament-panels::page>
    <x-filament-panels::form wire:submit="save">
        {{ $this->form }}

        <div class="flex flex-wrap items-center gap-4 justify-start">
            <x-filament::button type="submit" size="lg" class="bg-red-600 hover:bg-red-500 shadow-lg shadow-red-600/20">
                Save Global Settings
            </x-filament::button>
        </div>
    </x-filament-panels::form>
</x-filament-panels::page>
