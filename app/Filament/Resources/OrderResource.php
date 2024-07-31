<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Filament\Resources\OrderResource\RelationManagers\OrderinfoRelationManager;
use App\Models\Order;
use Faker\Core\Number;
use Filament\Forms;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Number as SupportNumber;

use function Laravel\Prompts\select;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    //for sorting sidebar
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Group::make()->schema([
                    Section::make('Order Information')->schema([
                        // Select::make('user_id')
                        //     ->label('Customer')
                        //     ->relationship('user', 'name')
                        //     ->searchable()
                        //     ->preload()
                        //     ->required(),

                        TextInput::make('full_name')
                            ->label('Full Name')
                            ->required(),

                        TextInput::make('email')
                            ->label('Email Address')
                            ->required()
                            ->email(),

                        TextInput::make('phone')
                            ->label('Phone Number')
                            ->required()
                            ->tel(),

                        Select::make('payment_method')
                            ->options([
                                'stripe' => 'Stripe',
                                'cod' => 'Cash on delivery'
                            ])
                            ->required(),

                        Select::make('payment_status')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'failed' => 'Failed'
                            ])
                            ->required()
                            ->default('pending'),

                        ToggleButtons::make('status')
                            ->inline()
                            ->default('new')
                            ->required()
                            ->options([
                                'new' => 'New',
                                'procesing' => 'Processing',
                                'delivered' => 'Delivered',
                                'cancelled' => 'Cancelled'
                            ])
                            ->colors([
                                'new' => 'info',
                                'procesing' => 'warning',
                                'delivered' => 'success',
                                'cancelled' => 'danger'
                            ])
                            ->icons([
                                'new' => 'heroicon-o-shopping-bag',
                                'procesing' => 'heroicon-m-arrow-path',
                                'delivered' => 'heroicon-m-check-badge',
                                'cancelled' => 'heroicon-m-x-circle'
                            ]),


                        TextInput::make('grand_total')
                            ->label('Grand Total')
                            ->numeric()
                            ->required()
                            ->prefix('GBP'),

                        Select::make('order_id')
                            ->label('Coupon Used')
                            ->relationship('coupon', 'code')
                            ->preload(),

                        Textarea::make('notes')
                            ->columnSpanFull()
                    ])->columns(3),

                ])->columnSpanFull()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                ->sortable()
                ->searchable()
                ->label('User Name'),

                TextColumn::make('grand_total')
                ->numeric()
                ->sortable()
                ->searchable()
                ->money()
                ->label('Grand Total'),

                TextColumn::make('payment_method')
                ->sortable()
                ->searchable()
                ->formatStateUsing(fn (string $state): string => ucwords($state))
                ->label('Payment Method'),

                TextColumn::make('payment_status')
                ->sortable()
                ->searchable()
                ->label('Payment Status')
                ->badge()
                ->formatStateUsing(fn (string $state): string => ucwords($state))
                ->color(fn (string $state):string => match($state){
                    'pending' => 'warning',
                    'paid' => 'success',
                    'failed' => 'danger'
                }),

                SelectColumn::make('status')
                ->options([
                    'new' => 'New',
                    'procesing' => 'Processing',
                    'delivered' => 'Delivered',
                    'cancelled' => 'Cancelled'
                ])
                ->label('Order Status')
                ->searchable()
                ->sortable(),

                TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            OrderinfoRelationManager::class
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
