<li class="bg-white rounded-lg shadow-lg hover:cursor-pointer hover:shadow-lg border border-gray-200 p-5 mb-4 hover:shadow-md transition"
    wire:key="query-{{ $query->id }}-{{ $query->updated_at->timestamp }}">

    <!-- Title + Category -->
    <div class="flex justify-between items-start mb-2">
        <h3 class="font-semibold text-lg text-blue-700 hover:underline">
            <a href="{{ route('query.answer', $query->id) }}">{{ $query->title }}</a>
        </h3>
        <span class="bg-blue-50 text-blue-700 text-xs px-2 py-0.5 rounded-full">
            {{ $query->category->name ?? 'Uncategorized' }}
        </span>
    </div>

    <!-- Body Preview -->
    <p class="text-gray-700 text-sm leading-relaxed mb-2 line-clamp-3">
        {{ $query->body }}
    </p>

    <!-- Meta + Answers Count -->
    <div class="text-xs text-gray-500 flex items-center gap-3">
        <span>Posted by <span class="font-medium">{{ $query->user->name ?? 'Not Found' }}</span></span>
        <span>· {{ $query->created_at->diffForHumans() }}</span>

        @if ($query->answers->count() > 0)
            <span class="ml-auto bg-green-100 text-green-700 px-2 py-0.5 rounded-full">
                {{ $query->answers->count() }} answer(s)
            </span>
        @else
            <span class="ml-auto bg-red-100 text-red-700 px-2 py-0.5 rounded-full">
                No answers yet
            </span>
        @endif
    </div>

    <!-- Recent Answers -->
    @if ($query->answers->count() > 0)
        <div class="mt-4 space-y-2">
            @foreach ($query->answers->take(2) as $answer)
                <div class="bg-gray-50 border border-gray-100 rounded-md p-3">
                    <p class="text-gray-700 text-sm">{{ $answer->body }}</p>
                    <small class="text-gray-500">— {{ $answer->user->name ?? 'Not Found' }},
                        {{ $answer->created_at->diffForHumans() }}</small>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Actions -->
    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ route('query.answer', $query->id) }}"
            class="px-3 py-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="w-5 h-5 fill-blue-600">
                <path
                    d="M576 304C576 436.5 461.4 544 320 544C282.9 544 247.7 536.6 215.9 523.3L97.5 574.1C88.1 578.1 77.3 575.8 70.4 568.3C63.5 560.8 62 549.8 66.8 540.8L115.6 448.6C83.2 408.3 64 358.3 64 304C64 171.5 178.6 64 320 64C461.4 64 576 171.5 576 304z" />
            </svg>
        </a>
        {{-- <a href="{{ route('query.answer', $query->id) }}"
            class="text-sm bg-gray-500 text-white px-3 py-1.5 rounded-md hover:bg-gray-600 transition">
            View Answers
        </a> --}}

        @if ($query->user_id === auth()->id())
            <button type="button" wire:click="confirmDelete({{ $query->id }})"
                class="text-sm bg-red-500 text-white px-3 py-1.5 rounded-md hover:bg-red-600 transition"
                wire:loading.attr="disabled" wire:target="deleteQuery">
                Delete
            </button>
        @endif
    </div>

    <!-- Delete Modal -->
    @if ($confirmingDelete === $query->id)
        @include('queries.partials.delete-modal', ['queryId' => $query->id])
    @endif
</li>
