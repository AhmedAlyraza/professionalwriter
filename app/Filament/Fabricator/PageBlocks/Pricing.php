<?php

namespace App\Filament\Fabricator\PageBlocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

class Pricing extends PageBlock
{

    public static function getBlockSchema(): Block
    {
        return Block::make('pricing')
            ->label('Pricing Section')
            ->schema([
                TextInput::make('heading')
                ->columnSpan(2),

                Textarea::make('description')
                ->columnSpan(2),

                ColorPicker::make('bgcolor')
                    ->label('Background Color')
                    ->default('#fff'),

                Checkbox::make('textcenter')
                    ->label('Text Center'),


            ])->columns(2);
    }

    public static function mutateData(array $data): array
    {
        return $data;
    }
}