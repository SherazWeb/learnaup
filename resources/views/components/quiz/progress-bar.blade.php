<div class="mb-8">
    <div class="flex justify-between items-center mb-2">
        <span class="text-sm font-medium text-gray-700">
            Question {{ $currentQuestionIndex + 1 }} of {{ $totalQuestions }}
        </span>
        <span class="text-sm font-medium text-gray-700">
            Score: {{ $score }}
        </span>
    </div>
    <div class="w-full bg-gray-200 rounded-full h-3">
        <div class="bg-indigo-600 h-3 rounded-full transition-all duration-300"
            style="width: {{ (($currentQuestionIndex + 1) / $totalQuestions) * 100 }}%">
        </div>
    </div>
</div>
