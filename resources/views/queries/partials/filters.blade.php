<div class="mb-6 flex flex-wrap items-center gap-3 bg-gray-50 p-3 rounded-md border">
    <!-- Unanswered -->
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" wire:model.live="filterUnanswered" value="1" class="rounded">
        <span>Unanswered Only</span>
    </label>

    <!-- Category -->
    <select wire:model.live="filterCategory" 
        class="text-sm border-gray-300 rounded-md px-2 py-1 focus:ring-blue-500 focus:border-blue-500">
        <option value="">All Categories</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>

    <!-- Reset -->
    <button type="button" wire:click="resetFilters"
        class="text-sm bg-gray-200 px-3 py-1.5 rounded-md hover:bg-gray-300 transition">
        Reset
    </button>

    <!-- Results count -->
    @if($this->hasActiveFilters())
        <span class="text-xs text-gray-600 ml-auto">
            {{ $queries->total() }} result(s) found
        </span>
    @endif
</div>
