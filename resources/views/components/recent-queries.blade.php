@props(['recentQueries'])

{{-- Recent Queries (Slim Compact Preview) --}}
@if ($recentQueries->count() > 0)
    <div class="bg-blue-50 border border-blue-200 rounded-md p-2 mb-2 mx-4 shadow-sm">
        <div class="flex justify-between items-center mb-1">
            <h3 class="text-xs font-bold text-blue-800">Recent Queries</h3>
            <a href="{{ route('queries.index') }}" 
               class="text-blue-600 hover:underline text-xs">
               View All
            </a>
        </div>

        <ul class="space-y-1">
            @foreach ($recentQueries as $query)
                <li class="flex justify-between items-center">
                    <a href="{{ route('query.answer', $query->id) }}" 
                       class="text-xs text-gray-700 hover:text-blue-700 truncate w-3/4">
                        {{ Str::limit($query->title, 35) }}
                    </a>
                    <span class="text-[10px] px-1.5 py-0.5 rounded-full font-medium
                        {{ $query->answers_count > 0 
                            ? 'bg-blue-100 text-blue-800' 
                            : 'bg-amber-100 text-amber-800' }}">
                        {{ $query->answers_count }}
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
@endif
