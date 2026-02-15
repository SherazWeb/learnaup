<div class="border-b border-gray-200 px-6 py-4">
    <div class="flex items-center justify-between">
        <span class="text-sm font-medium text-gray-700">Time remaining:</span>
        <div class="flex items-center space-x-2">
            <div class="w-8 h-8 rounded-full border-2
                @if ($timeRemaining > 10) border-green-500
                @elseif($timeRemaining > 5) border-yellow-500
                @else border-red-500 @endif
                flex items-center justify-center">
                <span class="text-sm font-bold
                    @if ($timeRemaining > 10) text-green-600
                    @elseif($timeRemaining > 5) text-yellow-600
                    @else text-red-600 @endif">
                    {{ $timeRemaining }}
                </span>
            </div>
            <span class="text-sm text-gray-500">seconds</span>
        </div>
    </div>
</div>
