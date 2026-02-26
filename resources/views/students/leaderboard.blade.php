@extends('components.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Student Leaderboard</h1>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rank</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quiz</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Score</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($leaderboard as $entry)
                    <tr @if(auth()->id() === $entry->user_id) class="bg-blue-100" @endif>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $entry->rank }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $entry->user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $entry->quiz->title ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $entry->score }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">No scores yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
