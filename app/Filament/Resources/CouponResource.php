<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CouponResource\Pages;
use App\Filament\Resources\CouponResource\RelationManagers;
use App\Models\Coupon;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CouponResource extends Resource
{
    protected static ?string $model = Coupon::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    //for group navigation
    protected static ?string $navigationGroup = 'Shop';

    //for sorting sidebar
    protected static ?int $navigationSort = 6;

    public static function canViewAny(): bool
    {
        return auth()->user()->user_role == 'admin';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Coupon Information')->schema([
                    Toggle::make('active')
                        ->required()
                        ->default(true)
                        ->columnSpan(2),

                    TextInput::make('name')
                        ->label('Name')
                        ->required(),


                    TextInput::make('code')
                        ->label('Coupon Code')
                        ->required(),

                    Select::make('discount_type')
                        ->label('Discount Type')
                        ->options([
                            'fixed' => 'Fixed',
                            'percentage' => 'Percentage'
                        ])
                        ->required(),

                    TextInput::make('discount_value')
                        ->label('Discount Value')
                        ->numeric()
                        ->required(),


                ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->sortable()
                    ->searchable()
                    ->label('Name'),

                TextColumn::make('code')
                    ->sortable()
                    ->searchable()
                    ->label('Coupon Code')
                    ->copyable()
                    ->copyMessage('Coupon code copied')
                    ->copyMessageDuration(1500),

                TextColumn::make('discount_type')
                    ->sortable()
                    ->searchable()
                    ->formatStateUsing(fn (string $state): string => ucwords($state))
                    ->label('Discount Type'),

                TextColumn::make('discount_value')
                    ->sortable()
                    ->searchable()
                    ->label('Discount Value'),

                ToggleColumn::make('active')
                    ->label("Status"),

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
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCoupons::route('/'),
            'create' => Pages\CreateCoupon::route('/create'),
            'edit' => Pages\EditCoupon::route('/{record}/edit'),
        ];
    }
}