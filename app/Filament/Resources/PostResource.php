<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Resources\PostResource\RelationManagers;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    //for group navigation
    protected static ?string $navigationGroup = 'Blog';

    //for sorting sidebar
    protected static ?int $navigationSort = 8;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Group::make()->schema([
                    Section::make()->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, $state, Set $set, Get $get) => $get('slug') == null ? $set('slug', Str::slug($state)) : null),

                        TextInput::make('slug')
                            ->maxLength(255)
                            // ->disabled()
                            ->required()
                            ->dehydrated()
                            ->unique(Post::class, 'slug', ignoreRecord: true),

                        RichEditor::make('content')
                            ->fileAttachmentsDirectory('post')

                    ])
                ])->columnSpan(2),

                Section::make()->schema([

                    Toggle::make('is_active')
                        ->label('Publish')
                        ->required()
                        ->default(true),

                    Toggle::make('is_featured')
                        ->label('Featured Post')
                        ->required()
                        ->default(false),

                    FileUpload::make('featured_image')
                        ->label('Featured Image')
                        ->image()
                        ->directory('post'),

                    Select::make('category_id')
                        ->label('Category')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->relationship('category', 'name'),

                ])->columnSpan(1),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->limit(25)
                    ->sortable(),

                TextColumn::make('slug')
                    ->searchable()
                    ->limit(25)
                    ->sortable(),

                TextColumn::make('category.name')
                    ->sortable()
                    ->searchable(),

                IconColumn::make('is_active')
                    ->label('Published')
                    ->alignCenter()
                    ->boolean(),

                IconColumn::make('is_featured')
                    ->label('Featured Post')
                    ->alignCenter()
                    ->boolean(),

                TextColumn::make('created_at')
                    ->dateTime('d-M-Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Filter::make('is_featured')
                    ->label('Featured Post')
                    ->query(fn (Builder $query): Builder => $query->where('is_featured', true)),

                SelectFilter::make('category')
                ->relationship('category', 'name')
                ->label('Filter by Category')
                ->indicator('Category'),

                // SelectFilter::make('is_active')
                // ->label('Filter by Category'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
