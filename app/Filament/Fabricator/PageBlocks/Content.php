<?php

namespace App\Filament\Fabricator\PageBlocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\RichEditor;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;
use Z3d0X\FilamentFabricator\Forms\Components\PageBuilder;

class Content extends PageBlock
{
    public static function getBlockSchema(): Block
    {
        // PageBuilder::configureUsing(function (PageBuilder $builder) {
        //     $builder->collapsible(); //You can use any method supported by the Builder field
        // });


        return Block::make('content')
            ->label('Content Section')
            ->schema([
                RichEditor::make('text')
                    ->fileAttachmentsDirectory('pages')
            ]);


    }

    public static function mutateData(array $data): array
    {
        return $data;
    }
}
