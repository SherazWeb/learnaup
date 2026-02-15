<div class="p-6 max-w-screen-xl mx-auto bg-gradient-to-r from-gray-50 to-gray-100" x-data="{ showModal: false }">
    {{-- Check if the current user is the author --}}
    @if(auth()->user()->id === $post->user_id)
        <div class="mb-6 flex justify-end">
            {{-- Edit Button --}}
            <a href="{{ route('edit-post', ['post' => $post]) }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-500 text-white font-semibold rounded-lg shadow-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                Edit Post
            </a>
            
            {{-- Delete Button --}}
            <button 
                @click="showModal = true"
                class="inline-flex items-center px-4 py-2 ml-4 text-white font-semibold rounded-lg shadow-md hover:bg-[#E53E3E] focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-opacity-50" style="background: #F56565">
                Delete Post
            </button>
        </div>
    @endif

    {{-- Post Image --}}
    <div class="mb-6 overflow-hidden rounded-lg shadow-lg">
        <img src="{{ asset('uploads/' . $post->thumbnail) }}" alt="Post Thumbnail" class="w-full h-72 object-cover transition-transform duration-500 ease-in-out hover:scale-105">
    </div>

    {{-- Post Content --}}
    <div class="mb-8 bg-white rounded-lg shadow-md">
        {{-- Category & Date Section --}}
        <div class="flex justify-between text-slate-700 mb-2">
            <div class="text-sm px-4 py-4">
                <span class="font-bold text-white bg-blue-500 px-3 py-1 rounded-full">{{ $post->category->name }}</span>
                <span class="mx-2">•</span>
                <span class="text-gray-500">{{ $post->published_at->format('F j, Y') }}</span>
            </div>
        </div>

        {{-- Post Title --}}
        <h1 class="font-semibold text-2xl md:text-5xl text-slate-800 mb-2 px-4 py-2">
            {{ $post->title }}
        </h1>

        {{-- Post Content --}}
        <div class="text-lg leading-relaxed text-slate-700 mb-8 px-4 py-2">
            {!! $post->contents !!}
        </div>
    </div>

    {{-- Author Details --}}
    <div class="flex items-center gap-x-4 text-slate-700 bg-white p-6 rounded-lg shadow-md">
        {{-- Author Image --}}
        <div>
            <a href="{{ route('techProfile.show', ['techProfile' => $post->author->techProfile->id]) }}">
            <img src="{{ $post->author->profile_photo_url }}" alt="{{ $post->author->name }}'s profile photo" class="w-10 h-10 rounded-full mr-2">
        </a>
        </div>
        <div>
            <p class="text-sm text-gray-600">
                <p class="text-gray-900 leading-none">{{ $post->author->name }}</p>
                {{ auth()->user()->techProfile ? ucwords(str_replace('_', ' ', auth()->user()->techProfile->field_of_interest)) : 'No tech profile available' }}
            </p>
        </div>
    </div>
    
    <div class="mt-4">
    <a href="https://api.whatsapp.com/send?text={{ urlencode($post->title . ' ' . request()->fullUrl()) }}"
       target="_blank"
       class="inline-flex items-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">
       <svg class="w-5 h-5 mr-2 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
       Share
       </a>
       </div>

    {{-- Comments Section --}}
    <div class="mt-8">
        @livewire('comments', ['post' => $post]) 
    </div>

    {{-- Confirmation Modal --}}
    <div x-show="showModal" x-cloak x-transition @click.away="showModal = false" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white p-6 rounded-lg shadow-lg max-w-sm w-full">
            <h3 class="text-xl font-semibold mb-4">Are you sure you want to delete this post?</h3>
            <div class="flex justify-end space-x-4">
                <button @click="showModal = false" class="px-4 py-2 bg-gray-500 text-white rounded-lg">Cancel</button>
                <button 
                    wire:click="deletePost({{ $post->id }})"
                    class="px-4 py-2 bg-red-600 text-white rounded-lg">
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>
