<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Filament\Resources\UserResource\RelationManagers\OrdersRelationManager;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    //for change navigation item's icon
    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    //for global search with name
    protected static ?string $recordTitleAttribute = 'name';

    //for change name in sidebar
    // protected static ?string $navigationLabel = 'Customers';

    //for sorting sidebar
    protected static ?int $navigationSort = 5;

    //for group navigation
    protected static ?string $navigationGroup = 'Shop';

    public static function canViewAny(): bool
    {
        return auth()->user()->user_role == 'admin';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                ->required(),

                TextInput::make('email')
                ->label('Email Address')
                ->email()
                ->unique(ignoreRecord: true)
                ->maxlength(255)
                ->required(),

                Select::make('user_role')
                    ->label('User Role')
                    ->options([
                        'user' => 'Customer',
                        'marketing' => 'Marketing',
                        'csr_1' => 'CSR Level 1',
                        'csr_2' => 'CSR Level 2',
                        'manager' => 'Manager',
                        'admin' => 'Administrator',
                    ])
                    ->default('user')
                    ->required(),

                TextInput::make('password')
                ->password()
                ->dehydrated(fn ($state) => filled($state))
                ->required(fn ($livewire): bool => $livewire instanceof CreateRecord),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('id')
                ->label('User ID')
                ->sortable()
                ->searchable(),

                TextColumn::make('name')
                ->sortable()
                ->searchable(),

                TextColumn::make('email')
                ->sortable()
                ->searchable(),

                TextColumn::make('user_role')
                ->sortable()
                ->badge()
                ->formatStateUsing(fn (string $state):string => match($state){
                    'user' => 'Customer',
                    'marketing' => 'Marketing',
                    'csr_1' => 'CSR Level 1',
                    'csr_2' => 'CSR Level 2',
                    'manager' => 'Manager',
                    'admin' => 'Administrator',
                }),

                TextColumn::make('created_at')
                ->label('Created at')
                ->dateTime()
                ->sortable(),
            ])
            ->filters([

                SelectFilter::make('user_role')
                ->label('Filter by User Role')
                ->options([
                    'user' => 'Customer',
                    'marketing' => 'Marketing',
                    'csr_1' => 'CSR Level 1',
                    'csr_2' => 'CSR Level 2',
                    'manager' => 'Manager',
                    'admin' => 'Administrator',
                ]),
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
            OrdersRelationManager::class
        ];
    }

    //For globally searching
    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'email'];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
