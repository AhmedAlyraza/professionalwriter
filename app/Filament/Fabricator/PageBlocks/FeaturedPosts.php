<?php

namespace App\Filament\Fabricator\PageBlocks;

use App\Models\Post;
use App\Models\Service;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

class FeaturedPosts extends PageBlock
{
    public static function getBlockSchema(): Block
    {
        return Block::make('featured-posts')
            ->label('Featured Services Section')
            ->schema([
                TextInput::make("heading")
                    ->columnSpan(2),

                Textarea::make("description")
                    ->columnSpan(2),

                ColorPicker::make('bgcolor')
                    ->label('Background Color')
                    ->default('#fff'),
            ]);
    }

    public static function mutateData(array $data): array
    {

        $posts = Post::where('is_active', 1)->where('is_featured', 1)->latest()->paginate(10);
        $services = Service::where('is_active', 1)->get();
        $data['posts'] = $posts;
        $data['services'] = $services;

        return $data;
    }
}