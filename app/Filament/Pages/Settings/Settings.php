<?php
namespace App\Filament\Pages\Settings;

use Closure;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Outerweb\FilamentSettings\Filament\Pages\Settings as BaseSettings;

class Settings extends BaseSettings


{
    //for group navigation
    protected static ?string $navigationGroup = 'Shop';

    //for sorting sidebar
    protected static ?int $navigationSort = 7;

    public static function canAccess(): bool
    {
        return auth()->user()->user_role == 'admin';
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
                                                ->readOnly()
                                                ->columnSpan(4),

                                                TextInput::make('price')
                                                ->numeric()
                                                ->required()
                                                ->prefix('GBP')
                                                ->default(0)
                                                ->columnSpan(4),

                                                Textarea::make('description')
                                                    ->columnSpan(4),

                                        ])
                                        ->columns(12)
                                        ->addable(false)
                                        ->deletable(false)
                                        ->reorderable(false)
                                    ]),

                                Tab::make('No of Pages')
                                    ->schema([
                                        Toggle::make('no_of_pages.active')
                                            ->required()
                                            ->default(true),
                                        Section::make('No of Pages')
                                        ->label("Item")
                                        ->schema([
                                            TextInput::make('no_of_pages.pages')
                                                ->label('Total number of pages')
                                                ->required()
                                                ->columnSpan(6),

                                            TextInput::make('no_of_pages.words')
                                                ->label('No of words in each page')
                                                ->required()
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
                                        Section::make('Plagiarism Report')
                                            ->label("Item")
                                            ->schema([
                                                TextInput::make('plagiarism_report.words')
                                                    ->label('Number of words')
                                                    ->required()
                                                    ->numeric()
                                                    ->columnSpan(6),

                                                TextInput::make('plagiarism_report.price')
                                                    ->label('Price')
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
                                        ->label('Total number of Required References')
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
                    Tab::make('Site Settings')
                    ->schema([
                        Section::make()
                        ->label("Site Settings")
                        ->schema([
                            TextInput::make('site.social.facebook')
                            ->label('Facebook URL'),

                            TextInput::make('site.social.instagram')
                            ->label('Instagram URL'),

                            TextInput::make('site.social.x')
                            ->label('X URL'),

                            TextInput::make('site.social.linkedin')
                            ->label('LinkedIn URL'),

                            TextInput::make('site.social.youtube')
                            ->label('Youtube URL'),

                            TextInput::make('site.social.whatsapp')
                            ->label('Whatsapp URL'),

                            Textarea::make('site.header.script')
                            ->label('Header Script')
                            ->columnSpan(2),

                            RichEditor::make('site.footer.disclaimer')
                            ->label('Footer Disclaimer')
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'link',
                                'redo',
                                'strike',
                                'underline',
                                'undo',
                            ])->columnSpan(2),

                        ])->columns(2)

                    ]),
            ])->contained(false)
        ];
    }
}