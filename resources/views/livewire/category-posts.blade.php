<div class="md:px-10 mt-8 px-4">
    <h2 class="text-2xl font-bold text-center mb-6">Posts in Category: {{ $category->name }}</h2>

    {{-- Display posts --}}
    @foreach($posts as $post)
        <livewire:post-card :post="$post" :key="$post->id" />
    @endforeach

    {{-- Load More Button --}}
    @if($posts->hasMorePages())
        <div class="flex justify-center mt-4">
            <button wire:click="loadMore" wire:loading.attr="disabled"
                    class="bg-blue-500 text-white hover:bg-blue-600 px-4 py-2 rounded-md font-semibold relative">
                Load More
                <span wire:loading wire:target="loadMore"
                      class="absolute inset-0 flex items-center justify-center bg-blue-500/80 rounded-md">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                        </path>
                    </svg>
                </span>
            </button>
        </div>
    @endif
</div>
