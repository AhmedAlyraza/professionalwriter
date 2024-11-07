<?php

namespace App\Filament\Fabricator\PageBlocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\MarkdownEditor;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;
use Z3d0X\FilamentFabricator\Forms\Components\PageBuilder;
use FilamentTiptapEditor\TiptapEditor;
use FilamentTiptapEditor\Enums\TiptapOutput;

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
                TiptapEditor::make('text')
                    ->directory('pages') // optional, defaults to config setting
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml', 'application/pdf']) // optional, defaults to config setting
                    ->output(TiptapOutput::Html) // optional, change the format for saved data, default is html
                    ->required()
            ]);


    }

    public static function mutateData(array $data): array
    {
        return $data;
    }
}