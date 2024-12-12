<?php

namespace App\Filament\Fabricator\PageBlocks;

use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

class Hero extends PageBlock
{
    public static function getBlockSchema(): Block
    {
        return Block::make('hero')
            ->label('Hero Slider Section')
            ->schema([

                Repeater::make('items')
                ->label("Slides")
                ->schema([

                    TextInput::make("heading")
                        ->columnSpan(2),

                    Textarea::make("description")
                        ->columnSpan(2),

                    // CuratorPicker::make('image')
                    //     ->label("Background Image"),


                    Group::make()
                        ->schema([
                            TextInput::make("btnText")
                                ->label('Button Text'),

                            TextInput::make("btnUrl")
                                ->label('Button Url'),

                        ]),

                    ColorPicker::make('textColor')
                            ->label('Text Color')
                            ->default('#ffffff'),

                    // Checkbox::make('bgoverlay')
                    //     ->label('Background Image Overlay')
                    //     ->inline(false)
                    //     ->default(true),

                ])->columns(2)
                ->addActionLabel('Add Slide')
                ->cloneable()
            ]);
    }

    public static function mutateData(array $data): array
    {
        return $data;
    }
}