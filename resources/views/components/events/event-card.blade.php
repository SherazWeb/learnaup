@props(['event' => null])

<div class="group bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 hover:border-blue-200 transform hover:-translate-y-1 cursor-pointer">
    <!-- Event Image -->
    <div class="relative w-full h-48 overflow-hidden">
        <img src="{{ asset('uploads/' . $event->image) }}" alt="{{ $event->title }}" 
             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
        
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-60"></div>
        
        <!-- Status Badge -->
        <div class="absolute top-4 right-4">
            <span class="px-3 py-1 rounded-full text-xs font-semibold backdrop-blur-sm 
                {{ $event->status == 'completed' ? 'bg-green-500/90 text-white' : 
                   ($event->status == 'cancelled' ? 'bg-red-500/90 text-white' : 
                   ($event->status == 'upcoming' ? 'bg-blue-500/90 text-white' : 'bg-orange-500/90 text-white')) }}">
                {{ ucfirst($event->status) }}
            </span>
        </div>

        <!-- Date Badge -->
        <div class="absolute bottom-4 left-4 bg-white/90 backdrop-blur-sm rounded-lg p-2 text-center min-w-16">
            <div class="text-xs font-bold text-gray-800 uppercase">
                {{ \Carbon\Carbon::parse($event->date)->format('M') }}
            </div>
            <div class="text-lg font-bold text-gray-900">
                {{ \Carbon\Carbon::parse($event->date)->format('d') }}
            </div>
        </div>
    </div>

    <!-- Event Content -->
    <div class="p-6">
        <!-- Title -->
        <h2 class="font-bold text-xl text-gray-800 mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors">
            {{ $event->title }}
        </h2>

        <!-- Location -->
        <div class="flex items-center space-x-2 text-gray-600 mb-3">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <span class="text-sm truncate">{{ $event->location }}</span>
        </div>

        <!-- Date & Time -->
        <div class="grid grid-cols-2 gap-3 mb-4">
            <div class="flex items-center space-x-2 text-gray-600">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span class="text-sm">{{ \Carbon\Carbon::parse($event->date)->format('M j, Y') }}</span>
            </div>
            <div class="flex items-center space-x-2 text-gray-600">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-sm">{{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}</span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
            @if ($event->link)
            <a href="{{ $event->link }}" target="_blank"
                class="flex items-center space-x-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 text-sm font-semibold group/link">
                <span>View Details</span>
                <svg class="w-4 h-4 transform group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
            </a>
            @else
            <span class="text-sm text-gray-500">Details coming soon</span>
            @endif

            <!-- Share Button -->
            <button class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                </svg>
            </button>
        </div>
    </div>
    <style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
</div>
