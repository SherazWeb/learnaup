<?php

namespace App\Filament\Resources\PostResource\Widgets;

use App\Models\Post;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PostStatsOverview extends ChartWidget
{
    protected static ?string $heading = 'Posts Published This Week';

    protected function getData(): array
    {
        // Get posts count for each day of the current week
        $postsData = Post::whereNotNull('published_at')
            ->where('published_at', '>=', now()->subWeek())
            ->select(
                DB::raw('DATE(published_at) as date'),
                DB::raw('count(*) as count')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Prepare labels and data for the chart
        $labels = [];
        $data = [];

        // Generate labels for the last 7 days
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('M j');
            $data[] = $postsData->firstWhere('date', $date)->count ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Posts Published',
                    'data' => $data,
                    'backgroundColor' => '#f59e0b', // Amber color
                    'borderColor' => '#d97706',
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    // Optional: Add description
    public function getDescription(): ?string
    {
        return 'Shows the number of posts published each day for the past week';
    }
}