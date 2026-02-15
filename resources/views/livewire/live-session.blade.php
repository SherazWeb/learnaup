<div class="space-y-12">
    {{-- Page Heading --}}
    <div class="text-center">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800">Live Learning Sessions</h1>
        <p class="mt-2 text-gray-500">Join our live and upcoming expert-led sessions</p>
    </div>

    {{-- Section 1: Currently Live Session --}}
    @if($activeSession)
        <div class="bg-white rounded-2xl shadow-md p-6 md:p-8 border border-gray-100">
            <div class="flex items-center gap-2 mb-4">
                <span class="h-3 w-3 rounded-full bg-red-600 animate-pulse"></span>
                <h2 class="text-2xl font-bold text-red-600">LIVE NOW</h2>
            </div>
            <h3 class="text-xl font-semibold text-gray-800">{{ $activeSession->title }}</h3>
            <p class="text-gray-600 mt-1">Hosted by <span class="font-medium">{{ $activeSession->expert->name }}</span></p>

            <!-- The YouTube Player -->
            <div class="mt-6 rounded-xl overflow-hidden aspect-video">
                <iframe 
                    src="https://www.youtube.com/embed/{{ $activeSession->youtube_video_id }}?autoplay=1" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen
                    class="w-full h-[500px]">
                </iframe>
            </div>

            <p class="mt-4 text-gray-700">{{ $activeSession->description }}</p>
        </div>
    @else
        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-8 text-center shadow-sm">
            <h2 class="text-xl font-semibold text-gray-700">No Live Session Right Now</h2>
            <p class="mt-2 text-gray-600">Check the schedule below for upcoming sessions!</p>
        </div>
    @endif

    {{-- Section 2: Upcoming Sessions --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Upcoming Sessions</h2>
        @if($upcomingSessions->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($upcomingSessions as $session)
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                        <h3 class="font-semibold text-lg text-gray-800">{{ $session->title }}</h3>
                        <p class="text-gray-500 text-sm mt-1">
                            {{ $session->scheduled_for->format('l, F j, Y \\a\\t g:i A') }}
                        </p>
                        <p class="text-sm mt-2 text-gray-600">Hosted by: <span class="font-medium">{{ $session->expert->name }}</span></p>
                        <p class="text-sm mt-3 text-gray-700 line-clamp-2">{{ $session->description }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">No upcoming sessions are scheduled. Check back later!</p>
        @endif
    </div>

    {{-- Section 3: Past Sessions --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Watch Past Sessions</h2>
        @if($pastSessions->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($pastSessions as $session)
                    <a href="https://www.youtube.com/watch?v={{ $session->youtube_video_id }}" target="_blank" 
                       class="block bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow overflow-hidden">
                        <img src="https://img.youtube.com/vi/{{ $session->youtube_video_id }}/mqdefault.jpg" 
                             alt="{{ $session->title }}" 
                             class="w-full rounded-t-2xl">
                        <div class="p-4">
                            <h3 class="font-semibold text-sm text-gray-800 line-clamp-2">{{ $session->title }}</h3>
                            <p class="text-xs text-gray-500 mt-1">{{ $session->scheduled_for->format('M j, Y') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">No past sessions yet.</p>
        @endif
    </div>
</div>
