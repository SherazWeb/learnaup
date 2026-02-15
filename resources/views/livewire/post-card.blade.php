<article class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow mb-6 overflow-hidden">

    {{-- Author Controls --}}
    @auth
        @if(auth()->id() === $post->user_id)
            <div class="flex justify-end gap-2 px-4 pt-4">
                
                {{-- Edit Button --}}
                <a href="{{ route('edit-post', ['post' => $post]) }}"
                   class="text-xs px-3 py-1 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition">
                    Edit
                </a>

                {{-- Delete Button --}}
                <button 
                    wire:click="deletePost"
                    onclick="confirm('Are you sure you want to delete this post?') || event.stopImmediatePropagation()"
                    class="text-xs px-3 py-1 bg-red-500 text-white rounded-full hover:bg-red-600 transition">
                    Delete
                </button>

            </div>
        @endif
    @endauth


    {{-- Header --}}
    <div class="flex items-center justify-between px-4 pt-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('techProfile.show', $post->author->techProfile->id) }}">
                <img
                    src="{{ $post->author->profile_photo_url }}"
                    alt="{{ $post->author->name }}"
                    class="w-10 h-10 rounded-full ring-2 ring-blue-100 hover:ring-blue-300 transition"
                >
            </a>

            <div class="leading-tight">
                <p class="font-semibold text-gray-900 text-sm">
                    {{ $post->author->name }}
                </p>
                <p class="text-xs text-gray-500">
                    {{ optional($post->published_at)->diffForHumans() ?? 'Unpublished' }}
                </p>
            </div>
        </div>

        <a
            href="/categories/{{ $post->category->slug }}"
            class="text-xs font-semibold px-3 py-1 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100 transition"
        >
            {{ $post->category->name }}
        </a>
    </div>


    {{-- Content --}}
    <div class="px-4 pt-3 pb-4">

        {{-- Title --}}
        <h2 class="text-base font-bold text-gray-900 mb-2 leading-snug">
            {{ $post->title }}
        </h2>

        {{-- Media --}}
        @if ($post->media)
            <div class="rounded-xl overflow-hidden mb-3">
                <img
                    src="{{ asset('uploads/' . $post->media) }}"
                    alt="Post image"
                    class="w-full h-56 object-cover hover:scale-105 transition-transform duration-300"
                >
            </div>
        @endif


        {{-- Excerpt Logic --}}
        @php
            $plainTextContent = strip_tags($post->content);
            $contentLength = strlen($plainTextContent);
            $isLongContent = $contentLength > 2000;
        @endphp

        <div class="text-sm text-gray-700 leading-relaxed">

            @if ($isLongContent)

                <div>
                    {{ \Illuminate\Support\Str::limit($plainTextContent, 200) }}
                </div>

                <div class="mt-3">
                    <a 
                        href="{{ route('posts.show', $post) }}" 
                        class="inline-block px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold rounded-xl transition"
                    >
                        View Full Post
                    </a>
                </div>

            @else

                <div x-data="{ expanded: false }">
                    <div
                        x-html="expanded
                            ? @js($post->content)
                            : @js(\Illuminate\Support\Str::limit(strip_tags($post->content), 350))"
                    ></div>

                    @if (strlen(strip_tags($post->content)) > 350)
                        <button
                            @click="expanded = !expanded"
                            class="mt-1 text-blue-500 text-xs font-semibold hover:underline"
                        >
                            <span x-show="!expanded">Show more</span>
                            <span x-show="expanded">Show less</span>
                        </button>
                    @endif
                </div>

            @endif
        </div>
    </div>


    {{-- Comments --}}
    <div x-data="{ open: false }" class="border-t">
        <button
            @click="open = !open"
            class="w-full flex items-center justify-between px-4 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition"
        >
            <span>💬 Comments ({{ $post->comments->count() }})</span>

            <svg
                class="w-4 h-4 transform transition-transform"
                :class="open ? 'rotate-180' : ''"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <div x-show="open" x-transition class="px-4 pb-4">

            @auth
                <form wire:submit.prevent="addComment" class="flex gap-2 mb-4">
                    <input
                        type="text"
                        wire:model.defer="commentText"
                        placeholder="Write a comment..."
                        class="flex-1 px-3 py-2 text-sm border rounded-xl focus:ring focus:ring-blue-100"
                    >

                    <button
                        type="submit"
                        class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold rounded-xl"
                    >
                        Post
                    </button>
                </form>
            @endauth

            <div class="space-y-3 max-h-64 overflow-y-auto pr-2">
                @forelse ($post->comments as $comment)
                    <div class="flex items-start gap-2">
                        <img
                            src="{{ $comment->user->profile_photo_url }}"
                            class="w-8 h-8 rounded-full flex-shrink-0"
                        >

                        <div class="bg-gray-100 rounded-xl px-3 py-2 w-full">
                            <p class="text-xs font-semibold text-gray-800">
                                {{ $comment->user->name }}
                            </p>
                            <p class="text-sm text-gray-700">
                                {{ $comment->body }}
                            </p>
                            <p class="text-[11px] text-gray-500 mt-1">
                                {{ $comment->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No comments yet.</p>
                @endforelse
            </div>
        </div>
    </div>

</article>
