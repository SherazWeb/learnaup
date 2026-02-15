<div class="bg-white rounded-xl shadow-lg border border-gray-200 p-8 text-center">
    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
        <svg class="w-10 h-10 text-green-600" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                clip-rule="evenodd" />
        </svg>
    </div>

    <h2 class="text-2xl font-bold text-gray-900 mb-4">Quiz Completed!</h2>
    <p class="text-lg text-gray-600 mb-2">Your final score:
        <span class="font-bold text-indigo-600">{{ $score }}</span> points
    </p>
    <p class="text-gray-500 mb-6">out of {{ $totalQuestions * 10 }} possible points</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-gray-50 rounded-lg p-4">
            <div class="text-2xl font-bold text-indigo-600">{{ $totalQuestions }}</div>
            <div class="text-gray-600">Total Questions</div>
        </div>
        <div class="bg-gray-50 rounded-lg p-4">
            <div class="text-2xl font-bold text-green-600">
                {{ count(array_filter($userAnswers, fn($answer) => $answer['is_correct'])) }}
            </div>
            <div class="text-gray-600">Correct Answers</div>
        </div>
    </div>

    <button onclick="window.location.href='/quiz'"
        class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
        Take Another Quiz
    </button>
</div>
