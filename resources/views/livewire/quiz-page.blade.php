<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 py-8">
    <div class="max-w-6xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">🎯 Quiz Challenge</h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Test your knowledge with our interactive quizzes. Join live sessions or practice at your own pace.
            </p>
        </div>

        <!-- Loading State -->
        @if ($loading)
            <div class="flex justify-center items-center py-12">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            </div>
        @endif

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            @php
                $stats = [
                    'total' => [
                        'label' => 'Total Quizzes',
                        'value' => count($quizzes),
                        'color' => 'blue',
                    ],
                    'live' => [
                        'label' => 'Live Now',
                        'value' => collect($quizzes)->where('status', 'live')->count(),
                        'color' => 'green',
                    ],
                    'upcoming' => [
                        'label' => 'Upcoming',
                        'value' => collect($quizzes)->where('status', 'upcoming')->count(),
                        'color' => 'yellow',
                    ],
                ];
            @endphp

            @foreach ($stats as $key => $stat)
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 text-center">
                    <div class="text-3xl font-bold text-{{ $stat['color'] }}-600 mb-2">
                        {{ $stat['value'] }}
                    </div>
                    <div class="text-gray-600 font-medium">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>

        <!-- Quiz Grid -->
        <div class="grid gap-6">
            @forelse($quizzes as $quiz)
                <div
                    class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-xl">
                    <div class="p-6">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                            <!-- Quiz Info -->
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <h2 class="text-2xl font-bold text-gray-900">{{ $quiz['title'] }}</h2>
                                    <span
                                        class="px-3 py-1 text-sm font-semibold rounded-full 
                                    {{ $quiz['status'] === 'live'
                                        ? 'bg-green-100 text-green-700'
                                        : ($quiz['status'] === 'upcoming'
                                            ? 'bg-yellow-100 text-yellow-700'
                                            : 'bg-gray-100 text-gray-600') }}">
                                        {{ ucfirst($quiz['status']) }}
                                    </span>
                                </div>

                                <p class="text-gray-600 mb-4">{{ $quiz['description'] }}</p>

                                <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                                    <span class="flex items-center gap-1">
                                        📚 {{ $quiz['category'] }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        ❓ {{ $quiz['questions_count'] }} questions
                                    </span>
                                    <span class="flex items-center gap-1">
                                        ⏱ {{ $quiz['duration_minutes'] }} minutes
                                    </span>
                                    <span class="flex items-center gap-1">
                                        👥 {{ $quiz['participants_count'] }} participants
                                    </span>
                                </div>
                            </div>

                            <!-- Timer & Action -->
                            <div class="flex flex-col items-end gap-3">
                                <div class="text-center">
                                    <div
                                        class="text-lg font-semibold 
                                    {{ $quiz['status'] === 'live'
                                        ? 'text-red-600'
                                        : ($quiz['status'] === 'upcoming'
                                            ? 'text-yellow-600'
                                            : 'text-gray-500') }}">
                                        @if ($quiz['status'] === 'upcoming')
                                            Starts in:
                                            <span x-data="{
                                                remaining: {{ $quiz['remaining_seconds'] }},
                                                updateTimer() {
                                                    if (this.remaining > 0) this.remaining--;
                                                }
                                            }" x-init="setInterval(() => updateTimer(), 1000)">
                                                <span
                                                    x-text="Math.floor(remaining / 60).toString().padStart(2, '0')"></span>:
                                                <span x-text="(remaining % 60).toString().padStart(2, '0')"></span>
                                            </span>
                                        @elseif($quiz['status'] === 'joining')
                                            Quiz starts in:
                                            <span x-data="{
                                                remaining: {{ $quiz['remaining_seconds'] }},
                                                updateTimer() {
                                                    if (this.remaining > 0) this.remaining--;
                                                }
                                            }" x-init="setInterval(() => updateTimer(), 1000)">
                                                <span
                                                    x-text="Math.floor(remaining / 60).toString().padStart(2, '0')"></span>:
                                                <span x-text="(remaining % 60).toString().padStart(2, '0')"></span>
                                            </span>
                                        @else
                                            Completed
                                        @endif
                                    </div>
                                </div>

                                <button wire:click="joinQuiz({{ $quiz['id'] }})"
                                    class="px-8 py-3 rounded-xl font-semibold transition-all transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                                    :class="{
                                        'bg-gradient-to-r from-green-500 to-green-600 text-white hover:from-green-600 hover:to-green-700 shadow-lg': {{ $quiz['status'] === 'joining' ? 'true' : 'false' }},
                                        'bg-gray-100 text-gray-400 cursor-not-allowed': {{ $quiz['status'] !== 'joining' ? 'true' : 'false' }}
                                    }"
                                    {{ $quiz['status'] !== 'joining' ? 'disabled' : '' }}>

                                    @if ($quiz['status'] === 'joining')
                                        🚀 Join Now
                                    @elseif($quiz['status'] === 'upcoming')
                                        ⏳ Starting Soon
                                    @elseif($quiz['status'] === 'live')
                                        🔥 In Progress
                                    @else
                                        ✅ Completed
                                    @endif
                                </button>

                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Empty State -->
                <div class="text-center py-16 bg-white rounded-2xl shadow-sm border border-gray-200">
                    <div class="text-6xl mb-4">📚</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No quizzes available</h3>
                    <p class="text-gray-600 max-w-md mx-auto">
                        There are no quizzes scheduled at the moment. Please check back later!
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</div>
