<x-filament-panels::page>
    <form wire:submit="save">
        {{ $this->form }}

        <div class="mt-6">
            <x-filament::button type="submit" icon="heroicon-o-check">
                Save contact settings
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>