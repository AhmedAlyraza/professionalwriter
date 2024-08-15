<?php

namespace App\Filament\Fabricator\PageBlocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

class VideoTestimonials extends PageBlock
{
    public static function getBlockSchema(): Block
    {
        return Block::make('video-testimonials')
            ->label('Video Testimonials Section')
            ->schema([
                TextInput::make("heading")
                    ->columnSpan(2),

                Textarea::make("description")
                    ->columnSpan(2),

                Repeater::make('items')
                    ->label("Testimonial Items")
                    ->schema([
                        Textarea::make('text')
                            ->required(),

                        TextInput::make('author')
                            ->required(),

                        FileUpload::make('video')
                            ->label('Video')
                            ->directory('video-testimonial')
                            ->acceptedFileTypes([
                                'video/mp4',
                            ])
                            ->maxFiles(1)
                            ->maxSize(20000)

                    ])
                    ->addActionLabel('Add Testimonial')
            ]);
    }

    public static function mutateData(array $data): array
    {
        return $data;
    }
}