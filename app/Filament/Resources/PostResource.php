<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Resources\PostResource\RelationManagers;
use App\Models\Post;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Awcodes\Curator\Components\Tables\CuratorColumn;
use Filament\Forms;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use FilamentTiptapEditor\TiptapEditor;
use FilamentTiptapEditor\Enums\TiptapOutput;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    //for group navigation
    protected static ?string $navigationGroup = 'Blog';

    //for sorting sidebar
    protected static ?int $navigationSort = 8;

    public static function canViewAny(): bool
    {
        $roles = ['admin', 'manager', 'marketing'];

        return in_array(auth()->user()->user_role, $roles);
    }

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
                            ->afterStateUpdated(
                                function(string $operation, $state, Set $set){
                                    if($operation === 'create'){
                                        $set('slug', Str::slug($state));
                                        $set('meta_title', $state . ' | Blog');
                                    }
                                }
                            ),

                        TextInput::make('slug')
                            ->maxLength(255)
                            // ->disabled()
                            ->required()
                            ->dehydrated()
                            ->unique(Post::class, 'slug', ignoreRecord: true),

                        TiptapEditor::make('content')
                            ->directory('post') // optional, defaults to config setting
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml', 'application/pdf']) // optional, defaults to config setting
                            ->output(TiptapOutput::Html) // optional, change the format for saved data, default is html
                            ->required()

                    ]),

                    Section::make('SEO')
                        ->label('SEO')
                        ->schema([
                            TextInput::make('meta_title')
                                ->label('Meta Title')
                                ->dehydrated()
                                ->maxLength(255),

                        Textarea::make('meta_description')
                            ->label('Meta Desciption')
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

                    CuratorPicker::make('featured_image_id')
                        ->label('Featured Image'),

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
            ->defaultSort('id', 'desc')
            ->columns([
                CuratorColumn::make('featured_image_id')
                    ->size(40)
                    ->label('Image'),

                TextColumn::make('title')
                    ->searchable()
                    ->limit(25)
                    ->sortable(),

                TextColumn::make('slug')
                    ->label('URL')
                    ->prefix('/')
                    ->limit(25)
                    ->url(fn (Post $record): string => route('blog.detail', ['slug' => $record->slug]))
                    ->openUrlInNewTab()
                    ->searchable(),

                TextColumn::make('category.name')
                    ->sortable()
                    ->badge()
                    ->alignCenter()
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

            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Action::make('visit')
                    ->label('Visit')
                    ->url(fn (Post $record): string => route('blog.detail', ['slug' => $record->slug]))
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->openUrlInNewTab()
                    ->color('success')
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