@props(['task' => null])

<div class="flex justify-around bg-white shadow-md border border-gray-200 hover:bg-gray-100" :key="{{ $task->id }}">
    <div class="flex flex-col justify-center space-y-1 w-full px-5 py-3 transition duration-150 ease-in-out">
        <h3 class="text-base font-bold text-gray-800">{{ $task->name }}</h3>
        <span class="text-sm text-gray-500">Due: {{ $task->time_due }}</span>
    </div>
    {{-- task buttons --}}
    <div class="flex space-x-2">
        {{-- Complete Task Button --}}
        <button class="text-green-500 hover:text-green-700" wire:click="completeTask({{ $task->id }})">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </button>
        {{-- Loader for complete task button --}}
        <div wire:loading wire:target="completeTask({{ $task->id }})">
            <svg class="w-5 h-5 text-green-500 animate-spin" fill="none" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                </circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg>
        </div>

        {{-- Cancel Task Button --}}
        <button class="text-red-500 hover:text-red-700" wire:click="cancelTask({{ $task->id }})">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        {{-- Loader for cancel task button --}}
        <div wire:loading wire:target="cancelTask({{ $task->id }})">
            <svg class="w-5 h-5 text-red-500 animate-spin" fill="none" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                </circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg>
        </div>
    </div>
</div>
