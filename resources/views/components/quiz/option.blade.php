@props(['key', 'option', 'showResult', 'correctOption', 'userAnswers'])

<button @click="!$wire.showResult && $wire.submitAnswer('{{ $key }}')"
    :disabled="$wire.showResult"
    class="w-full text-left p-4 rounded-lg border-2 transition-all duration-200
        @if ($showResult && $key === $correctOption) border-green-500 bg-green-50 text-green-800
        @elseif($showResult && isset($userAnswers['selected']) && $userAnswers['selected'] === $key && !$userAnswers['is_correct'])
            border-red-500 bg-red-50 text-red-800
        @elseif($showResult)
            border-gray-200 bg-gray-50 text-gray-600
        @else
            border-gray-200 hover:border-indigo-300 hover:bg-indigo-50 text-gray-700 @endif
        @if ($showResult) cursor-default @else cursor-pointer @endif
        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">

    <div class="flex items-center">
        <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center mr-4 font-semibold
            @if ($showResult && $key === $correctOption) border-green-500 bg-green-500 text-white
            @elseif($showResult && isset($userAnswers['selected']) && $userAnswers['selected'] === $key && !$userAnswers['is_correct'])
                border-red-500 bg-red-500 text-white
            @elseif($showResult)
                border-gray-300 bg-gray-300 text-gray-600
            @else
                border-gray-300 bg-white text-gray-700 @endif">
            {{ strtoupper($key) }}
        </div>
        <span class="text-lg">{{ $option }}</span>

        {{-- Show user's selection marker --}}
        @if (!$showResult && isset($userAnswers['selected']) && $userAnswers['selected'] === $key)
            <span class="ml-auto text-sm text-indigo-600 font-medium">Your choice</span>
        @endif
    </div>
</button>
