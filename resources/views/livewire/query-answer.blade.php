<div class="container mx-auto px-4 py-6 bg-white rounded-lg shadow-md" x-data="{ deleteComment : false }">
    <!-- Display the question's title and body -->
    <div class="bg-gray-100 shadow rounded-lg p-6 mb-6">
        <h3 class="text-2xl font-bold mb-4">{{ $query->title }}</h3>
        <p class="text-gray-700 mb-4">{{ $query->body }}</p>
        <small class="text-gray-500">Posted by {{ $query->user->name }} - {{ $query->created_at->diffForHumans() }}</small>
    </div>

    <!-- Answer Section -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h4 class="text-xl font-semibold mb-4">Your Answer</h4>
        <form wire:submit.prevent="submitAnswer">
            <textarea wire:model="body" class="w-full p-4 border rounded-lg shadow-sm" placeholder="Type your answer here..." rows="6" maxlength="1500"></textarea>
            @error('body') <p class="text-red-500 text-sm mt-2">{{ $message }}</p> @enderror

            <button type="submit" class="mt-4 bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition">
                Submit Answer
            </button>
        </form>
    </div>

    <!-- Display success message after submitting -->
    @if (session()->has('message'))
        <div class="mt-4 text-green-500">
            {{ session('message') }}
        </div>
    @endif

    <!-- Display All Answers -->
    @if($query->answers->count() > 0)
        <div class="bg-gray-100 shadow rounded-lg p-6">
            <h4 class="text-xl font-semibold mb-4">All Answers</h4>

            <!-- Loop through all the answers and display them -->
            @foreach ($query->answers as $answer)
                <div class="border-b pb-4 mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <small class="text-gray-500">{{ $answer->user->name }} - {{ $answer->created_at->diffForHumans() }}</small>
                        
                        <!-- Delete Button (only visible to the answer owner) -->
                        @if($answer->user_id === auth()->id())
                            <button 
                                wire:click="deleteAnswer({{ $answer->id }})" 
                                onclick="return confirm('Are you sure you want to delete this answer?')" 
                                class="text-red-500 hover:text-red-700"
                            >
                                Delete
                            </button>
                        @endif
                    </div>
                    <p class="text-gray-700">{{ $answer->body }}</p>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-gray-100 shadow rounded-lg p-6">
            <p class="text-gray-500">No answers yet. Be the first to answer this question!</p>
        </div>
    @endif
</div>