<div>

<div class="flex justify-between items-center p-2 rounded-lg shadow-lg mb-2">
    <input type="text" 
           wire:model.live.debounce.500ms="search" 
           class="w-full sm:w-3/4 md:w-1/2 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200"
           placeholder="Search for posts...">
</div>

<!--<div class="pb-16 md:pb-0"></div>-->
    <x-recent-queries :recent-queries="$recentQueries" />

    {{-- wrapper --}}
    <div class="flex md:gap-12 px-4">

        {{-- for posts --}}
        <div class="md:w-2/3 w-full flex flex-col">
            {{-- Tasks Section for Mobile Screens --}}
            <!---->

            {{-- Posts --}}
            @foreach ($posts as $post)
                <livewire:post-card :post="$post" :key="$post->id" />
            @endforeach

            {{-- Load More Button --}}
            @if (count($posts) >= $perPage)
                <div class="flex justify-center mt-4">
                    <button wire:click="loadMore" wire:loading.attr="disabled"
                        class="bg-blue-500 text-white hover:bg-blue-600 px-4 py-2 rounded-md font-semibold relative">
                        Load More
                        <span wire:loading wire:target="loadMore"
                            class="absolute inset-0 flex items-center justify-center bg-blue-500/80 rounded-md">
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                </path>
                            </svg>
                        </span>
                    </button>
                </div>
            @endif

        </div>

        {{-- for activity/tasks on larger screens --}}
        <div
            class="h-screen bg-white rounded-lg shadow-lg shadow-gray-300 md:w-[40%] md:top-20 md:right-0 md:sticky hidden md:block">
            <div class="text-gray-800">
                <h1 class="font-semibold text-center md:text-xl mt-3">Today's Tasks</h1>

                {{-- Tasks --}}
                <div class="py-4">
                    @foreach ($tasks as $task)
                        <div class="flex justify-around border border-gray-100 hover:bg-gray-100" :key="{{ $task->id }}">
                            <div
                                class="flex flex-col justify-center space-y-1 w-full px-5 py-3 transition duration-150 ease-in-out">
                                <h3 class="text-base font-bold text-gray-800">{{ $task->name }}</h3>
                                <span class="text-sm text-gray-500">Time Due: {{ $task->date_due }}</span>
                            </div>
                            {{-- Task buttons --}}
                            <div class="flex space-x-2">
                                <button class="text-green-500 hover:text-green-700"
                                    wire:click="completeTask('{{ $task->id }}')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </button>
                                <button class="text-red-500 hover:text-red-700"
                                    wire:click="cancelTask('{{ $task->id }}')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Function to toggle the visibility of tasks on mobile
    function toggleTasks() {
        const tasksSection = document.getElementById('mobileTasks');
        const toggleButton = document.querySelector('button[onclick="toggleTasks()"]');
        const toggleIcon = document.getElementById('toggleIcon');
        const toggleButtonText = document.getElementById('toggleButtonText');

        if (tasksSection.classList.contains('hidden')) {
            tasksSection.classList.remove('hidden');
            toggleIcon.style.transform = 'rotate(180deg)';
            toggleButtonText.textContent = 'Hide Tasks';
        } else {
            tasksSection.classList.add('hidden');
            toggleIcon.style.transform = 'rotate(0deg)';
            toggleButtonText.textContent = 'Show Tasks';
        }
    }
</script>
