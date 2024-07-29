<?php
namespace App\Filament\Pages\Settings;

use Closure;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Outerweb\FilamentSettings\Filament\Pages\Settings as BaseSettings;

class Settings extends BaseSettings
{
    public static function getNavigationLabel(): string
    {
        return 'Order Form Settings';
    }
    public function getTitle(): string
    {
        return 'Order Form Settings';
    }
    public function schema(): array|Closure
    {
        return [
            Tabs::make()
                ->schema([
                    Tab::make('Order Pricing')
                    ->schema([
                        Tabs::make()
                            ->schema([
                                Tab::make('Type of Paper')
                                    ->schema([
                                        Toggle::make('type_of_paper.active')
                                            ->required()
                                            ->default(true),
                                        Repeater::make('type_of_paper.items')
                                        ->label("Item")
                                        ->schema([
                                            TextInput::make('title')
                                                ->required()
                                                ->columnSpan(6),

                                                TextInput::make('price')
                                                ->numeric()
                                                ->required()
                                                ->prefix('GBP')
                                                ->default(0)
                                                ->columnSpan(6),

                                        ])->columns(12)
                                    ]),

                                Tab::make('Type of Service')
                                    ->schema([
                                        Toggle::make('type_of_service.active')
                                            ->required()
                                            ->default(true),
                                        Repeater::make('type_of_service.items')
                                        ->label("Item")
                                        ->schema([
                                            TextInput::make('title')
                                                ->required()
                                                ->columnSpan(6),

                                                TextInput::make('price')
                                                ->numeric()
                                                ->required()
                                                ->prefix('GBP')
                                                ->default(0)
                                                ->columnSpan(6),

                                        ])->columns(12)
                                    ]),

                                Tab::make('Urgency')
                                    ->schema([
                                        Toggle::make('urgency.active')
                                            ->required()
                                            ->default(true),
                                        Repeater::make('urgency.items')
                                        ->label("Item")
                                        ->schema([
                                            TextInput::make('title')
                                                ->required()
                                                ->columnSpan(6),

                                                TextInput::make('price')
                                                ->numeric()
                                                ->required()
                                                ->prefix('GBP')
                                                ->default(0)
                                                ->columnSpan(6),

                                        ])->columns(12)
                                    ]),

                                Tab::make('Quality Level')
                                    ->schema([
                                        Toggle::make('quality_level.active')
                                            ->required()
                                            ->default(true),
                                        Repeater::make('quality_level.items')
                                        ->label("Item")
                                        ->schema([
                                            TextInput::make('title')
                                                ->required()
                                                ->columnSpan(6),

                                                TextInput::make('price')
                                                ->numeric()
                                                ->required()
                                                ->prefix('GBP')
                                                ->default(0)
                                                ->columnSpan(6),

                                        ])->columns(12)
                                    ]),

                                Tab::make('No of Pages')
                                    ->schema([
                                        Toggle::make('no_of_pages.active')
                                            ->required()
                                            ->default(true),
                                        Repeater::make('no_of_pages.items')
                                        ->label("Item")
                                        ->schema([
                                            TextInput::make('title')
                                                ->required()
                                                ->columnSpan(6),

                                                TextInput::make('price')
                                                ->numeric()
                                                ->required()
                                                ->prefix('GBP')
                                                ->default(0)
                                                ->columnSpan(6),

                                        ])->columns(12)
                                    ]),

                                Tab::make('Software Service')
                                    ->schema([
                                        Toggle::make('software_service.active')
                                            ->required()
                                            ->default(true),
                                        Repeater::make('software_service.items')
                                        ->label("Item")
                                        ->schema([
                                            TextInput::make('title')
                                                ->required()
                                                ->columnSpan(6),

                                                TextInput::make('price')
                                                ->numeric()
                                                ->required()
                                                ->prefix('GBP')
                                                ->default(0)
                                                ->columnSpan(6),

                                        ])->columns(12)
                                    ]),

                                Tab::make('Plagiarism Report')
                                    ->schema([
                                        Toggle::make('plagiarism_report.active')
                                            ->required()
                                            ->default(true),
                                        Repeater::make('plagiarism_report.items')
                                        ->label("Item")
                                        ->schema([
                                            TextInput::make('title')
                                                ->required()
                                                ->columnSpan(6),

                                                TextInput::make('price')
                                                ->numeric()
                                                ->required()
                                                ->prefix('GBP')
                                                ->default(0)
                                                ->columnSpan(6),

                                        ])->columns(12)
                                    ]),
                            ]),
                        ]),
                    Tab::make('Order Information')
                    ->schema([
                        Tabs::make('Order Information')
                        ->label("Order Information")
                        ->schema([
                            Tab::make('Subject Area')
                                ->schema([
                                    Toggle::make('subject_area.active')
                                        ->required()
                                        ->default(true),
                                    Repeater::make('subject_area.items')
                                    ->label("Item")
                                    ->schema([
                                        TextInput::make('title')
                                            ->required()
                                            ->columnSpan(12),

                                    ])->columns(12)
                                ]),
                            Tab::make('Your Topic')
                                ->schema([
                                    Toggle::make('your_topic.active')
                                        ->required()
                                        ->default(true)
                                ]),
                            Tab::make('Academic Level')
                                ->schema([
                                    Toggle::make('academic_level.active')
                                        ->required()
                                        ->default(true),
                                    Repeater::make('academic_level.items')
                                    ->label("Item")
                                    ->schema([
                                        TextInput::make('title')
                                            ->required()
                                            ->columnSpan(12),

                                    ])->columns(12)
                                ]),
                            Tab::make('Writing Style')
                                ->schema([
                                    Toggle::make('writing_style.active')
                                        ->required()
                                        ->default(true),
                                    Repeater::make('writing_style.items')
                                    ->label("Item")
                                    ->schema([
                                        TextInput::make('title')
                                            ->required()
                                            ->columnSpan(12),

                                    ])->columns(12)
                                ]),
                            Tab::make('Preferred Language')
                                ->schema([
                                    Toggle::make('preferred_language.active')
                                        ->required()
                                        ->default(true),
                                    Repeater::make('preferred_language.items')
                                    ->label("Item")
                                    ->schema([
                                        TextInput::make('title')
                                            ->required()
                                            ->columnSpan(12),

                                    ])->columns(12)
                                ]),
                            Tab::make('Required References')
                                ->schema([
                                    Toggle::make('required_references.active')
                                        ->required()
                                        ->default(true),
                                    TextInput::make('required_references.last_number')
                                        ->label('Last Number')
                                        ->required()
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->default(80)
                                ]),
                            Tab::make('Detailed Instructions')
                                ->schema([
                                    Toggle::make('detailed_instructions.active')
                                        ->required()
                                        ->default(true)
                                ]),
                            Tab::make('How Did You Find Us')
                                ->schema([
                                    Toggle::make('find_us.active')
                                        ->required()
                                        ->default(true),
                                    Repeater::make('find_us.items')
                                    ->label("Item")
                                    ->schema([
                                        TextInput::make('title')
                                            ->required()
                                            ->columnSpan(12),

                                    ])->columns(12)
                                ]),
                        ])
                    ]),
            ])->contained(false)->activeTab(2)
        ];
    }
}
