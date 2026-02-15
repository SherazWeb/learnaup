<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use App\Models\Task;
use App\Models\Event;
use App\Models\Query;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CombinedStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // 📊 Totals
        $userCount = User::count();
        $postCount = Post::count();
        $taskCount = Task::count();
        $eventCount = Event::count();
        $queryCount = Query::count();

        // 📌 Task breakdown
        $completedTasks = Task::where('status', 'completed')->count();
        $pendingTasks   = Task::where('status', 'pending')->count();
        $overdueTasks   = Task::where('status', 'overdue')->count();
        $cancelledTasks = Task::where('status', 'cancelled')->count();

        // 🔥 Activity metrics
        $activeUsers = User::whereHas('posts', function ($q) {
            $q->where('created_at', '>=', now()->subWeek());
        })->count();

        $tasksDueToday = Task::whereDate('date_due', today())->count();

        // 🏆 Top Category (by posts)
        $topCategory = Category::withCount('posts')
            ->orderByDesc('posts_count')
            ->first();

        // 👑 Most active user
        $topUser = User::withCount('posts')
            ->orderByDesc('posts_count')
            ->first();

        // 🎟️ Events breakdown
        $scheduledEvents = Event::where('status', 'scheduled')->count();
        $completedEvents = Event::where('status', 'completed')->count();
        $cancelledEvents = Event::where('status', 'cancelled')->count();

        $upcomingEvents = Event::whereDate('date', '>=', today())->count();
        $pastEvents     = Event::whereDate('date', '<', today())->count();

        // ❓ Queries breakdown
        $unansweredQueries = Query::doesntHave('answers')->count();

        // Top query category
        $topQueryCategory = Category::withCount('queries')
            ->orderByDesc('queries_count')
            ->first();

        // 🎨 Fake but natural-looking chart data (7 days)
        $usersTrend = [5, 9, 12, 8, 14, 18, 20];
        $postsTrend = [3, 7, 5, 12, 8, 15, 10];
        $tasksTrend = [4, 10, 8, 6, 15, 20, 12];
        $eventsTrend = [1, 0, 2, 3, 1, 2, 4];
        $queriesTrend = [2, 4, 3, 6, 8, 5, $queryCount]; // sample queries chart

        return [
            // USERS
            Stat::make('Total Users', number_format($userCount))
                ->description("👥 $activeUsers active this week")
                ->descriptionIcon('heroicon-m-user-group')
                ->color($activeUsers > ($userCount * 0.3) ? 'success' : 'warning')
                ->chart($usersTrend)
                ->url(route('filament.sheraz.resources.users.index')),

            // POSTS
            Stat::make('Total Posts', number_format($postCount))
                ->description($topUser ? "Most active: {$topUser->name}" : 'No activity yet')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color('primary')
                ->chart($postsTrend)
                ->url(route('filament.sheraz.resources.posts.index')),

            // TASKS
            Stat::make('Tasks Overview', number_format($taskCount))
                ->description("✔ $completedTasks | ⏳ $pendingTasks | ⚠ $overdueTasks | ❌ $cancelledTasks")
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color($overdueTasks > 5 ? 'danger' : 'info')
                ->chart($tasksTrend),

            // TOP CATEGORY (Posts)
            Stat::make('Top Category', $topCategory ? $topCategory->name : 'N/A')
                ->description(
                    $topCategory
                        ? number_format($topCategory->posts_count) . ' posts (' .
                          round(($topCategory->posts_count / max($postCount, 1)) * 100) . '%)'
                        : 'No posts yet'
                )
                ->descriptionIcon('heroicon-m-trophy')
                ->color('amber')
                ->chart([5, 8, 12, 10, 15, 18, $topCategory ? $topCategory->posts_count : 20])
                ->url($topCategory ? route('filament.sheraz.resources.categories.index') : null),

            // EVENTS
            Stat::make('Events', number_format($eventCount))
                ->description("📅 $scheduledEvents scheduled | ✅ $completedEvents completed | ❌ $cancelledEvents cancelled")
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color($scheduledEvents > $cancelledEvents ? 'success' : 'danger')
                ->chart($eventsTrend)
                ->url(route('filament.sheraz.resources.events.index')),

            // QUERIES
            Stat::make('Total Queries', number_format($queryCount))
                ->description("❓ $unansweredQueries unanswered")
                ->descriptionIcon('heroicon-m-question-mark-circle')
                ->color($unansweredQueries > ($queryCount * 0.5) ? 'danger' : 'success')
                ->chart($queriesTrend),
                // ->url(route('filament.sheraz.resources.queries.index')),

            // TOP QUERY CATEGORY
            Stat::make('Top Query Category', $topQueryCategory ? $topQueryCategory->name : 'N/A')
                ->description(
                    $topQueryCategory
                        ? number_format($topQueryCategory->queries_count) . ' queries (' .
                          round(($topQueryCategory->queries_count / max($queryCount, 1)) * 100) . '%)'
                        : 'No queries yet'
                )
                ->descriptionIcon('heroicon-m-light-bulb')
                ->color('info')
                ->chart([3, 5, 6, 8, 7, 9, $topQueryCategory ? $topQueryCategory->queries_count : 10])
                // ->url($topQueryCategory ? route('filament.sheraz.resources.categories.index') : null),
        ];
    }

    protected function getColumns(): int
    {
        return 2;
    }
}
