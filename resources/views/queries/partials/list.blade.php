@if ($queries->count() > 0)
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h3 class="font-semibold text-xl mb-4">Queries</h3>
        <ul>
            @foreach ($queries as $query)
                @include('queries.partials.single', ['query' => $query])
            @endforeach
        </ul>
        <div class="mt-6">
            {{ $queries->links() }}
        </div>
    </div>
@else@if ($queries->count() > 0)
    <div class="space-y-6">
        @foreach ($queries as $query)
            @include('queries.partials.single', ['query' => $query])
        @endforeach

        <div class="pt-4 border-t">
            {{ $queries->links() }}
        </div>
    </div>
@else
    <div class="bg-white shadow rounded-lg p-6 text-center">
        @if($this->hasActiveFilters())
            <p class="text-gray-500 mb-4">No queries found matching your filters.</p>
            <button wire:click="resetFilters" 
                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                Reset Filters
            </button>
        @else
            <p class="text-gray-500">No queries available yet. Be the first to ask a question!</p>
        @endif
    </div>
@endif

    <div class="bg-white shadow rounded-lg p-6 text-center">
        @if($this->hasActiveFilters())
            <p class="text-gray-500 mb-4">No queries found matching your filters.</p>
            <button wire:click="resetFilters" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                Reset Filters
            </button>
        @else
            <p class="text-gray-500">No queries available yet. Be the first to ask a question!</p>
        @endif
    </div>
@endif
