<div class="p-4">
    <form wire:submit="create">
        {{ $this->form }}
        
        <x-button type="submit" class="mt-4 bg-blue-500">
            Create
        </x-button>
    </form>
    
    <x-filament-actions::modals />
</div>