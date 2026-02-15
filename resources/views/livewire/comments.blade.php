<div class="mt-8 bg-white p-3 rounded-lg shadow-md">
    <h2 class="font-semibold text-xl text-slate-800 mb-4">Comments</h2>

    {{-- Display existing comments --}}
    @foreach($comments as $comment)
        <div class="mb-4 border-b pb-4">
            <div class="flex items-center gap-x-3">
                <img src="{{ $comment->user->profile_photo_url }}" alt="User Avatar" class="h-10 w-10 rounded-full object-cover">
                <div>
                    <p class="font-semibold">{{ $comment->user->name }}</p>
                    <p class="text-sm text-gray-600">{{ $comment->created_at->diffForHumans() }}</p>
                </div>
            </div>
            <p class="text-lg text-gray-700 mt-2">{{ $comment->body }}</p>

            {{-- Delete Button --}}
            @if(auth()->id() == $comment->user_id) <!-- Check if the logged-in user is the comment owner -->
                <button wire:click="confirmDelete({{ $comment->id }})" 
                        class="mt-2 text-red-500 hover:text-red-700 text-sm">
                    Delete
                </button>
            @endif
        </div>
    @endforeach

    {{-- Comment Form --}}
    <form wire:submit.prevent="submitComment" class="mt-6">
        <textarea wire:model="body" rows="4" maxlength="200" class="w-full p-4 border border-gray-300 rounded-lg overflow-hidden" placeholder="Write a comment..."></textarea>

        @error('body') 
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror

        <button type="submit" class="mt-4 px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
            Post Comment
        </button>
    </form>
    
    {{-- Confirmation Modal --}}
<div x-data="{ open: @entangle('confirmDeleteModal') }" x-show="open" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96">
        <h3 class="text-xl font-semibold text-center mb-4">Are you sure you want to delete this comment?</h3>
        
        <div class="flex justify-between">
            <button @click="open = false" class="px-4 py-2 bg-gray-300 rounded-lg">Cancel</button>
            <button wire:click="deleteComment" class="px-4 py-2 text-white rounded-lg" style="background-color:#f56565;">Yes, Delete</button>
        </div>
    </div>
</div>
</div>

