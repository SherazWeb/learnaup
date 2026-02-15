<div class="bg-gray-100 shadow rounded-lg p-6 mb-6">
    <h3 class="text-xl font-semibold mb-4">Post Your Query</h3>
    <form wire:submit.prevent="postQuery">
        <!-- Title -->
        <input type="text" wire:model="title" 
            class="w-full p-4 mb-4 border rounded-lg" 
            placeholder="Query Title" maxlength="70">
        @error('title') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror

        <!-- Body -->
        <textarea wire:model="body" 
            class="w-full p-4 mb-4 border rounded-lg" 
            placeholder="Describe your query..." maxlength="1000"></textarea>
        @error('body') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror

        <!-- Category -->
        <select wire:model="category_id" class="w-full p-4 mb-4 border rounded-lg">
            <option value="">-- Select Category --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror

        <!-- Submit -->
        <button type="submit" class="mt-4 bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition"
            wire:loading.attr="disabled" wire:target="postQuery">
            Post Query
        </button>

        <!-- Loader -->
        <div wire:loading wire:target="postQuery" class="mt-2 text-center">
            <span class="spinner-border animate-spin border-4 border-blue-500 border-t-transparent w-8 h-8 rounded-full"></span>
            <span>Posting...</span>
        </div>
    </form>
</div>
