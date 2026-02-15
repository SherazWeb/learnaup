<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use App\Models\Category;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PostStats extends BaseWidget
{
    protected function getStats(): array
    {
        $totalPosts = Post::count();
        $categories = Category::withCount('posts')->get();

        return [
            Stat::make('Total Posts', $totalPosts)
                ->description('All posts created')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),
        ];

        foreach ($categories->sortByDesc('posts_count')->take(3) as $category) {
            $stats[] = Stat::make($category->name, $category->posts_count)
                ->description('Posts in category')
                ->descriptionIcon('heroicon-m-tag')
                ->color('gray');
        }
    }
}