<?php

namespace App\Filament\Fabricator\PageBlocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

class Statistics extends PageBlock
{
    public static function getBlockSchema(): Block
    {
        return Block::make('statistics')
            ->label('Statistics Section')
            ->schema([
                TextInput::make("heading")
                    ->columnSpan(2),

                Textarea::make("description")
                    ->columnSpan(2),

                ColorPicker::make('bgcolor')
                    ->label('Background Color')
                    ->default('#fff'),

                Tabs::make()
                    ->schema([
                        Tab::make('students')
                            ->label('Satisfied Students')
                            ->schema([
                                TextInput::make('studentstitle')
                                    ->label('Title')
                                    ->required(),

                                TextInput::make('studentsvalue')
                                    ->label('Value')
                                    ->numeric()
                                    ->suffix('+')
                                    ->minValue(1)
                                    ->required(),

                            ])->columns(2),

                            Tab::make('delivered')
                            ->label('Delivered Papers')
                            ->schema([
                                TextInput::make('deliveredtitle')
                                ->label('Title')
                                    ->required(),

                                TextInput::make('deliveredvalue')
                                    ->label('Value')
                                    ->numeric()
                                    ->suffix('+')
                                    ->minValue(1)
                                    ->required(),

                            ])->columns(2),

                            Tab::make('ongoing')
                            ->label('Ongoing Papers')
                            ->schema([
                                TextInput::make('ongoingtitle')
                                ->label('Title')
                                    ->required(),

                                TextInput::make('ongoingvalue')
                                    ->label('Value')
                                    ->numeric()
                                    ->suffix('+')
                                    ->minValue(1)
                                    ->required(),

                            ])->columns(2),

                            Tab::make('rate')
                            ->label('Student Satisfaction Rate')
                            ->schema([
                                TextInput::make('ratetitle')
                                ->label('Title')
                                    ->required(),

                                TextInput::make('ratevalue')
                                    ->label('Value')
                                    ->numeric()
                                    ->suffix('%')
                                    ->minValue(1)
                                    ->maxValue(100)
                                    ->required(),

                            ])->columns(2)
                    ])->columnSpan(2)
            ]);
    }

    public static function mutateData(array $data): array
    {
        return $data;
    }
}
