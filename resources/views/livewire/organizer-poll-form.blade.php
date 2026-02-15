<div class="p-4">
    <h2 class="font-bold text-lg">Apply to Become an Organizer</h2>
    <button wire:click="createPoll"
        class="mt-3 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-700">
        Create Poll
    </button>

    @if (session()->has('message'))
        <p class="text-green-500 mt-2">{{ session('message') }}</p>
    @endif
</div>
