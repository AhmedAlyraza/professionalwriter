<?php

namespace App\Filament\Fabricator\PageBlocks;

use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

class Testimonials extends PageBlock
{
    public static function getBlockSchema(): Block
    {
        return Block::make('testimonials')
        ->label('Testimonials Section')
            ->schema([
                TextInput::make("heading")
                    ->columnSpan(2),

                Textarea::make("description")
                    ->columnSpan(2),

                CuratorPicker::make('image')
                    ->label("Background Image"),

                Group::make()
                    ->schema([
                        ColorPicker::make('bgcolor')
                            ->label('Background Color')
                            ->default('#ffffff'),

                        ColorPicker::make('textcolor')
                            ->label('Text Color')
                            ->default('#000000'),

                        Checkbox::make('bgoverlay')
                            ->label('Background Image Overlay')
                            ->default(true),
                    ]),

                Repeater::make('items')
                    ->label("Testimonial Items")
                    ->schema([
                        Textarea::make('text')
                            ->required(),

                        TextInput::make('author')
                            ->required(),


                    ])
                    ->addActionLabel('Add Testimonial')
                    ->columnSpan(2)
            ])->columns(2);
    }

    public static function mutateData(array $data): array
    {
        return $data;
    }
}
