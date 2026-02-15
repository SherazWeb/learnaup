<div class="bg-white rounded-xl shadow-lg border border-gray-200 mb-6">
    <x-quiz.timer :timeRemaining="$timeRemaining" />

    <div class="p-6">
        <h3 class="text-xl font-semibold text-gray-900 mb-6">
            {{ $questions[$currentQuestionIndex]['question_text'] }}
        </h3>

        {{-- Options --}}
        <div class="space-y-4">
            @foreach ($questions[$currentQuestionIndex]['options'] as $key => $option)
                <x-quiz.option 
                    :key="$key"
                    :option="$option"
                    :showResult="$showResult"
                    :correctOption="$questions[$currentQuestionIndex]['correct_option']"
                    :userAnswers="$userAnswers[$currentQuestionIndex] ?? null" />
            @endforeach
        </div>

        {{-- Result Feedback --}}
        <x-quiz.feedback 
            :showResult="$showResult" 
            :userAnswer="$userAnswers[$currentQuestionIndex] ?? null"
            :question="$questions[$currentQuestionIndex]" />
    </div>
</div>
