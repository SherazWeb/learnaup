<div class="m-6 space-y-6">
    <!-- Header Section -->
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Task Progress Overview</h2>
        <p class="text-gray-600">Track your productivity and task completion trends</p>
    </div>

    <!-- Main Stats Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
        <!-- Completed Tasks -->
        <div class="bg-white rounded-xl shadow-lg border border-green-100 p-6 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Completed</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $completedTasks }} / {{ $totalTasks }}</h3>
                    <p class="text-xs text-green-600 mt-1">
                        {{ $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0 }}% success rate
                    </p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Pending Tasks -->
        <div class="bg-white rounded-xl shadow-lg border border-blue-100 p-6 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Pending</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $pendingTasks }}</h3>
                    <p class="text-xs text-blue-600 mt-1">
                        {{ $totalTasks > 0 ? round(($pendingTasks / $totalTasks) * 100) : 0 }}% awaiting completion
                    </p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Overdue Tasks -->
        <div class="bg-white rounded-xl shadow-lg border border-red-100 p-6 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Overdue</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $overdueTasks }}</h3>
                    <p class="text-xs text-red-600 mt-1">
                        {{ $totalTasks > 0 ? round(($overdueTasks / $totalTasks) * 100) : 0 }}% need attention
                    </p>
                </div>
                <div class="p-3 bg-red-100 rounded-full">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Cancelled Tasks -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Cancelled</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $cancelledTasks }}</h3>
                    <p class="text-xs text-gray-600 mt-1">
                        {{ $totalTasks > 0 ? round(($cancelledTasks / $totalTasks) * 100) : 0 }}% discontinued
                    </p>
                </div>
                <div class="p-3 bg-gray-100 rounded-full">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Visualization Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Main Progress Card -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Overall Progress</h3>
                <span class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-sm font-medium">
                    {{ round($progress) }}% Complete
                </span>
            </div>
            
            <!-- Animated Progress Bar -->
            <div class="mb-4">
                <div class="w-full bg-gray-200 rounded-full h-6 overflow-hidden">
                    <div 
                        class="bg-gradient-to-r from-green-500 to-green-600 h-6 rounded-full relative transition-all duration-1000 ease-out"
                        style="width: {{ $progress }}%"
                    >
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent to-white opacity-30 animate-pulse"></div>
                    </div>
                </div>
            </div>

            <!-- Progress Stats -->
            <div class="grid grid-cols-3 gap-4 text-center">
                <div>
                    <p class="text-2xl font-bold text-gray-800">{{ $completedTasks }}</p>
                    <p class="text-xs text-gray-600">Done</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-800">{{ $pendingTasks + $overdueTasks }}</p>
                    <p class="text-xs text-gray-600">Remaining</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalTasks }}</p>
                    <p class="text-xs text-gray-600">Total</p>
                </div>
            </div>
        </div>

        <!-- Task Distribution Chart -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Task Distribution</h3>
            <div class="space-y-4">
                @php
                    $statuses = [
                        'completed' => ['count' => $completedTasks, 'color' => 'bg-green-500', 'text' => 'Completed'],
                        'pending' => ['count' => $pendingTasks, 'color' => 'bg-blue-500', 'text' => 'Pending'],
                        'overdue' => ['count' => $overdueTasks, 'color' => 'bg-red-500', 'text' => 'Overdue'],
                        'cancelled' => ['count' => $cancelledTasks, 'color' => 'bg-gray-500', 'text' => 'Cancelled']
                    ];
                @endphp

                @foreach($statuses as $status => $data)
                    @if($data['count'] > 0)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 {{ $data['color'] }} rounded-full"></div>
                            <span class="text-sm font-medium text-gray-700">{{ $data['text'] }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-sm font-bold text-gray-800">{{ $data['count'] }}</span>
                            <span class="text-xs text-gray-500">
                                ({{ $totalTasks > 0 ? round(($data['count'] / $totalTasks) * 100) : 0 }}%)
                            </span>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- Insights & Recommendations -->
    @if($totalTasks > 0)
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl shadow-lg p-6 border border-blue-100">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Performance Insights</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Achievement -->
            <div class="flex items-start space-x-3">
                <div class="p-2 bg-green-100 rounded-lg">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-800">Current Completion Rate</p>
                    <p class="text-sm text-gray-600">{{ round($progress) }}% of all tasks completed</p>
                </div>
            </div>

            <!-- Recommendation -->
            <div class="flex items-start space-x-3">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-800">
                        @if($overdueTasks > 0)
                            Focus on {{ $overdueTasks }} overdue task(s) first
                        @elseif($pendingTasks > 0)
                            Keep going! {{ $pendingTasks }} task(s) remaining
                        @else
                            Excellent! All tasks are completed
                        @endif
                    </p>
                    <p class="text-sm text-gray-600">
                        @if($progress >= 80)
                            Outstanding progress! You're doing great.
                        @elseif($progress >= 50)
                            Good progress! Keep up the momentum.
                        @else
                            You're getting started! Every task completed counts.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white rounded-xl shadow-lg p-8 text-center">
        <div class="w-24 h-24 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-700 mb-2">No tasks yet</h3>
        <p class="text-gray-500 mb-4">Start by creating your first task to track your progress</p>
        <a href="/student/dashboard" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Create First Task
        </a>
    </div>
    @endif
</div>