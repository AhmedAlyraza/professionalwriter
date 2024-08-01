<?php

namespace App\Filament\Resources\PostResource\Widgets;

use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PostStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Published Posts', Post::query()->where('is_active', 1)->count()),
            Stat::make('Unpublished Posts', Post::query()->where('is_active', 0)->count()),
            Stat::make('Featured Posts', Post::query()->where('is_featured', 1)->count()),
            // Stat::make('Post Processing', Post::query()->where('status', 'procesing')->count()),
            // Stat::make('Post Delivered', Post::query()->where('status', 'delivered')->count()),
        ];
    }
}
