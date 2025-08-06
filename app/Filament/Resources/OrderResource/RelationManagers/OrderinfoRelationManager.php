<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderinfoRelationManager extends RelationManager
{
    protected static string $relationship = 'orderinfo';
    protected static ?string $title = 'Additional Information';


    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('type_of_paper')
                ->label('Type of Paper')
                ->required()
                ->maxLength(255),

                TextInput::make('type_of_service')
                ->label('Type of Service')
                ->required()
                ->maxLength(255),

                TextInput::make('urgency')
                ->label('Urgency')
                ->required()
                ->maxLength(255),

                TextInput::make('quality_level')
                ->label('Quality Level')
                ->required()
                ->maxLength(255),

                TextInput::make('no_of_pages')
                ->label('No of Pages')
                ->required()
                ->maxLength(255),

                TextInput::make('software_service')
                ->label('Software Service')
                ->required()
                ->maxLength(255),

                TextInput::make('plagiarism_report')
                ->label('Plagiarism Report')
                ->required(),

                FileUpload::make('attach_files')
                ->label('File Attachment')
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
                ->maxFiles(5)
                ->maxSize(20000)
                ->openable()
                ->downloadable()
                ->panelLayout('grid')
                ->columnSpan(2),

                TextInput::make('subject_area')
                ->label('Subject Area')
                ->required()
                ->maxLength(255),

                TextInput::make('your_topic')
                ->label('Topic')
                ->required()
                ->maxLength(255)
                ->columnSpan(2),

                TextInput::make('academic_level')
                ->label('Academic Level')
                ->required()
                ->maxLength(255),

                TextInput::make('writing_style')
                ->label('Writing Style')
                ->required()
                ->maxLength(255),

                TextInput::make('preferred_language')
                ->label('Preferred Language')
                ->required()
                ->maxLength(255),

                TextInput::make('required_references')
                ->label('Required References')
                ->required()
                ->maxLength(255),

                TextInput::make('find_us')
                ->label('How Did You Find Us?')
                ->required()
                ->maxLength(255),

                Textarea::make('detailed_instructions')
                ->label('Detailed Instructions')
                ->required()
                ->columnSpanFull()


            ])->columns(3);
    }

    public function table(Table $table): Table
    {
        return $table
            ->paginated(false)
            // ->recordTitleAttribute('type_of_paper')
            ->columns([
                TextColumn::make('type_of_paper')
                ->label('Type of Paper'),

                TextColumn::make('type_of_service')
                ->label('Type of Service'),

                TextColumn::make('urgency')
                ->label('Urgency'),

                TextColumn::make('quality_level')
                ->label('Quality Level'),

                TextColumn::make('no_of_pages')
                ->label('No of Pages'),

                TextColumn::make('software_service')
                ->label('Software Service'),
                 // TextColumn::make('plagiarism_report')
                // TextColumn::make('plagiarism_report')
                // ->label('Plagiarism Report'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public function isReadOnly(): bool
    {
        return auth()->user()->user_role == 'csr_1' ? true : false;
    }
}
