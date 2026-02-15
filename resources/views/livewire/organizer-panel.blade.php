<div class="p-4 bg-white shadow-lg rounded-xl">

    <h2 class="font-bold text-xl text-center mb-4">Apply to Become an Organizer</h2>

    <!-- Check if the user is an organizer -->
    @if (!auth()->user()->isOrganizer())  <!-- Assuming $userIsOrganizer is a boolean indicating if the user is an organizer -->
        @if (!$userPoll)
            <!-- Create Poll Button (Only show if the user doesn't already have a poll) -->
            <button wire:click="createPoll"
                class="mt-3 bg-green-500 text-white px-4 py-2 rounded-lg block text-center hover:bg-green-700">
                Create Poll
            </button>
        @else
            <p class="text-center text-gray-600 mb-4">
                Your poll is active. Ask others to vote for you!
            </p>
        @endif
    @else
        <!-- If the user is an organizer, show a message or nothing at all -->
        <p class="text-center text-gray-600 mb-4">
            You are already an organizer. Thank you for your participation!
        </p>
    @endif

    <h3 class="font-bold text-lg mt-6">Vote for Organizers</h3>
    <div class="mt-3 space-y-3">
        @foreach ($polls as $poll)
            <div class="p-3 bg-gray-100 rounded-lg">
                <div class="flex justify-between items-center">
                    <span><strong>{{ $poll->user->name }}</strong> needs votes!</span>
                    <button wire:click="vote({{ $poll->id }})"
                        class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-700"
                        @if ($poll->votes >= 25) disabled class="opacity-50 cursor-not-allowed" @endif>
                        Vote
                    </button>
                    @if(auth()->id() == $poll->user_id) <!-- Check if the logged-in user is the comment owner -->
                        <button wire:click="confirmDelete({{ $poll->id }})" 
                            class="mt-2 hover:bg-red-600 text-sm px-3 py-2 text-white rounded" style="background:#f56565">
                            Delete
                        </button>
                    @endif      
                </div>

                {{-- Vote Progress Bar --}}
                <div class="relative w-full bg-gray-300 rounded-full h-4 mt-2">
                    <div class="bg-blue-500 h-4 rounded-full transition-all"
                        style="width: {{ ($poll->votes / 25) * 100 }}%;">
                    </div>
                </div>

                {{-- Vote Count --}}
                <p class="text-sm text-gray-600 mt-1">
                    {{ $poll->votes }} / 25 votes received
                </p>
            </div>
        @endforeach
    </div>
    
    <div x-data="{ open: @entangle('confirmDeleteModal') }" x-cloak x-show="open" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96">
        <h3 class="text-xl font-semibold text-center mb-4">Are you sure you want to delete this comment?</h3>
        
        <div class="flex justify-between">
            <button @click="open = false" class="px-4 py-2 bg-gray-300 rounded-lg">Cancel</button>
            <button wire:click="deletePoll" class="px-4 py-2 text-white rounded-lg" style="background-color:#f56565;">Yes, Delete</button>
        </div>
    </div>
</div>

    @if (session()->has('message'))
        <p class="text-green-500 mt-2">{{ session('message') }}</p>
    @endif

    @if (session()->has('error'))
        <p class="text-red-500 mt-2">{{ session('error') }}</p>
    @endif
</div>
