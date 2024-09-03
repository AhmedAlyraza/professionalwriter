<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers\OrderinfoRelationManager;
use App\Models\Order;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

use function Laravel\Prompts\select;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    // protected static ?string $recordTitleAttribute = 'id';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationGroup = 'Shop';

    public static function canCreate(): bool
    {
        $roles = ['admin', 'manager', 'csr_2'];

        return in_array(auth()->user()->user_role, $roles);
    }


    public static function canEdit(Model $record): bool
    {
        $roles = ['admin', 'manager', 'csr_2'];

        return in_array(auth()->user()->user_role, $roles);
    }

    public static function canDelete(Model $record): bool
    {
        $roles = ['admin', 'manager', 'csr_2'];

        return in_array(auth()->user()->user_role, $roles);
    }

    public static function canDeleteAny(): bool
    {
        $roles = ['admin', 'manager', 'csr_2'];

        return in_array(auth()->user()->user_role, $roles);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Group::make()->schema([
                    Section::make('Order Information')->schema([
                        Select::make('user_id')
                            ->label('Customer')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload(),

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
                            ->columnSpan(1),

                        FileUpload::make('files_by_admin')
                            ->label('Files by Admin')
                            ->multiple()
                            ->directory('order-attachments')
                            ->acceptedFileTypes([
                                    'application/vnd.ms-excel',
                                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                    'application/msword',
                                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                    'application/vnd.ms-powerpoint',
                                    'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                                    'text/plain',
                                    'image/gif',
                                    'image/jpeg',
                                    'image/png',
                                    'image/svg+xml',
                                    'image/tiff',
                                    'image/webp',
                                ])
                            ->openable()
                            ->downloadable()
                            ->panelLayout('grid')
                            ->columnSpan(2)

                    ])->columns(3),

                ])->columnSpanFull()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultPaginationPageOption(10)
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('id')
                ->label('Order ID')
                ->searchable(),

                TextColumn::make('full_name')
                ->sortable()
                ->searchable()
                ->label('Customer Name'),

                TextColumn::make('grand_total')
                ->numeric()
                ->sortable()
                ->searchable()
                ->money()
                ->label('Grand Total'),

                TextColumn::make('status')
                ->badge()
                ->color(fn (string $state):string => match($state){
                    'new' => 'info',
                    'procesing' => 'warning',
                    'delivered' => 'success',
                    'cancelled' => 'danger'
                })
                ->formatStateUsing(fn (string $state): string => ucwords($state))
                ->sortable()
                ->alignCenter(),

                TextColumn::make('payment_method')
                ->label('Payment Method')
                ->sortable()
                ->searchable()
                ->formatStateUsing(fn (string $state): string => ucwords($state))
                ->alignCenter(),

                TextColumn::make('payment_status')
                ->label('Payment Status')
                ->sortable()
                ->searchable()
                ->badge()
                ->formatStateUsing(fn (string $state): string => ucwords($state))
                ->color(fn (string $state):string => match($state){
                    'pending' => 'warning',
                    'paid' => 'success',
                    'failed' => 'danger'
                })
                ->alignCenter(),

                TextColumn::make('created_at')
                ->label('Order Date')
                ->dateTime('d-M-Y H:i')
                ->sortable()
                ->searchable()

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
        return Order::query()->where('status', 'new')->count();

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
