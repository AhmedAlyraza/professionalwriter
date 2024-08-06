<?php

namespace App\Filament\Fabricator\PageBlocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

class Faqs extends PageBlock
{
    public static function getBlockSchema(): Block
    {
        return Block::make('faqs')
            ->label('FAQs Section')
            ->schema([
                TextInput::make('heading'),

                Textarea::make('description'),

                Checkbox::make('textcenter')
                    ->label('Text Center'),

                Repeater::make('items')
                ->label("FAQ Items")
                ->schema([
                    TextInput::make('title')
                        ->required(),

                    Textarea::make('text')
                        ->required(),

                ])->addActionLabel('Add FAQ')

            ]);
    }

    public static function mutateData(array $data): array
    {
        return $data;
    }
}