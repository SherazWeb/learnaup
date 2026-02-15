<div class="p-4">
    <form wire:submit.prevent="save">
        {{ $this->form }}
        
        <x-button type="submit" class="mt-4 bg-blue-500">
            Update Post
        </x-button>
    </form>
    
    <x-filament-actions::modals />
</div>
