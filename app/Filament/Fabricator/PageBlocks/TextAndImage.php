<?php

namespace App\Filament\Fabricator\PageBlocks;

use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\RichEditor;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

class TextAndImage extends PageBlock
{
    public static function getBlockSchema(): Block
    {
        return Block::make('text-and-image')
            ->label('Text & Image Section')
            ->schema([

                Checkbox::make('imgright')
                    ->label('Image on Right')
                    ->default(false),

                CuratorPicker::make('image')
                    ->label("Image"),

                RichEditor::make('text')
                    ->disableToolbarButtons([
                        'attachFiles',
                    ])

            ]);
    }

    public static function mutateData(array $data): array
    {
        return $data;
    }
}
