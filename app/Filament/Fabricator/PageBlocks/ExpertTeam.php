<?php

namespace App\Filament\Fabricator\PageBlocks;

use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

class ExpertTeam extends PageBlock
{
    public static function getBlockSchema(): Block
    {
        return Block::make('expert-team')
            ->label('Expert Team Section')
            ->schema([
                TextInput::make("heading")
                    ->columnSpan(2),

                Textarea::make("description")
                    ->columnSpan(2),

                CuratorPicker::make('images')
                    ->label("logos")
                    ->multiple(),
            ]);
    }

    public static function mutateData(array $data): array
    {
        return $data;
    }
}