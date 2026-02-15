<div class="p-4">
    <h2 class="font-bold text-lg">Vote for Organizers</h2>
    
    @foreach ($polls as $poll)
        <div class="p-2 bg-gray-100 rounded mt-3">
            <p><strong>{{ $poll->user->name }}</strong> wants to become an organizer.</p>
            <p>Votes: {{ $poll->votes }}</p>
            
            <button wire:click="vote({{ $poll->id }})"
                class="mt-2 bg-green-500 text-white px-4 py-2 rounded hover:bg-green-700">
                Vote
            </button>
        </div>
    @endforeach

    @if (session()->has('message'))
        <p class="text-green-500 mt-2">{{ session('message') }}</p>
    @endif

    @if (session()->has('error'))
        <p class="text-red-500 mt-2">{{ session('error') }}</p>
    @endif
</div>
