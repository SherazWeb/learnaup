<div class="flex lg:flex-row flex-col gap-6 p-4 md:p-6">
    <!-- Today's Tasks Sidebar -->
    <div class="h-screen bg-white rounded-2xl shadow-xl shadow-gray-200/60 md:w-[25%] md:fixed md:right-4 hidden md:block border border-gray-100">
        <div class="text-gray-800">
            <!-- Header -->
            <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <h1 class="font-bold text-xl text-gray-800">Today's Tasks</h1>
                    <span class="bg-blue-100 text-blue-600 text-xs font-semibold px-2 py-1 rounded-full">
                        {{ $tasks->count() }}
                    </span>
                </div>
                <p class="text-sm text-gray-500 mt-1">Stay organized and productive</p>
            </div>

            <!-- Tasks List -->
            <div class="py-4 px-4 max-h-[calc(100vh-120px)] overflow-y-auto custom-scrollbar">
                @forelse ($tasks as $task)
                    <x-tasks.task-card :$task />
                @empty
                    <div class="text-center py-8">
                        <div class="w-16 h-16 mx-auto mb-3 bg-gray-100 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <p class="text-gray-500 text-sm">No tasks for today</p>
                        <p class="text-gray-400 text-xs mt-1">Enjoy your day!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="p-4 md:p-6 md:w-2/3 flex flex-col gap-6">
        <!-- Tab Navigation -->
        <div x-data="{
            tab: new URLSearchParams(window.location.search).get('tab') || 'events',
            setTab(newTab) {
                this.tab = newTab;
                const url = new URL(window.location);
                url.searchParams.set('tab', newTab);
                window.history.pushState({}, '', url);
            }
        }" class="w-full">
            <!-- Tab Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Campus Events</h1>
                <p class="text-gray-600">Discover and manage upcoming events</p>
            </div>

            <!-- Tab Buttons -->
            <div class="flex justify-center space-x-2 mb-8 bg-gray-100 p-1 rounded-2xl max-w-md mx-auto">
                <button @click="setTab('events')"
                    :class="tab === 'events' 
                        ? 'bg-white text-blue-600 shadow-lg transform scale-105' 
                        : 'text-gray-600 hover:text-gray-800'"
                    class="flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span>Upcoming Events</span>
                </button>

                <button @click="setTab('organizer')"
                    :class="tab === 'organizer' 
                        ? 'bg-white text-green-600 shadow-lg transform scale-105' 
                        : 'text-gray-600 hover:text-gray-800'"
                    class="flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span>Organizer Panel</span>
                </button>
            </div>

            <!-- Upcoming Events Tab -->
            <div x-show="tab === 'events'" x-transition:enter="transition ease-out duration-300" 
                 x-transition:enter-start="opacity-0 transform translate-y-4" 
                 x-transition:enter-end="opacity-100 transform translate-y-0">
                @if($events->count() > 0)
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        @foreach ($events as $event)
                            <x-events.event-card :$event />
                        @endforeach
                    </div>
                @else
                    <!-- Empty State for Events -->
                    <div class="text-center py-12">
                        <div class="w-24 h-24 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">No upcoming events</h3>
                        <p class="text-gray-500 mb-6">Check back later for new events</p>
                    </div>
                @endif
            </div>

            <!-- Organizer Panel Tab -->
            <div x-show="tab === 'organizer'" x-transition:enter="transition ease-out duration-300" 
                 x-transition:enter-start="opacity-0 transform translate-y-4" 
                 x-transition:enter-end="opacity-100 transform translate-y-0">
                @livewire('organizer-panel')
            </div>
        </div>
    </div>
    <style>
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 2px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 2px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>
</div>
