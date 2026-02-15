@props(['showResult', 'userAnswer', 'question'])

@if ($showResult && $userAnswer)
    <div class="mt-6 p-4 rounded-lg
        @if ($userAnswer['is_correct']) bg-green-50 border border-green-200
        @else bg-red-50 border border-red-200 @endif">
        <div class="flex items-center">
            @if ($userAnswer['is_correct'])
                <svg class="w-6 h-6 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
            @else
                <svg class="w-6 h-6 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                        clip-rule="evenodd" />
                </svg>
            @endif
            <div>
                <p class="font-semibold {{ $userAnswer['is_correct'] ? 'text-green-800' : 'text-red-800' }}">
                    @if ($userAnswer['is_correct'])
                        Correct! +{{ $userAnswer['score'] }} points
                        ({{ $question['marks'] }} base +
                        {{ $userAnswer['score'] - $question['marks'] }} speed bonus)
                    @else
                        Incorrect. You selected:
                        <span class="font-bold">
                            {{ strtoupper($userAnswer['selected']) }}.
                            {{ $question['options'][$userAnswer['selected']] }}
                        </span>
                    @endif
                </p>
            </div>
        </div>
    </div>
@endif
